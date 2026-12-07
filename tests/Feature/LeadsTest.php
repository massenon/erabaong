<?php

namespace Tests\Feature;

use App\Enums\LeadStatus;
use App\Models\ContactMessage;
use App\Models\Initiation;
use App\Models\NewsletterSubscriber;
use App\Models\Setting;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class LeadsTest extends TestCase
{
    use RefreshDatabase;

    private function admin(string $role = User::ROLE_ADMIN): User
    {
        if (User::count() === 0) {
            User::factory()->create(['role' => User::ROLE_SUPER_ADMIN]);
        }

        return User::factory()->create(['role' => $role]);
    }

    private function contact(array $attributes = []): ContactMessage
    {
        return ContactMessage::create($attributes + [
            'name' => 'Ada',
            'email' => 'ada@example.com',
            'subject' => 'Bonjour',
            'message' => 'Un message',
        ]);
    }

    public function test_new_leads_default_to_new_status(): void
    {
        $this->assertSame(LeadStatus::New, $this->contact()->fresh()->status);
    }

    public function test_admin_can_change_status_and_handled_at_is_set(): void
    {
        $lead = $this->contact();

        $this->actingAs($this->admin())
            ->post(route('admin.leads.status', ['type' => 'contacts', 'id' => $lead->id]), ['status' => 'done'])
            ->assertSessionHas('success');

        $lead->refresh();
        $this->assertSame(LeadStatus::Done, $lead->status);
        $this->assertNotNull($lead->handled_at);

        $this->actingAs($this->admin())
            ->post(route('admin.leads.status', ['type' => 'contacts', 'id' => $lead->id]), ['status' => 'new']);
        $this->assertNull($lead->fresh()->handled_at);
    }

    public function test_invalid_status_or_type_is_rejected(): void
    {
        $lead = $this->contact();
        $admin = $this->admin();

        $this->actingAs($admin)
            ->post(route('admin.leads.status', ['type' => 'contacts', 'id' => $lead->id]), ['status' => 'hacked'])
            ->assertSessionHasErrors('status');

        $this->actingAs($admin)
            ->post('/admin/leads/users/1/status', ['status' => 'done'])
            ->assertNotFound();
    }

    public function test_editor_cannot_access_leads(): void
    {
        $lead = $this->contact();
        $editor = $this->admin(User::ROLE_EDITOR);

        $this->actingAs($editor)->get('/admin/contact-messages')->assertForbidden();
        $this->actingAs($editor)->get('/admin/leads/contacts/export')->assertForbidden();
        $this->actingAs($editor)->post(route('admin.leads.status', ['type' => 'contacts', 'id' => $lead->id]), ['status' => 'done'])->assertForbidden();
        $this->actingAs($editor)->get('/admin/newsletter')->assertForbidden();
    }

    public function test_index_filters_by_status(): void
    {
        $this->contact(['name' => 'Nouveau Contact']);
        $done = $this->contact(['name' => 'Contact Traite']);
        $done->changeStatus(LeadStatus::Done);

        $response = $this->actingAs($this->admin())->get('/admin/contact-messages?status=done')->assertOk();

        $this->assertSame(['Contact Traite'], $response->viewData('messages')->pluck('name')->all());
    }

    public function test_csv_export_has_bom_headers_and_escapes_formulas(): void
    {
        $this->contact(['name' => '=HYPERLINK("http://evil")', 'source_url' => '/contact']);

        $response = $this->actingAs($this->admin())->get('/admin/leads/contacts/export');
        $response->assertOk();

        $csv = $response->streamedContent();
        $this->assertStringStartsWith("\xEF\xBB\xBF", $csv);
        $this->assertStringContainsString('Date;Nom;Email', $csv);
        $this->assertStringContainsString("'=HYPERLINK", $csv);
        $this->assertStringNotContainsString(';=HYPERLINK', $csv);
    }

    public function test_csv_export_respects_status_filter(): void
    {
        $this->contact(['name' => 'Alice Ouverte']);
        $this->contact(['name' => 'Bob Clos'])->changeStatus(LeadStatus::Done);

        $csv = $this->actingAs($this->admin())->get('/admin/leads/contacts/export?status=done')->streamedContent();

        $this->assertStringContainsString('Bob Clos', $csv);
        $this->assertStringNotContainsString('Alice Ouverte', $csv);
    }

    public function test_initiation_exports(): void
    {
        Initiation::create(['first_name' => 'Koffi', 'email' => 'k@example.com', 'phone' => '0102', 'quest' => 'Sagesse']);

        $csv = $this->actingAs($this->admin())->get('/admin/leads/initiations/export')->streamedContent();

        $this->assertStringContainsString('Koffi', $csv);
    }

    public function test_newsletter_subscription_is_idempotent_and_does_not_leak(): void
    {
        $this->post('/newsletter', ['newsletter_email' => 'Fan@Example.com'])->assertSessionHas('newsletter_success');
        $this->post('/newsletter', ['newsletter_email' => 'fan@example.com'])->assertSessionHas('newsletter_success');

        $this->assertSame(1, NewsletterSubscriber::count());
        $this->assertSame('fan@example.com', NewsletterSubscriber::first()->email);
    }

    public function test_newsletter_rejects_invalid_email_and_honeypot(): void
    {
        $this->post('/newsletter', ['newsletter_email' => 'pas-un-email'])->assertSessionHasErrors('newsletter_email');
        $this->post('/newsletter', ['newsletter_email' => 'bot@example.com', 'website_url' => 'spam']);

        $this->assertSame(0, NewsletterSubscriber::count());
    }

    public function test_unsubscribe_link_works_and_resubscribe_reactivates(): void
    {
        $this->post('/newsletter', ['newsletter_email' => 'fan@example.com']);
        $subscriber = NewsletterSubscriber::first();

        $this->get(route('newsletter.unsubscribe', $subscriber->token))->assertOk()->assertSee('désinscrit');
        $this->assertFalse($subscriber->fresh()->isActive());

        $this->get(route('newsletter.unsubscribe', 'jeton-inconnu'))->assertNotFound();

        $this->post('/newsletter', ['newsletter_email' => 'fan@example.com']);
        $this->assertTrue($subscriber->fresh()->isActive());
    }

    public function test_newsletter_admin_list_and_export(): void
    {
        NewsletterSubscriber::create(['email' => 'a@example.com']);
        $admin = $this->admin();

        $this->actingAs($admin)->get('/admin/newsletter')->assertOk()->assertSee('a@example.com');
        $this->actingAs($admin)->get('/admin/newsletter/export')->streamedContent();
        $this->assertStringContainsString('a@example.com', $this->actingAs($admin)->get('/admin/newsletter/export')->streamedContent());
    }

    public function test_footer_shows_contact_details_from_settings(): void
    {
        Setting::create(['key' => 'contact_email', 'value' => 'nouveau@erabaong.com']);
        Setting::create(['key' => 'opening_hours', 'value' => 'Lun-Ven 9h-17h']);

        $this->get('/')->assertSee('nouveau@erabaong.com')->assertSee('Lun-Ven 9h-17h')->assertSee('newsletter_email', false);
    }

    public function test_slack_notification_is_sent_when_configured(): void
    {
        Http::fake();
        Setting::create(['key' => 'slack_webhook_url', 'value' => 'https://hooks.slack.com/services/T/B/X']);

        $this->post('/newsletter', ['newsletter_email' => 'slack@example.com']);

        Http::assertSent(fn ($request) => str_contains($request['text'], 'slack@example.com'));
    }

    public function test_slack_webhook_must_be_a_slack_url(): void
    {
        $this->actingAs($this->admin())
            ->post('/admin/settings', ['slack_webhook_url' => 'https://evil.example/hook'])
            ->assertSessionHasErrors('slack_webhook_url');
    }

    public function test_contact_form_stores_source_page(): void
    {
        $this->from('/contact')->post('/contact', [
            'name' => 'Ada', 'email' => 'ada@example.com', 'subject' => 'Salut', 'message' => 'Test',
        ]);

        $this->assertSame('/contact', ContactMessage::first()?->source_url);
    }
}
