<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Post;
use App\Models\Product;
use App\Models\ProductCategory;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminContentTest extends TestCase
{
    use RefreshDatabase;

    private function admin(): User
    {
        User::factory()->create(['role' => User::ROLE_SUPER_ADMIN]);

        return User::factory()->create(['role' => User::ROLE_ADMIN]);
    }

    public function test_post_form_renders_quill_editor_without_summernote(): void
    {
        $admin = $this->admin();
        $category = Category::create(['name' => 'Actu', 'slug' => 'actu']);
        $post = Post::create([
            'category_id' => $category->id, 'title' => 'T', 'slug' => 't', 'content' => 'Texte brut',
        ]);

        foreach (['/admin/posts/create', "/admin/posts/{$post->id}/edit"] as $url) {
            $this->actingAs($admin)->get($url)
                ->assertOk()
                ->assertSee('new Quill', false)
                ->assertDontSee('summernote', false);
        }
    }

    public function test_post_content_is_sanitized_and_slug_is_stable_on_update(): void
    {
        $admin = $this->admin();
        $category = Category::create(['name' => 'Actu', 'slug' => 'actu']);

        $this->actingAs($admin)->post('/admin/posts', [
            'title' => 'Mon article',
            'category_id' => $category->id,
            'content' => '<p>Salut</p><script>alert(1)</script>',
        ])->assertRedirect('/admin/posts');

        $post = Post::firstOrFail();
        $this->assertSame('mon-article', $post->slug);
        $this->assertStringNotContainsString('<script', $post->content);
        $this->assertNotNull($post->published_at);

        $this->actingAs($admin)->put("/admin/posts/{$post->id}", [
            'title' => 'Titre complètement différent',
            'category_id' => $category->id,
            'content' => '<p>Mis à jour</p>',
        ])->assertRedirect('/admin/posts');

        $this->assertSame('mon-article', $post->fresh()->slug);
    }

    public function test_duplicate_titles_get_unique_slugs(): void
    {
        $admin = $this->admin();
        $category = Category::create(['name' => 'Actu', 'slug' => 'actu']);
        $payload = ['title' => 'Doublon', 'category_id' => $category->id, 'content' => '<p>x</p>'];

        $this->actingAs($admin)->post('/admin/posts', $payload);
        $this->actingAs($admin)->post('/admin/posts', $payload);

        $this->assertEqualsCanonicalizing(['doublon', 'doublon-2'], Post::pluck('slug')->all());
    }

    public function test_post_can_be_scheduled(): void
    {
        $admin = $this->admin();
        $category = Category::create(['name' => 'Actu', 'slug' => 'actu']);

        $this->actingAs($admin)->post('/admin/posts', [
            'title' => 'Plus tard',
            'category_id' => $category->id,
            'content' => '<p>x</p>',
            'published_at' => now()->addDays(3)->format('Y-m-d\TH:i'),
        ]);

        $this->get('/actualites/plus-tard')->assertNotFound();
        $this->assertSame(0, Post::published()->count());
    }

    public function test_product_description_is_saved_and_sanitized(): void
    {
        $admin = $this->admin();
        $category = ProductCategory::create(['name' => 'Livres', 'slug' => 'livres']);

        $this->actingAs($admin)->post('/admin/products', [
            'name' => 'Livre sacré',
            'description' => '<p onclick="x()">Bonne description</p>',
            'price' => 12,
            'product_category_id' => $category->id,
        ])->assertRedirect('/admin/products');

        $product = Product::firstOrFail();
        $this->assertStringContainsString('Bonne description', $product->description);
        $this->assertStringNotContainsString('onclick', $product->description);
    }
}
