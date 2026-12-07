<?php

namespace Tests\Feature;

use App\Models\ContactMessage;
use App\Models\Setting;
use App\Models\User;
use App\Support\RichText;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SecurityTest extends TestCase
{
    use RefreshDatabase;

    private function userWithRole(string $role): User
    {
        // Le premier utilisateur (id 1) est toujours super-admin : on le réserve.
        if (User::count() === 0) {
            User::factory()->create(['role' => User::ROLE_SUPER_ADMIN]);
        }

        return User::factory()->create(['role' => $role]);
    }

    public function test_guests_cannot_reach_admin(): void
    {
        $this->get('/admin/dashboard')->assertRedirect('/login');
    }

    public function test_editor_cannot_manage_users_settings_or_logs(): void
    {
        $editor = $this->userWithRole(User::ROLE_EDITOR);

        $this->actingAs($editor)->get('/admin/users')->assertForbidden();
        $this->actingAs($editor)->get('/admin/settings')->assertForbidden();
        $this->actingAs($editor)->get('/admin/login-logs')->assertForbidden();
        $this->actingAs($editor)->get('/admin/posts')->assertOk();
    }

    public function test_admin_can_edit_settings_but_not_users(): void
    {
        $admin = $this->userWithRole(User::ROLE_ADMIN);

        $this->actingAs($admin)->get('/admin/settings')->assertOk();
        $this->actingAs($admin)->get('/admin/users')->assertForbidden();
    }

    public function test_super_admin_can_manage_users(): void
    {
        $super = $this->userWithRole(User::ROLE_SUPER_ADMIN);

        $this->actingAs($super)->get('/admin/users')->assertOk();
    }

    public function test_user_role_must_be_a_known_role(): void
    {
        $super = $this->userWithRole(User::ROLE_SUPER_ADMIN);

        $this->actingAs($super)->post('/admin/users', [
            'name' => 'X',
            'email' => 'x@example.com',
            'password' => 'Str0ng-Passw0rd!',
            'password_confirmation' => 'Str0ng-Passw0rd!',
            'role' => 'root',
        ])->assertSessionHasErrors('role');
    }

    public function test_settings_ignore_unknown_keys_and_keep_existing_secrets(): void
    {
        $admin = $this->userWithRole(User::ROLE_ADMIN);
        Setting::create(['key' => 'mail_password', 'value' => 'secret']);

        $this->actingAs($admin)->post('/admin/settings', [
            'app_name' => 'ERABA',
            'mail_password' => '',
            'is_admin' => '1',
        ])->assertSessionHasNoErrors();

        $this->assertDatabaseMissing('settings', ['key' => 'is_admin']);
        $this->assertSame('secret', Setting::where('key', 'mail_password')->value('value'));
    }

    public function test_unchecked_payment_switch_is_saved_as_disabled(): void
    {
        $admin = $this->userWithRole(User::ROLE_ADMIN);
        Setting::create(['key' => 'payment_manual_enabled', 'value' => '1']);

        $this->actingAs($admin)->post('/admin/settings', ['app_name' => 'ERABA']);

        $this->assertSame('0', Setting::where('key', 'payment_manual_enabled')->value('value'));
    }

    public function test_settings_reject_invalid_analytics_id(): void
    {
        $admin = $this->userWithRole(User::ROLE_ADMIN);

        $this->actingAs($admin)->post('/admin/settings', ['ga_measurement_id' => '"><script>'])
            ->assertSessionHasErrors('ga_measurement_id');
    }

    public function test_honeypot_discards_bot_submissions(): void
    {
        $this->post('/contact', [
            'name' => 'Bot',
            'email' => 'bot@example.com',
            'subject' => 'Spam',
            'message' => 'Achetez',
            'website_url' => 'http://spam.example',
        ])->assertRedirect();

        $this->assertSame(0, ContactMessage::count());
    }

    public function test_contact_form_is_rate_limited(): void
    {
        for ($i = 0; $i < 5; $i++) {
            $this->post('/contact', ['name' => '']);
        }

        $this->post('/contact', ['name' => ''])->assertStatus(429);
    }

    public function test_security_headers_are_present(): void
    {
        $this->get('/')
            ->assertHeader('X-Content-Type-Options', 'nosniff')
            ->assertHeader('X-Frame-Options', 'SAMEORIGIN');
    }

    public function test_rich_text_is_sanitized(): void
    {
        $clean = RichText::sanitize('<p onclick="x()">Bonjour</p><script>alert(1)</script><a href="javascript:alert(1)">lien</a>');

        $this->assertStringNotContainsString('<script', $clean);
        $this->assertStringNotContainsString('onclick', $clean);
        $this->assertStringNotContainsString('javascript:', $clean);
        $this->assertStringContainsString('Bonjour', $clean);
    }

    public function test_legacy_plain_text_is_converted_to_paragraphs(): void
    {
        $html = RichText::sanitize("Premier paragraphe\n\nSecond paragraphe & suite");

        $this->assertStringContainsString('<p>Premier paragraphe</p>', $html);
        $this->assertStringContainsString('<p>Second paragraphe &amp; suite</p>', $html);
    }
}
