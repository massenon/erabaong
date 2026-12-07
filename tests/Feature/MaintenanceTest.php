<?php

namespace Tests\Feature;

use App\Jobs\RunBackup;
use App\Models\Category;
use App\Models\ContactMessage;
use App\Models\LoginLog;
use App\Models\Post;
use App\Models\Setting;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Bus;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Storage;
use Spatie\Activitylog\Models\Activity;
use Tests\TestCase;

class MaintenanceTest extends TestCase
{
    use RefreshDatabase;

    private function user(string $role = User::ROLE_SUPER_ADMIN): User
    {
        if (User::count() === 0) {
            User::factory()->create(['role' => User::ROLE_SUPER_ADMIN]);
        }

        return User::factory()->create(['role' => $role]);
    }

    // ---------------------------------------------------------------- Journal d'activité

    public function test_content_changes_are_logged_with_the_author(): void
    {
        $admin = $this->user(User::ROLE_ADMIN);
        $category = Category::create(['name' => 'Actu', 'slug' => 'actu']);

        $this->actingAs($admin)->post('/admin/posts', ['title' => 'Mon article', 'category_id' => $category->id, 'content' => '<p>Texte</p>']);

        $log = Activity::where('log_name', 'post')->where('event', 'created')->firstOrFail();
        $this->assertSame($admin->id, $log->causer_id);
        $this->assertSame('Mon article', $log->properties['attributes']['title']);
        $this->assertArrayNotHasKey('content', $log->properties['attributes'], 'Les textes volumineux ne sont pas journalisés.');
    }

    public function test_updates_store_old_and_new_values(): void
    {
        $post = Post::create(['category_id' => Category::create(['name' => 'A', 'slug' => 'a'])->id, 'title' => 'Avant', 'slug' => 'avant', 'content' => 'x']);

        $this->actingAs($this->user())->put("/admin/posts/{$post->id}", ['title' => 'Après', 'category_id' => $post->category_id, 'content' => '<p>x</p>']);

        $log = Activity::where('event', 'updated')->latest('id')->firstOrFail();
        $this->assertSame('Avant', $log->properties['old']['title']);
        $this->assertSame('Après', $log->properties['attributes']['title']);
    }

    public function test_passwords_are_never_logged(): void
    {
        $super = $this->user();

        $this->actingAs($super)->post('/admin/users', [
            'name' => 'Nouveau', 'email' => 'n@example.com', 'role' => 'editor',
            'password' => 'Str0ng-Passw0rd!', 'password_confirmation' => 'Str0ng-Passw0rd!',
        ])->assertSessionHasNoErrors();

        $json = Activity::where('log_name', 'user')->get()->toJson();
        $this->assertStringContainsString('n@example.com', $json);
        $this->assertStringNotContainsString('password', $json);
        $this->assertStringNotContainsString('Str0ng', $json);
    }

    public function test_lead_status_changes_are_logged_but_public_creation_is_not(): void
    {
        $lead = ContactMessage::create(['name' => 'A', 'email' => 'a@example.com', 'subject' => 's', 'message' => 'secret message']);
        $this->assertSame(0, Activity::count());

        $this->actingAs($this->user())->post(route('admin.leads.status', ['type' => 'contacts', 'id' => $lead->id]), ['status' => 'done']);

        $log = Activity::where('log_name', 'contact_message')->firstOrFail();
        $this->assertSame('done', $log->properties['attributes']['status']);
        $this->assertStringNotContainsString('secret message', $log->toJson());
    }

    public function test_settings_changes_log_keys_but_never_values(): void
    {
        $this->actingAs($this->user())->post('/admin/settings', ['app_name' => 'Nouveau Nom', 'mail_password' => 'super-secret-smtp'])
            ->assertSessionHasNoErrors();

        $log = Activity::where('log_name', 'reglages')->firstOrFail();
        $this->assertContains('app_name', $log->properties['keys']);
        $this->assertContains('mail_password', $log->properties['keys']);
        $this->assertStringNotContainsString('super-secret-smtp', $log->toJson());
        $this->assertStringNotContainsString('Nouveau Nom', $log->toJson());
    }

    public function test_activity_page_is_super_admin_only_and_filters(): void
    {
        $super = $this->user();
        Post::create(['category_id' => Category::create(['name' => 'A', 'slug' => 'a'])->id, 'title' => 'T', 'slug' => 't', 'content' => 'x']);

        $this->actingAs($this->user(User::ROLE_ADMIN))->get('/admin/activity')->assertForbidden();
        $this->actingAs($this->user(User::ROLE_EDITOR))->get('/admin/activity')->assertForbidden();

        $this->actingAs($super)->get('/admin/activity')->assertOk()->assertSee('Article');
        $this->actingAs($super)->get('/admin/activity?event=deleted')->assertOk()->assertSee('Aucune activité');
        $this->actingAs($super)->get('/admin/activity?event=hack')->assertSessionHasErrors('event');
    }

    public function test_successful_logins_are_recorded_in_the_login_log(): void
    {
        $user = User::factory()->create(['role' => User::ROLE_ADMIN]);

        $this->post('/login', ['email' => $user->email, 'password' => 'password']);

        $this->assertDatabaseHas('login_logs', ['email' => $user->email, 'successful' => true]);
        $this->assertSame(1, LoginLog::count());
    }

    // ---------------------------------------------------------------- Sauvegardes

    private function fakeBackup(string $name = '2026-11-02-01-30-00.zip'): string
    {
        Storage::fake('local');
        $path = config('backup.backup.name') . '/' . $name;
        Storage::disk('local')->put($path, 'PK-fake-archive');

        return $name;
    }

    public function test_backups_page_lists_archives_and_is_super_admin_only(): void
    {
        $name = $this->fakeBackup();

        $this->actingAs($this->user(User::ROLE_ADMIN))->get('/admin/backups')->assertForbidden();
        $this->actingAs($this->user())->get('/admin/backups')->assertOk()->assertSee($name);
    }

    public function test_backup_can_be_downloaded_and_deleted(): void
    {
        $name = $this->fakeBackup();
        $super = $this->user();

        $this->actingAs($super)->get("/admin/backups/{$name}")->assertOk()->assertDownload($name);

        $this->actingAs($super)->delete("/admin/backups/{$name}")->assertRedirect('/admin/backups');
        Storage::disk('local')->assertMissing(config('backup.backup.name') . '/' . $name);
    }

    public function test_backup_download_rejects_path_traversal_and_unknown_files(): void
    {
        $this->fakeBackup();
        $super = $this->user();

        $this->actingAs($super)->get('/admin/backups/inconnu.zip')->assertNotFound();
        $this->actingAs($super)->get('/admin/backups/..%2F..%2F.env')->assertNotFound();
        $this->actingAs($super)->get('/admin/backups/secret.txt')->assertNotFound();
    }

    public function test_backup_run_dispatches_job_and_validates_scope(): void
    {
        Bus::fake();
        $super = $this->user();

        $this->actingAs($super)->post('/admin/backups/run', ['scope' => 'database'])->assertRedirect('/admin/backups');
        Bus::assertDispatchedAfterResponse(RunBackup::class, fn ($job) => $job->onlyDatabase === true);

        $this->actingAs($super)->post('/admin/backups/run', ['scope' => 'rm -rf'])->assertSessionHasErrors('scope');
        $this->actingAs($this->user(User::ROLE_ADMIN))->post('/admin/backups/run', ['scope' => 'full'])->assertForbidden();
    }

    public function test_backup_last_run_status_is_displayed(): void
    {
        Storage::fake('local');
        Cache::put('backup.last_run', ['status' => 'failed', 'at' => now()->toIso8601String(), 'by' => 'Admin', 'message' => 'mysqldump introuvable']);

        $this->actingAs($this->user())->get('/admin/backups')->assertOk()->assertSee('échouée')->assertSee('mysqldump introuvable');
    }

    public function test_backups_are_scheduled(): void
    {
        $this->artisan('schedule:list')->expectsOutputToContain('backup:run')->assertSuccessful();
    }

    // ---------------------------------------------------------------- Système

    public function test_system_page_shows_checks_versions_and_is_super_admin_only(): void
    {
        Storage::fake('local');
        Setting::flushCache();

        $this->actingAs($this->user(User::ROLE_ADMIN))->get('/admin/system')->assertForbidden();

        $this->actingAs($this->user())->get('/admin/system')
            ->assertOk()
            ->assertSee('Contrôles')
            ->assertSee('laravel/framework')
            ->assertSee('spatie/laravel-backup')
            ->assertSee('Aucune sauvegarde trouvée');
    }

    public function test_system_check_warns_when_debug_is_on_in_production(): void
    {
        config(['app.env' => 'production', 'app.debug' => true]);

        $checks = collect(\App\Support\SystemInfo::checks());

        $this->assertSame('danger', $checks->firstWhere('label', 'Mode debug activé')['level']);
    }

    // ---------------------------------------------------------------- Menu

    public function test_sidebar_hides_sections_by_role(): void
    {
        $this->actingAs($this->user(User::ROLE_EDITOR))->get('/admin/dashboard')
            ->assertOk()
            ->assertSee('Médiathèque')
            ->assertDontSee('Sauvegardes')
            ->assertDontSee('Messages de Contact');

        $this->actingAs($this->user())->get('/admin/dashboard')
            ->assertSee('Sauvegardes')
            ->assertSee("Journal d'activité", false)
            ->assertSee('Messages de Contact');
    }
}
