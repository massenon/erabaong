<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * Non-régression de l'allègement du JavaScript : diaporama d'accueil natif, modules chargés à la demande,
 * sous-ensemble de la police d'icônes, image principale sans dépendance à un script.
 */
class JsPerformanceTest extends TestCase
{
    use RefreshDatabase;

    private function read(string $path): string
    {
        return (string) file_get_contents(base_path($path));
    }

    public function test_home_hero_is_native_and_first_slide_is_visible_without_script(): void
    {
        $html = $this->get('/')->assertOk()->getContent();

        // Le diaporama d'accueil n'utilise plus Slick : le conteneur est « hero-slider » et la 1re diapositive est active.
        $this->assertStringContainsString('class="hero-slider', $html);
        $this->assertMatchesRegularExpression('/<div class="slide-item[^"]*\bis-active\b/', $html);
        $this->assertSame(1, preg_match_all('/<div class="slide-item[^"]*\bis-active\b/', $html), 'Une seule diapositive active au départ.');

        // L'image principale (LCP) est une vraie balise <img> avec alt et title, prioritaire, jamais paresseuse.
        $this->assertMatchesRegularExpression('/<img[^>]+sliders\/2\.webp[^>]+fetchpriority="high"/', $html);
        $this->assertDoesNotMatchRegularExpression('/<img[^>]+sliders\/2\.webp[^>]+loading="lazy"/', $html);
        $this->assertMatchesRegularExpression('/<img[^>]+sliders\/2\.webp[^>]+alt="[^"]+"[^>]+title="[^"]+"/', $html);

        // Les autres diapositives chargent leur image à la demande.
        foreach (['1', '3', '4'] as $n) {
            $this->assertMatchesRegularExpression('/<img[^>]+sliders\/'.$n.'\.webp[^>]+loading="lazy"/', $html);
        }
    }

    public function test_home_and_simple_pages_do_not_load_jquery_up_front(): void
    {
        foreach (['/', '/faq', '/mentions-legales', '/a-propos/notre-mission', '/panier', '/actualites'] as $url) {
            $html = $this->get($url)->assertOk()->getContent();
            $this->assertStringNotContainsString('jq.min.js', $html, "$url ne doit pas télécharger jQuery au chargement.");
            $this->assertStringContainsString('assets/js/app.min.js', $html);
            $this->assertStringNotContainsString('jquery', strtolower($html), $url);
        }
    }

    public function test_pages_with_a_lightbox_load_the_jq_module_on_demand(): void
    {
        foreach (['/a-propos/galerie', '/a-propos/notre-histoire'] as $url) {
            $html = $this->get($url)->assertOk()->getContent();
            // Aucune balise ne télécharge jQuery au chargement : core.js le demande à l'approche de l'élément qui en a besoin.
            $this->assertStringNotContainsString('jq.min.js', $html, "$url ne doit pas télécharger jQuery au chargement.");
            $this->assertMatchesRegularExpression('/popup-video|popup-gallery-item/', $html, "$url doit contenir un élément qui déclenche le module jq.");
        }

        $core = $this->read('public/assets/js/core.js');
        $this->assertStringContainsString('IntersectionObserver', $core);
        $this->assertStringContainsString("jq.min.js", $core);
    }

    public function test_carousels_and_selects_no_longer_need_jquery(): void
    {
        // Carrousels natifs : script dédié (defer) sur les seules pages qui ont un bloc .slick-carousel, jamais jQuery.
        foreach (['/', '/a-propos/notre-mission', '/a-propos/temoignages', '/nous-soutenir/organiser-une-visite'] as $url) {
            $html = $this->get($url)->assertOk()->getContent();
            $this->assertStringContainsString('slick-carousel', $html, $url);
            $this->assertMatchesRegularExpression('#<script src="[^"]*assets/js/carousel\.min\.js[^"]*"[^>]* defer>#', $html, "$url charge les carrousels natifs.");
            $this->assertStringNotContainsString('jq.min.js', $html, $url);
        }
        foreach (['/faq', '/contact', '/boutique', '/mentions-legales'] as $url) {
            $this->assertStringNotContainsString('carousel.min.js', $this->get($url)->assertOk()->getContent(), $url);
        }

        // Listes déroulantes natives, avec un nom accessible.
        $this->assertStringContainsString('<select id="subject" name="subject" class="form-control"', $this->get('/contact')->getContent());
        $this->assertMatchesRegularExpression('/<select class="form-control" aria-label="[^"]+">/', $this->get('/boutique')->getContent());
        $this->assertStringContainsString('select.form-control', $this->read('public/assets/css/a11y.css'));
        $this->assertStringNotContainsString("'select", $this->read('public/assets/js/core.js'), 'Une liste déroulante ne déclenche plus le chargement de jQuery.');
    }

    public function test_built_assets_are_split_and_present(): void
    {
        foreach (['app.min.js', 'carousel.min.js', 'jq.min.js'] as $file) {
            $this->assertFileExists(public_path('assets/js/'.$file));
            $this->assertGreaterThan(1000, filesize(public_path('assets/js/'.$file)), $file);
        }

        $main = $this->read('public/assets/js/app.min.js');
        $this->assertStringContainsString('hero-slider', $main, 'Le diaporama natif doit être dans le bundle principal.');
        $this->assertStringNotContainsString('jQuery', $main, 'Le bundle principal ne contient plus jQuery.');
        $this->assertStringNotContainsString('slickGoTo', $main);
        $this->assertStringNotContainsString('bootstrap', strtolower(substr($main, 0, 400)));
        $this->assertLessThan(30000, filesize(public_path('assets/js/app.min.js')), 'Le bundle principal doit rester très léger.');

        $carousel = $this->read('public/assets/js/carousel.min.js');
        $this->assertStringContainsString('slick-track', $carousel, 'Le carrousel natif reprend les classes de Slick.');
        $this->assertStringNotContainsString('jQuery', $carousel);
        $this->assertLessThan(8000, filesize(public_path('assets/js/carousel.min.js')));

        $jq = $this->read('public/assets/js/jq.min.js');
        $this->assertStringContainsString('magnificPopup', $jq);
        $this->assertStringNotContainsString('slickGoTo', $jq, 'Slick est retiré, il n est plus embarqué.');
        $this->assertStringNotContainsString('niceSelect', $jq, 'Nice Select est retiré, il n est plus embarqué.');
        $this->assertStringContainsString('erabaJqLoaded', $jq, 'Le module jq doit prévenir core.js quand il est prêt.');
    }

    public function test_core_replaces_bootstrap_dropdown_and_collapse_attributes_still_used_by_views(): void
    {
        // Les vues gardent les attributs data-bs-* ; c'est core.js qui les interprète (plus de Bootstrap JS).
        $header = $this->get('/')->assertOk()->getContent();
        $this->assertStringContainsString('data-bs-toggle="dropdown"', $header);

        $core = $this->read('public/assets/js/core.js');
        $this->assertStringContainsString('data-bs-toggle', $core);
        $this->assertStringContainsString('collapsing', $core);

        $guide = $this->get('/a-propos/le-guide-edomahoussi')->assertOk()->getContent();
        $this->assertStringContainsString('data-bs-toggle="collapse"', $guide);
        $this->assertStringContainsString('aria-expanded="true"', $guide);
    }

    public function test_backgrounds_no_longer_depend_on_a_script(): void
    {
        foreach (['core.js', 'jq-features.js', 'hero-slider.js'] as $file) {
            $this->assertStringNotContainsString("'background-image'", $this->read('public/assets/js/'.$file), 'Les fonds d\'image sont gérés en CSS : plus de conversion par script.');
        }

        $css = $this->read('public/assets/css/a11y.css');
        $this->assertStringContainsString('.bg-img > img', $css);
        $this->assertStringNotContainsString('div.bg-img > img:only-child', $css);

        // Les images de fond restent de vraies balises <img> dans le HTML (alt + title).
        $html = $this->get('/enseignements/guidance-spirituelle')->assertOk()->getContent();
        $this->assertMatchesRegularExpression('/<div class="bg-img"><img[^>]+src=/', $html);
    }

    public function test_icon_font_is_a_small_subset(): void
    {
        $subset = public_path('assets/fonts/icomoon-subset.woff2');
        $this->assertFileExists($subset);
        $this->assertLessThan(20000, filesize($subset), 'Le sous-ensemble de la police d\'icônes doit rester petit.');
        $this->assertStringContainsString('icomoon-subset.woff2', $this->read('public/assets/css/icons.css'));
        $this->assertStringContainsString('icomoon-subset.woff2', $this->read('public/assets/css/app.min.css'));
        $this->assertStringNotContainsString('icomoon.woff)', $this->read('public/assets/css/app.min.css'), 'Plus de repli vers l\'ancienne police complète.');
    }

    public function test_every_icon_used_by_the_site_is_in_the_font_subset(): void
    {
        // Les classes d'icônes écrites dans les vues doivent exister dans la feuille d'icônes, donc dans le sous-ensemble.
        // (Site public uniquement : l'administration a son propre thème et ses propres icônes.)
        $used = [];
        foreach (['pages', 'layouts'] as $dir) {
            foreach (new \RecursiveIteratorIterator(new \RecursiveDirectoryIterator(resource_path('views/'.$dir))) as $f) {
                if ($f->isFile() && str_ends_with($f->getFilename(), '.php')) {
                    preg_match_all('/\bicon-[a-z0-9-]+/', (string) file_get_contents($f->getPathname()), $m);
                    $used = array_merge($used, $m[0]);
                }
            }
        }
        $used = array_values(array_unique(array_filter($used, fn ($c) => ! in_array($c, ['icon-16', 'icon-32', 'icon-192', 'icon-512'], true))));
        $css = $this->read('public/assets/css/app.min.css');
        foreach ($used as $class) {
            $this->assertStringContainsString($class.':before', $css, "L'icône $class est utilisée mais absente de la feuille d'icônes.");
        }
        $this->assertNotEmpty($used);
    }

    public function test_logo_is_not_prioritised_over_the_main_image(): void
    {
        $html = $this->get('/')->assertOk()->getContent();
        $this->assertDoesNotMatchRegularExpression('/<img[^>]+eraba-logo\.(?:png|webp)[^>]+fetchpriority="high"/', $html);
    }

    public function test_hero_slide_titles_are_all_level_two_headings(): void
    {
        $html = $this->get('/')->assertOk()->getContent();
        // Un seul h1 (masqué visuellement) puis uniquement des h2 dans le diaporama : pas de saut de niveau, quelle que soit la diapositive affichée.
        $this->assertSame(1, preg_match_all('/<h1[ >]/', $html));
        $this->assertSame(0, preg_match_all('/<h3 class="slide-title"/', $html));
        $this->assertSame(4, preg_match_all('/<h2 class="slide-title"/', $html));
    }

    public function test_llms_txt_is_present_and_follows_the_recommendations(): void
    {
        $path = public_path('llms.txt');
        $this->assertFileExists($path);
        $txt = (string) file_get_contents($path);
        $this->assertMatchesRegularExpression('/\A# \S/', $txt, 'llms.txt commence par un titre de niveau 1.');
        $this->assertMatchesRegularExpression('/^> \S/m', $txt, 'Un résumé en citation suit le titre.');
        // Tous les liens du fichier pointent vers des pages publiques existantes.
        preg_match_all('#\]\(https://erabaong\.com(/[^)\s]*)\)#', $txt, $m);
        $this->assertNotEmpty($m[1]);
        foreach (array_unique($m[1]) as $uri) {
            $this->get($uri)->assertOk();
        }
    }

    public function test_header_logo_is_small_webp_with_srcset_and_sizes(): void
    {
        $html = $this->get('/')->assertOk()->getContent();
        $this->assertMatchesRegularExpression('/<img[^>]+eraba-logo\.webp[^>]+srcset="[^"]*eraba-logo-280\.webp 280w[^"]*"[^>]+sizes="[^"]+"[^>]+alt="[^"]+"[^>]+title="[^"]+"/', $html);
        $this->assertLessThan(8000, filesize(public_path('assets/images/logo/eraba-logo.webp')));
        $this->assertLessThan(4000, filesize(public_path('assets/images/logo/eraba-logo-280.webp')));
    }

    public function test_robots_txt_keeps_private_areas_out_and_points_to_the_sitemap(): void
    {
        $robots = (string) file_get_contents(public_path('robots.txt'));
        $this->assertStringContainsString('Disallow: /admin', $robots);
        $this->assertStringContainsString('Sitemap: https://erabaong.com/sitemap.xml', $robots);
    }

    public function test_fonts_are_small_and_roboto_weights_are_not_a_duplicated_variable_font(): void
    {
        $r4 = filesize(public_path('assets/fonts/web/Roboto-400.woff2'));
        $r7 = filesize(public_path('assets/fonts/web/Roboto-700.woff2'));
        $this->assertLessThan(20000, $r4);
        $this->assertLessThan(20000, $r7);
        $this->assertNotSame(md5_file(public_path('assets/fonts/web/Roboto-400.woff2')), md5_file(public_path('assets/fonts/web/Roboto-700.woff2')), 'Les deux graisses ne doivent pas être le même fichier.');
        foreach (['300', '400', '500', '700'] as $w) {
            $this->assertLessThan(20000, filesize(public_path("assets/fonts/web/FiraSans-$w.woff2")));
        }
    }
}
