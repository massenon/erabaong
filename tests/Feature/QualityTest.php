<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Post;
use App\Models\Product;
use App\Models\ProductCategory;
use App\Models\Setting;
use App\Models\User;
use App\Support\InternalLinks;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * Qualité du site public : favicon, formulaires, accessibilité, SEO, maillage interne, performance, en-têtes.
 */
class QualityTest extends TestCase
{
    use RefreshDatabase;

    /** Pages publiques accessibles sans connexion (hors pages dynamiques). */
    private const PAGES = [
        '/', '/a-propos/notre-mission', '/a-propos/notre-histoire', '/a-propos/le-guide-edomahoussi',
        '/a-propos/le-sanctuaire-soclogbo', '/a-propos/temoignages', '/a-propos/galerie',
        '/enseignements/les-principes', '/enseignements/guidance-spirituelle', '/enseignements/consultation-personnelle',
        '/enseignements/bain-de-purification', '/enseignements/rituels-de-benediction', '/enseignements/desenvoutement',
        '/enseignements/les-16-principes-de-mahou', '/enseignements/le-vodoun-parole-vivante', '/enseignements/creer-son-paradis-sur-terre',
        '/nous-soutenir/faire-un-don', '/nous-soutenir/devenir-initie', '/nous-soutenir/organiser-une-visite',
        '/actualites', '/boutique', '/faq', '/contact', '/panier', '/mentions-legales',
        '/politique-de-confidentialite', '/plan-du-site',
    ];

    private function makePost(): Post
    {
        $category = Category::create(['name' => 'Réflexions', 'slug' => 'reflexions']);

        return Post::create([
            'category_id' => $category->id,
            'title' => 'Article de test',
            'slug' => 'article-de-test',
            'content' => '<p>Voici le début de l\'article qui sert de description automatique à la page lorsque aucune description n\'est saisie.</p>',
            'image' => 'posts/test.webp',
            'published_at' => now()->subDay(),
        ]);
    }

    // ---------------------------------------------------------------- favicon

    public function test_favicon_files_exist_and_are_not_empty(): void
    {
        foreach (['favicon.ico', 'assets/images/favicon/favicon-16.png', 'assets/images/favicon/favicon-32.png',
            'assets/images/favicon/favicon-192.png', 'assets/images/favicon/favicon-512.png',
            'assets/images/favicon/apple-touch-icon.png', 'site.webmanifest'] as $file) {
            $this->assertFileExists(public_path($file));
            $this->assertGreaterThan(100, filesize(public_path($file)), $file . ' est vide');
        }

        $this->assertSame([180, 180], array_slice(getimagesize(public_path('assets/images/favicon/apple-touch-icon.png')), 0, 2));
        $this->assertSame([512, 512], array_slice(getimagesize(public_path('assets/images/favicon/favicon-512.png')), 0, 2));
    }

    public function test_webmanifest_is_valid_json_with_icons(): void
    {
        $manifest = json_decode(file_get_contents(public_path('site.webmanifest')), true);

        $this->assertIsArray($manifest);
        $this->assertSame('ERABA', $manifest['short_name']);
        $this->assertContains('512x512', array_column($manifest['icons'], 'sizes'));
    }

    public function test_public_and_admin_layouts_declare_the_icons(): void
    {
        $html = $this->get('/')->assertOk()->getContent();
        foreach (['rel="icon"', 'rel="apple-touch-icon"', 'rel="manifest"', 'name="theme-color"'] as $needle) {
            $this->assertStringContainsString($needle, $html);
        }

        $this->get('/login')->assertOk()->assertSee('rel="icon"', false)->assertSee('favicon', false);
    }

    // ------------------------------------------------- pages et formulaires

    public function test_every_public_page_renders(): void
    {
        foreach (self::PAGES as $url) {
            $this->get($url)->assertOk();
        }
    }

    public function test_form_pages_point_to_existing_routes(): void
    {
        // Régression : les formulaires utilisaient des noms de route inexistants et la page répondait 500.
        $this->get('/enseignements/guidance-spirituelle')->assertOk()->assertSee(route('enseignements.guidance.store'), false);
        $this->get('/nous-soutenir/faire-un-don')->assertOk()->assertSee(route('soutenir.donations.store'), false);
        $this->get('/nous-soutenir/devenir-initie')->assertOk()->assertSee(route('soutenir.initie.store'), false);
        $this->get('/nous-soutenir/organiser-une-visite')->assertOk()->assertSee(route('soutenir.visits.store'), false);
    }

    public function test_every_route_name_used_in_views_exists(): void
    {
        $names = collect(app('router')->getRoutes()->getRoutesByName())->keys()->all();
        $missing = [];

        foreach (new \RecursiveIteratorIterator(new \RecursiveDirectoryIterator(resource_path('views'), \FilesystemIterator::SKIP_DOTS)) as $file) {
            if (! str_ends_with($file->getFilename(), '.blade.php')) {
                continue;
            }
            // L'inscription publique est désactivée : ces vues la protègent par Route::has().
            if (preg_match_all("/route\(\s*'([a-z0-9_.-]+)'/i", file_get_contents($file->getPathname()), $m)) {
                foreach ($m[1] as $name) {
                    if (! in_array($name, $names, true) && ! in_array($name, ['register', 'token'], true)) {
                        $missing[$name] = $file->getFilename();
                    }
                }
            }
        }

        $this->assertSame([], $missing, 'Routes introuvables : ' . json_encode($missing));
    }

    // ----------------------------------------------------- accessibilité

    public function test_each_page_has_one_main_one_h1_and_a_skip_link(): void
    {
        foreach (['/', '/a-propos/notre-mission', '/faq', '/contact', '/panier', '/boutique'] as $url) {
            $html = $this->get($url)->assertOk()->getContent();
            $this->assertSame(1, preg_match_all('/<main[\s>]/', $html), $url . ' : un seul <main>');
            $this->assertSame(1, preg_match_all('/<h1[\s>]/', $html), $url . ' : un seul <h1>');
            $this->assertStringContainsString('href="#contenu"', $html);
            $this->assertStringContainsString('id="contenu"', $html);
        }
    }

    public function test_headings_never_skip_a_level(): void
    {
        foreach (self::PAGES as $url) {
            $html = $this->get($url)->getContent();
            preg_match_all('/<h([1-6])[\s>]/', $html, $m);
            $previous = 0;
            foreach ($m[1] as $level) {
                $this->assertLessThanOrEqual($previous + 1, (int) $level, $url . ' : saut de niveau h' . $previous . ' vers h' . $level);
                $previous = (int) $level;
            }
        }
    }

    public function test_every_image_has_alt_and_title(): void
    {
        foreach (['/', '/a-propos/notre-mission', '/a-propos/le-sanctuaire-soclogbo', '/enseignements/les-principes', '/boutique', '/contact'] as $url) {
            $html = $this->get($url)->getContent();
            preg_match_all('/<img\b[^>]*>/i', $html, $imgs);
            foreach ($imgs[0] as $img) {
                $this->assertMatchesRegularExpression('/\salt="[^"]+"/', $img, $url . ' : alt manquant : ' . $img);
                $this->assertMatchesRegularExpression('/\stitle="[^"]+"/', $img, $url . ' : title manquant : ' . $img);
            }
        }
    }

    public function test_icon_only_links_and_buttons_have_an_accessible_name(): void
    {
        $html = $this->get('/')->getContent();

        $this->assertStringContainsString('aria-label="Ouvrir le menu"', $html);
        $this->assertStringContainsString('aria-label="Fermer le menu"', $html);
        $this->assertDoesNotMatchRegularExpression('/<a href="#"><i class="fab/', $html, 'liens sociaux factices « # »');
    }

    public function test_accordions_are_real_buttons_with_aria_expanded(): void
    {
        $html = $this->get('/faq')->assertOk()->getContent();

        $this->assertStringContainsString('<button type="button" class="accordion-title"', $html);
        $this->assertStringContainsString('aria-expanded="true"', $html);
        $this->assertStringContainsString('aria-controls="collapse1"', $html);
        $this->assertDoesNotMatchRegularExpression('/<a class="accordion-title" href="#">/', $html);
    }

    public function test_public_404_uses_the_site_layout(): void
    {
        $this->get('/une-page-qui-n-existe-pas')
            ->assertNotFound()
            ->assertSee('Page introuvable')
            ->assertSee('<main id="contenu"', false)
            ->assertSee('name="robots" content="noindex,follow"', false);
    }

    // ----------------------------------------------------------------- SEO

    public function test_post_without_meta_description_uses_the_start_of_the_content(): void
    {
        $post = $this->makePost();
        $html = $this->get(route('posts.show', $post))->assertOk()->getContent();

        $this->assertStringContainsString("name=\"description\" content=\"Voici le début de l&#039;article", $html);
        $this->assertStringNotContainsString('&amp;#039;', $html, 'description échappée deux fois');
        $this->assertStringContainsString('property="og:image" content="' . asset('storage/posts/test.webp') . '"', $html);
        $this->assertStringContainsString('property="og:type" content="article"', $html);
        $this->assertStringContainsString('"@type":"BlogPosting"', $html);
    }

    public function test_product_page_has_product_schema_and_open_graph(): void
    {
        $category = ProductCategory::create(['name' => 'Objets sacrés', 'slug' => 'objets-sacres']);
        $product = Product::create([
            'product_category_id' => $category->id, 'name' => 'Noix de palmier', 'slug' => 'noix-de-palmier',
            'description' => '<p>Une noix de palmier bénie au sanctuaire.</p>', 'price' => 12.5, 'image' => 'products/noix.jpg', 'is_visible' => true,
        ]);

        $html = $this->get(route('products.show', $product))->assertOk()->getContent();

        $this->assertStringContainsString('"@type":"Product"', $html);
        $this->assertStringContainsString('"@type":"Offer"', $html);
        $this->assertStringContainsString('property="og:type" content="product"', $html);
        $this->assertStringContainsString('property="og:image" content="' . asset('storage/products/noix.jpg') . '"', $html);
    }

    public function test_page_titles_are_unique(): void
    {
        $titles = [];
        foreach (self::PAGES as $url) {
            preg_match('/<title>(.*?)<\/title>/s', $this->get($url)->getContent(), $m);
            $titles[$url] = trim($m[1] ?? '');
        }

        $this->assertSame(count($titles), count(array_unique($titles)), 'Titres en double : ' . json_encode(array_diff_assoc($titles, array_unique($titles))));
    }

    // ------------------------------------------------------ maillage interne

    public function test_inner_pages_get_contextual_links(): void
    {
        $html = $this->get('/enseignements/guidance-spirituelle')->assertOk()->getContent();

        $this->assertStringContainsString('class="related-links"', $html);
        $this->assertStringContainsString(route('enseignements.bain-de-purification'), $html);
        $this->assertStringContainsString('Pour aller plus loin', $html);
    }

    public function test_home_has_no_related_block_and_post_links_to_siblings(): void
    {
        $this->get('/')->assertOk()->assertDontSee('class="related-links"', false);

        $post = $this->makePost();
        Post::create(['category_id' => $post->category_id, 'title' => 'Autre article', 'slug' => 'autre-article',
            'content' => '<p>Autre</p>', 'published_at' => now()->subHours(2)]);

        $this->get(route('posts.show', $post))->assertSee('À lire aussi')->assertSee('Autre article');
    }

    public function test_every_related_route_exists(): void
    {
        $reflection = new \ReflectionClass(InternalLinks::class);
        $related = $reflection->getConstant('RELATED');
        $pages = $reflection->getConstant('PAGES');

        foreach ($related as $route => $targets) {
            $this->assertTrue(app('router')->has($route), $route);
            foreach ($targets as $target) {
                $this->assertTrue(app('router')->has($target), $target);
                $this->assertArrayHasKey($target, $pages);
            }
        }
    }

    // ----------------------------------------------------------- performance

    public function test_layout_has_no_blocking_third_party_assets(): void
    {
        $html = $this->get('/')->getContent();

        $this->assertStringNotContainsString('fonts.googleapis.com', $html);
        $this->assertStringNotContainsString('use.fontawesome.com', $html);
        // Feuille de style sur mesure en ligne (assets/css/pages/home.css) : aucune feuille de style bloquante sur l'accueil.
        $this->assertMatchesRegularExpression('/<style>@font-face/', $html);
        $this->assertStringNotContainsString('rel="stylesheet"', $html);
        $this->assertMatchesRegularExpression('/<script src="[^"]*app\.min\.js[^"]*"[^>]*defer>/', $html);
        $this->assertStringContainsString('rel="preload" href="' . asset('assets/fonts/web/FiraSans-700.woff2') . '"', $html);
    }

    public function test_pages_without_a_tailored_stylesheet_or_with_a_message_keep_the_full_bundle(): void
    {
        // Le panier (contenu variable) n'a pas de feuille sur mesure : il garde app.min.css.
        $this->get('/panier')->assertSee('assets/css/app.min.css', false);

        // Une page affichée avec des erreurs de validation garde aussi la feuille complète.
        $this->followingRedirects()->from('/contact')->post('/contact', [])->assertSee('assets/css/app.min.css', false);
    }

    public function test_tailored_stylesheets_exist_for_main_pages_and_keep_font_paths_absolute(): void
    {
        foreach (['home', 'contact', 'boutique', 'enseignements.guidance', 'a-propos.mission'] as $name) {
            $file = public_path('assets/css/pages/'.$name.'.css');
            $this->assertFileExists($file);
            $css = file_get_contents($file);
            $this->assertStringNotContainsString('url(../', $css, $name);
            $this->assertStringContainsString('/assets/fonts/web/', $css, $name);
            $this->assertLessThan(120 * 1024, strlen($css), $name);
        }
    }

    public function test_hero_image_is_a_real_img_with_high_priority(): void
    {
        $html = $this->get('/')->getContent();

        $this->assertMatchesRegularExpression('/<div class="slide-bg"><img [^>]*fetchpriority="high"/', $html);
        $this->assertStringContainsString('rel="preload" as="image"', $html);
    }

    public function test_bundles_and_fonts_exist(): void
    {
        foreach (['assets/css/app.min.css', 'assets/js/app.min.js', 'assets/fonts/icomoon.woff2', 'assets/fonts/web/fa-solid-900.woff2',
            'assets/fonts/web/Roboto-400.woff2', 'assets/fonts/web/FiraSans-700.woff2'] as $file) {
            $this->assertFileExists(public_path($file));
        }
        $this->assertLessThan(400 * 1024, filesize(public_path('assets/css/app.min.css')));
    }

    public function test_every_asset_referenced_by_the_css_bundle_exists(): void
    {
        $css = file_get_contents(public_path('assets/css/app.min.css'));
        preg_match_all('/url\((?!data:)["\']?([^"\')]+?)(?:[?#][^"\')]*)?["\']?\)/', $css, $m);
        $missing = [];
        foreach (array_unique($m[1]) as $ref) {
            if (! file_exists(public_path('assets/css/' . $ref))) {
                $missing[] = $ref;
            }
        }

        $this->assertSame([], $missing, 'Ressources du CSS introuvables');
    }

    public function test_no_view_references_a_missing_public_image(): void
    {
        $missing = [];
        foreach (new \RecursiveIteratorIterator(new \RecursiveDirectoryIterator(resource_path('views'), \FilesystemIterator::SKIP_DOTS)) as $file) {
            if (! str_ends_with($file->getFilename(), '.php')) {
                continue;
            }
            preg_match_all("#asset\('(assets/[^'{}]+\.(?:jpg|jpeg|png|webp|svg|css|js|woff2?))'\)#", file_get_contents($file->getPathname()), $m);
            foreach ($m[1] as $path) {
                if (! file_exists(public_path($path))) {
                    $missing[$path] = $file->getFilename();
                }
            }
        }

        $this->assertSame([], $missing, 'Fichiers référencés mais absents : ' . json_encode($missing));
    }

    // ------------------------------------------------------------ sécurité

    public function test_security_headers_are_sent(): void
    {
        $response = $this->get('/')->assertOk();

        $this->assertNull($response->headers->get('Cross-Origin-Opener-Policy'), 'COOP fait échouer la mesure Lighthouse');
        $response->assertHeader('X-Content-Type-Options', 'nosniff');
        $response->assertHeader('Referrer-Policy', 'strict-origin-when-cross-origin');
        $csp = $response->headers->get('Content-Security-Policy-Report-Only');
        $this->assertStringContainsString("object-src 'none'", $csp);
        $this->assertStringContainsString("base-uri 'self'", $csp);
        $this->assertMatchesRegularExpression("/script-src 'nonce-[A-Za-z0-9+\\/=]+' 'strict-dynamic'/", $csp);
    }

    public function test_inline_script_carries_the_csp_nonce(): void
    {
        $response = $this->get('/nous-soutenir/faire-un-don')->assertOk();
        preg_match("/'nonce-([^']+)'/", $response->headers->get('Content-Security-Policy-Report-Only'), $m);

        $this->assertStringContainsString('<script nonce="' . $m[1] . '">', $response->getContent());
    }

    public function test_admin_area_is_not_indexable(): void
    {
        $this->get('/login')->assertHeader('X-Robots-Tag', 'noindex, nofollow');
    }

    public function test_robots_and_sitemap_are_served(): void
    {
        $this->assertStringContainsString('Sitemap:', file_get_contents(public_path('robots.txt')));
        $this->get('/sitemap.xml')->assertOk()->assertHeader('Content-Type', 'application/xml; charset=UTF-8');
    }

    // ------------------------------------------------ SEO : FAQ, contenus, réglages

    public function test_faq_page_exposes_faqpage_schema(): void
    {
        $html = $this->get('/faq')->assertOk()->getContent();

        $this->assertStringContainsString('"@type":"FAQPage"', $html);
        $this->assertGreaterThanOrEqual(10, substr_count($html, '"@type":"Question"'));
        $this->assertStringContainsString('"@type":"Answer"', $html);
    }

    public function test_titles_and_descriptions_are_not_double_escaped(): void
    {
        $html = $this->get('/')->assertOk()->getContent();

        $this->assertStringNotContainsString('&amp;#039;', $html);
        $this->assertStringContainsString("<title>ERABA - Royaume d&#039;Amour", $html);
    }

    public function test_no_raw_markdown_asterisks_in_public_views(): void
    {
        foreach (new \RecursiveIteratorIterator(new \RecursiveDirectoryIterator(resource_path('views/pages'), \FilesystemIterator::SKIP_DOTS)) as $file) {
            $this->assertDoesNotMatchRegularExpression('/\*\*[^*<]+\*\*/', file_get_contents($file->getPathname()), $file->getFilename());
        }
    }

    public function test_settings_are_read_once_per_request(): void
    {
        Setting::create(['key' => 'contact_email', 'value' => 'a@b.test']);
        Setting::flushCache();

        \DB::enableQueryLog();
        foreach (range(1, 20) as $i) {
            Setting::get('contact_email');
        }
        $queries = collect(\DB::getQueryLog())->filter(fn ($q) => str_contains($q['query'], 'settings'))->count();

        $this->assertLessThanOrEqual(1, $queries, 'Setting::get doit lire la table au plus une fois');
    }

    public function test_no_junk_html_files_in_public_assets(): void
    {
        $junk = [];
        foreach (new \RecursiveIteratorIterator(new \RecursiveDirectoryIterator(public_path('assets'), \FilesystemIterator::SKIP_DOTS)) as $file) {
            if ($file->getExtension() === 'html') {
                $junk[] = $file->getPathname();
            }
        }

        $this->assertSame([], $junk, 'Fichiers .html égarés dans les ressources');
    }

    // ------------------------------------------------------- administration

    private function superAdmin(): User
    {
        User::factory()->create(['role' => User::ROLE_SUPER_ADMIN]);

        return User::factory()->create(['role' => User::ROLE_SUPER_ADMIN]);
    }

    public function test_admin_layout_is_accessible(): void
    {
        $html = $this->actingAs($this->superAdmin())->get('/admin/dashboard')->assertOk()->getContent();

        $this->assertStringContainsString('<html lang="fr"', $html);
        $this->assertSame(1, preg_match_all('/<main[\s>]/', $html), 'un seul <main>');
        $this->assertSame(1, preg_match_all('/<h1[\s>]/', $html), 'un seul <h1>');
        $this->assertStringContainsString('href="#contenu"', $html);
        $this->assertStringContainsString('rel="icon"', $html);
        $this->assertStringContainsString('aria-label="Afficher ou masquer le menu"', $html);
        $this->assertStringContainsString('aria-label="Notifications"', $html);
        $this->assertStringContainsString('aria-label="Plein écran"', $html);
        $this->assertStringContainsString('<header class="topbar-custom">', $html);
        $this->assertStringContainsString('<nav class="app-sidebar-menu" aria-label="Menu d\'administration">', $html);
    }

    public function test_admin_sidebar_markup_is_balanced(): void
    {
        $html = $this->actingAs($this->superAdmin())->get('/admin/dashboard')->assertOk()->getContent();
        preg_match('#<nav class="app-sidebar-menu".*?</nav>#s', $html, $m);

        $this->assertNotEmpty($m, 'barre latérale introuvable');
        $this->assertSame(substr_count($m[0], '<ul'), substr_count($m[0], '</ul>'), 'balises <ul> déséquilibrées');
        $this->assertSame(substr_count($m[0], '<li'), substr_count($m[0], '</li>'), 'balises <li> déséquilibrées');
    }

    public function test_admin_pages_use_a_single_level_one_heading(): void
    {
        $admin = $this->superAdmin();

        foreach (['/admin/dashboard', '/admin/posts', '/admin/settings', '/admin/system'] as $url) {
            $html = $this->actingAs($admin)->get($url)->assertOk()->getContent();
            $this->assertSame(1, preg_match_all('/<h1[\s>]/', $html), $url);
        }
    }
}
