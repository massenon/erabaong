<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Post;
use App\Models\Setting;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SeoTest extends TestCase
{
    use RefreshDatabase;

    private function makePost(array $attributes = []): Post
    {
        $category = Category::firstOrCreate(['slug' => 'enseignements'], ['name' => 'Enseignements']);

        return Post::create(array_merge([
            'category_id' => $category->id,
            'title' => 'Un article',
            'slug' => 'un-article',
            'content' => '<p>Contenu de l\'article.</p>',
            'meta_title' => 'Un article SEO',
            'meta_description' => 'Description de l\'article.',
            'published_at' => now()->subDay(),
        ], $attributes));
    }

    public function test_home_exposes_open_graph_twitter_canonical_and_json_ld(): void
    {
        $html = $this->get('/')->assertOk()->getContent();

        $this->assertStringContainsString('<link rel="canonical" href="' . url('/') . '">', $html);
        $this->assertStringContainsString('property="og:title"', $html);
        $this->assertStringContainsString('property="og:image"', $html);
        $this->assertStringContainsString('name="twitter:card" content="summary_large_image"', $html);
        $this->assertStringContainsString('application/ld+json', $html);
        $this->assertStringContainsString('"@type":"NGO"', $html);
    }

    public function test_inner_page_has_breadcrumb_json_ld(): void
    {
        $this->get('/a-propos/notre-mission')
            ->assertOk()
            ->assertSee('"@type":"BreadcrumbList"', false);
    }

    public function test_post_page_has_article_schema_and_og_type(): void
    {
        $post = $this->makePost();

        $this->get(route('posts.show', $post->slug))
            ->assertOk()
            ->assertSee('property="og:type" content="article"', false)
            ->assertSee('"@type":"BlogPosting"', false)
            ->assertSee('<title>Un article SEO | ERABA</title>', false);
    }

    public function test_scheduled_post_is_not_public_nor_in_sitemap(): void
    {
        $future = $this->makePost(['slug' => 'programme', 'title' => 'Programmé', 'published_at' => now()->addWeek()]);
        $live = $this->makePost(['slug' => 'en-ligne', 'title' => 'En ligne']);

        $this->get(route('posts.show', $future->slug))->assertNotFound();
        $this->get(route('posts.show', $live->slug))->assertOk();

        $sitemap = $this->get('/sitemap.xml')->assertOk()->getContent();
        $this->assertStringContainsString('/actualites/en-ligne', $sitemap);
        $this->assertStringNotContainsString('/actualites/programme', $sitemap);
    }

    public function test_cart_is_noindex(): void
    {
        $this->get('/panier')->assertOk()->assertSee('content="noindex,follow"', false);
    }

    public function test_search_console_and_analytics_ids_are_injected_from_settings(): void
    {
        Setting::create(['key' => 'ga_measurement_id', 'value' => 'G-TEST1234']);
        Setting::create(['key' => 'search_console_verification', 'value' => 'abc123']);

        $this->get('/')
            ->assertSee('G-TEST1234', false)
            ->assertSee('name="google-site-verification" content="abc123"', false);
    }

    public function test_robots_txt_blocks_admin_and_declares_sitemap(): void
    {
        $robots = file_get_contents(public_path('robots.txt'));

        $this->assertStringContainsString('Disallow: /admin', $robots);
        $this->assertStringContainsString('Sitemap:', $robots);
    }
}
