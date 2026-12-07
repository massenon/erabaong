<?php

namespace Tests\Feature;

use App\Models\Media;
use App\Models\Page;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class CmsTest extends TestCase
{
    use RefreshDatabase;

    private function user(string $role = User::ROLE_EDITOR): User
    {
        if (User::count() === 0) {
            User::factory()->create(['role' => User::ROLE_SUPER_ADMIN]);
        }

        return User::factory()->create(['role' => $role]);
    }

    // ---------------------------------------------------------------- Pages

    public function test_editor_can_create_a_page_with_sanitized_content_and_default_seo(): void
    {
        $this->actingAs($this->user())->post('/admin/cms-pages', [
            'title' => 'Nos partenaires',
            'content' => '<p>Merci à tous.</p><script>alert(1)</script>',
            'is_published' => '1',
        ])->assertRedirect();

        $page = Page::firstOrFail();
        $this->assertSame('nos-partenaires', $page->slug);
        $this->assertStringNotContainsString('<script', $page->content);
        $this->assertSame('Merci à tous.', $page->meta_description);
        $this->assertTrue($page->is_published);
    }

    public function test_published_page_is_public_with_seo_and_breadcrumb(): void
    {
        $page = Page::create(['title' => 'Partenaires', 'slug' => 'partenaires', 'content' => '<p>Texte public</p>', 'meta_title' => 'Nos partenaires ERABA', 'is_published' => true]);

        $this->get(route('cms.page', $page->slug))
            ->assertOk()
            ->assertSee('Texte public')
            ->assertSee('<title>Nos partenaires ERABA | ERABA</title>', false)
            ->assertSee('"@type":"BreadcrumbList"', false);
    }

    public function test_draft_page_is_hidden_and_absent_from_sitemap(): void
    {
        Page::create(['title' => 'Brouillon', 'slug' => 'brouillon', 'content' => '<p>x</p>', 'is_published' => false]);
        Page::create(['title' => 'En ligne', 'slug' => 'en-ligne', 'content' => '<p>x</p>', 'is_published' => true]);

        $this->get('/page/brouillon')->assertNotFound();

        $sitemap = $this->get('/sitemap.xml')->getContent();
        $this->assertStringContainsString('/page/en-ligne', $sitemap);
        $this->assertStringNotContainsString('/page/brouillon', $sitemap);
    }

    public function test_footer_links_only_to_published_pages_flagged_for_footer(): void
    {
        Page::create(['title' => 'Lien Pied Visible', 'slug' => 'visible', 'content' => '<p>x</p>', 'is_published' => true, 'show_in_footer' => true]);
        Page::create(['title' => 'Lien Pied Brouillon', 'slug' => 'cache', 'content' => '<p>x</p>', 'is_published' => false, 'show_in_footer' => true]);
        Page::create(['title' => 'Lien Pied Absent', 'slug' => 'absent', 'content' => '<p>x</p>', 'is_published' => true, 'show_in_footer' => false]);

        $this->get('/')->assertSee('Lien Pied Visible')->assertDontSee('Lien Pied Brouillon')->assertDontSee('Lien Pied Absent');
    }

    public function test_slugs_are_unique_reserved_words_are_avoided_and_slug_is_stable(): void
    {
        $editor = $this->user();
        $payload = ['title' => 'Doublon', 'content' => '<p>x</p>'];

        $this->actingAs($editor)->post('/admin/cms-pages', $payload);
        $this->actingAs($editor)->post('/admin/cms-pages', $payload);
        $this->actingAs($editor)->post('/admin/cms-pages', ['title' => 'Admin', 'content' => '<p>x</p>']);

        $this->assertEqualsCanonicalizing(['doublon', 'doublon-2', 'admin-page'], Page::pluck('slug')->all());

        $page = Page::where('slug', 'doublon')->first();
        $this->actingAs($editor)->put("/admin/cms-pages/{$page->slug}", ['title' => 'Titre changé', 'content' => '<p>y</p>']);
        $this->assertSame('doublon', $page->fresh()->slug);
    }

    public function test_invalid_slug_is_rejected(): void
    {
        $this->actingAs($this->user())->post('/admin/cms-pages', [
            'title' => 'X', 'content' => '<p>x</p>', 'slug' => '../etc/passwd',
        ])->assertSessionHasErrors('slug');
    }

    public function test_page_forms_render_with_quill(): void
    {
        $page = Page::create(['title' => 'P', 'slug' => 'p', 'content' => '<p>x</p>', 'is_published' => true]);
        $editor = $this->user();

        $this->actingAs($editor)->get('/admin/cms-pages')->assertOk()->assertSee('/page/p');
        $this->actingAs($editor)->get('/admin/cms-pages/create')->assertOk()->assertSee('new Quill', false);
        $this->actingAs($editor)->get('/admin/cms-pages/p/edit')->assertOk()->assertSee('new Quill', false);
    }

    // ---------------------------------------------------------------- Médiathèque

    public function test_image_upload_is_resized_thumbnailed_and_recorded(): void
    {
        Storage::fake('public');

        $response = $this->actingAs($this->user())->postJson('/admin/media', [
            'file' => UploadedFile::fake()->image('Grande Photo.jpg', 3200, 2400),
        ])->assertCreated();

        $media = Media::firstOrFail();
        $this->assertSame('image', $media->type);
        $this->assertLessThanOrEqual(2000, $media->width);
        $this->assertLessThanOrEqual(2000, $media->height);
        $this->assertSame('grande photo', $media->alt);
        $this->assertNotNull($media->thumb_path);
        Storage::disk('public')->assertExists([$media->path, $media->thumb_path]);
        $this->assertStringContainsString('media/', $response->json('0.url'));
    }

    public function test_pdf_and_video_are_kept_as_is(): void
    {
        Storage::fake('public');
        $editor = $this->user();

        $this->actingAs($editor)->post('/admin/media', [
            'files' => [
                UploadedFile::fake()->create('programme.pdf', 120, 'application/pdf'),
                UploadedFile::fake()->create('visite.mp4', 2048, 'video/mp4'),
            ],
        ])->assertRedirect('/admin/media');

        $this->assertEqualsCanonicalizing(['pdf', 'video'], Media::pluck('type')->all());
        $this->assertNull(Media::where('type', 'pdf')->first()->thumb_path);
    }

    public function test_dangerous_file_types_are_rejected(): void
    {
        Storage::fake('public');
        $editor = $this->user();

        foreach (['shell.php' => 'text/x-php', 'logo.svg' => 'image/svg+xml', 'page.html' => 'text/html'] as $name => $mime) {
            $this->actingAs($editor)->postJson('/admin/media', [
                'file' => UploadedFile::fake()->create($name, 10, $mime),
            ])->assertStatus(422);
        }

        $this->assertSame(0, Media::count());
    }

    public function test_media_alt_can_be_edited_and_files_are_deleted_with_the_record(): void
    {
        Storage::fake('public');
        $editor = $this->user();
        $this->actingAs($editor)->postJson('/admin/media', ['file' => UploadedFile::fake()->image('a.png', 800, 600)]);
        $media = Media::firstOrFail();

        $this->actingAs($editor)->put("/admin/media/{$media->id}", ['alt' => 'Un temple', 'title' => 'Temple'])->assertSessionHasNoErrors();
        $this->assertSame('Un temple', $media->fresh()->alt);

        $this->actingAs($editor)->delete("/admin/media/{$media->id}");
        $this->assertSame(0, Media::count());
        Storage::disk('public')->assertMissing([$media->path, $media->thumb_path]);
    }

    public function test_media_library_lists_and_filters(): void
    {
        Storage::fake('public');
        $editor = $this->user();
        $this->actingAs($editor)->postJson('/admin/media', ['file' => UploadedFile::fake()->image('sanctuaire.jpg', 400, 300)]);
        $this->actingAs($editor)->postJson('/admin/media', ['file' => UploadedFile::fake()->create('guide.pdf', 50, 'application/pdf')]);

        $this->actingAs($editor)->get('/admin/media')->assertOk()->assertSee('sanctuaire.jpg')->assertSee('guide.pdf');
        $response = $this->actingAs($editor)->get('/admin/media?type=pdf')->assertOk();
        $this->assertSame(['guide.pdf'], $response->viewData('media')->pluck('name')->all());
    }

    public function test_guests_cannot_upload(): void
    {
        $this->postJson('/admin/media', ['file' => UploadedFile::fake()->image('x.jpg')])->assertUnauthorized();
    }
}
