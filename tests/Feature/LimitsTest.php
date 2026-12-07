<?php

namespace Tests\Feature;

use App\Mail\NewsletterMail;
use App\Models\ClickEvent;
use App\Models\ContactMessage;
use App\Models\NewsletterCampaign;
use App\Models\NewsletterSubscriber;
use App\Models\Setting;
use App\Models\StaticPage;
use App\Models\User;
use App\Models\Visit;
use App\Support\DashboardStats;
use App\Support\StaticPageImporter;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use Tests\TestCase;

class LimitsTest extends TestCase
{
    use RefreshDatabase;

    private function user(string $role = User::ROLE_ADMIN): User
    {
        if (User::count() === 0) {
            User::factory()->create(['role' => User::ROLE_SUPER_ADMIN]);
        }

        return User::factory()->create(['role' => $role]);
    }

    private function human(): self
    {
        return $this->withHeader('User-Agent', 'Mozilla/5.0 (Windows NT 10.0) Firefox/130.0');
    }

    // ============================================================ 1. Pages d'origine

    public function test_seo_override_applies_to_any_static_page_without_touching_its_layout(): void
    {
        StaticPage::create([
            'route_name' => 'contact',
            'meta_title' => 'Écrivez-nous | ERABA Bénin',
            'meta_description' => 'Une description sur mesure pour la page contact.',
            'og_image' => 'https://erabaong.com/storage/media/partage.jpg',
        ]);

        $this->get('/contact')->assertOk()
            ->assertSee('<title>Écrivez-nous | ERABA Bénin | ERABA</title>', false)
            ->assertSee('content="Une description sur mesure pour la page contact."', false)
            ->assertSee('property="og:image" content="https://erabaong.com/storage/media/partage.jpg"', false)
            ->assertSee('contact-panel-form', false);   // le formulaire d'origine est intact
    }

    public function test_custom_body_replaces_editorial_page_and_keeps_url_banner_and_seo(): void
    {
        StaticPage::create([
            'route_name' => 'a-propos.mission',
            'title' => 'Notre raison d\'être',
            'meta_title' => 'Mission ERABA',
            'body' => '<h2>Titre perso</h2><p>Texte rédigé dans l\'administration.</p><script>alert(1)</script>',
            'use_custom_body' => true,
        ]);

        $response = $this->get('/a-propos/notre-mission')->assertOk()
            ->assertSee('Texte rédigé dans l', false)
            ->assertSee('Notre raison d\'être')
            ->assertDontSee('<script>alert(1)</script>', false)
            ->assertDontSee('Le Royaume d\'Amour, de Bonheur et d\'Abondance', false)
            ->assertSee('"@type":"BreadcrumbList"', false);

        $this->assertStringContainsString('<title>Mission ERABA | ERABA</title>', $response->getContent());
    }

    public function test_disabling_custom_body_restores_the_original_layout(): void
    {
        StaticPage::create(['route_name' => 'a-propos.mission', 'body' => '<p>Version perso</p>', 'use_custom_body' => false]);

        $this->get('/a-propos/notre-mission')->assertOk()
            ->assertDontSee('Version perso')
            ->assertSee('Accompagner chaque', false);
    }

    public function test_pages_with_forms_cannot_have_their_body_replaced(): void
    {
        $admin = $this->user();

        $this->actingAs($admin)->put('/admin/static-pages/contact', [
            'meta_title' => 'Contact SEO', 'body' => '<p>Je veux supprimer le formulaire</p>', 'use_custom_body' => '1',
        ])->assertSessionHasNoErrors();

        $page = StaticPage::where('route_name', 'contact')->firstOrFail();
        $this->assertFalse($page->use_custom_body);
        $this->assertNull($page->body);
        $this->get('/contact')->assertSee('contact-panel-form', false)->assertSee('Contact SEO | ERABA', false);
    }

    public function test_import_extracts_the_current_text_of_a_static_page(): void
    {
        $html = StaticPageImporter::fromView('pages.a-propos.mission');

        $this->assertStringContainsString('<h2>', $html);
        $this->assertStringContainsString('Notre mission est de', $html);
        $this->assertStringContainsString('<strong>le guide Edomahoussi</strong>', $html, 'Les **gras** Markdown sont convertis.');
        $this->assertStringNotContainsString('**', $html);
        $this->assertStringNotContainsString('<script', $html);
        $this->assertStringNotContainsString('Soutenir la Mission', $html, 'Les boutons d\'appel à l\'action sont ignorés.');
    }

    public function test_import_endpoint_and_admin_screens(): void
    {
        $admin = $this->user();

        $this->actingAs($admin)->get('/admin/static-pages')->assertOk()->assertSee('Notre mission');
        $this->actingAs($admin)->get('/admin/static-pages/a-propos.mission/edit')->assertOk()->assertSee('Importer le texte actuel', false)->assertSee('new Quill', false);
        $this->actingAs($admin)->getJson('/admin/static-pages/a-propos.mission/import')->assertOk()->assertJsonStructure(['html']);
        $this->actingAs($admin)->get('/admin/static-pages/contact/import')->assertNotFound();
        $this->actingAs($admin)->get('/admin/static-pages/inconnue/edit')->assertNotFound();
        $this->actingAs($admin)->get('/admin/static-pages/contact/edit')->assertOk()->assertDontSee('Importer le texte actuel', false);
    }

    public function test_saving_and_resetting_a_static_page(): void
    {
        $editor = $this->user(User::ROLE_EDITOR);

        $this->actingAs($editor)->put('/admin/static-pages/faq', [
            'use_custom_body' => '1', 'body' => '<p>Questions <b onclick="x()">fréquentes</b></p>',
        ])->assertSessionHasNoErrors();

        $page = StaticPage::where('route_name', 'faq')->firstOrFail();
        $this->assertTrue($page->use_custom_body);
        $this->assertStringNotContainsString('onclick', $page->body);

        $this->actingAs($editor)->delete('/admin/static-pages/faq')->assertRedirect('/admin/static-pages');
        $this->assertSame(0, StaticPage::count());
        $this->get('/faq')->assertOk()->assertDontSee('Questions fréquentes');
    }

    public function test_custom_body_cannot_be_enabled_when_empty(): void
    {
        $this->actingAs($this->user())->put('/admin/static-pages/faq', ['use_custom_body' => '1', 'body' => ''])
            ->assertSessionHasErrors('body');
    }

    // ============================================================ 2. Campagnes newsletter

    private function subscribers(int $count): void
    {
        for ($i = 1; $i <= $count; $i++) {
            NewsletterSubscriber::create(['email' => "abonne{$i}@example.com"]);
        }
    }

    public function test_campaign_draft_is_sanitized_and_editable_until_sent(): void
    {
        $admin = $this->user();

        $this->actingAs($admin)->post('/admin/campaigns', [
            'subject' => 'Bonne année', 'content' => '<p>Voeux</p><script>alert(1)</script>',
        ])->assertRedirect();

        $campaign = NewsletterCampaign::firstOrFail();
        $this->assertSame('draft', $campaign->status);
        $this->assertStringNotContainsString('<script', $campaign->content);

        $this->actingAs($admin)->get("/admin/campaigns/{$campaign->id}/edit")->assertOk()->assertSee('Lancer l\'envoi', false);
        $this->actingAs($admin)->put("/admin/campaigns/{$campaign->id}", ['subject' => 'Nouveau sujet', 'content' => '<p>x</p>'])->assertSessionHasNoErrors();
        $this->assertSame('Nouveau sujet', $campaign->fresh()->subject);
    }

    public function test_test_email_is_sent_with_test_prefix(): void
    {
        Mail::fake();
        $campaign = NewsletterCampaign::create(['subject' => 'Info', 'content' => '<p>x</p>']);

        $this->actingAs($this->user())->post("/admin/campaigns/{$campaign->id}/test", ['email' => 'moi@example.com'])
            ->assertSessionHas('success');

        Mail::assertSent(NewsletterMail::class, fn (NewsletterMail $m) => $m->hasTo('moi@example.com') && $m->isTest && $m->envelope()->subject === '[TEST] Info');
    }

    public function test_campaign_is_sent_in_batches_and_finishes(): void
    {
        Mail::fake();
        config(['newsletter.batch_size' => 2]);
        $this->subscribers(5);
        NewsletterSubscriber::where('email', 'abonne2@example.com')->update(['unsubscribed_at' => now()]);   // désinscrit : ignoré
        $campaign = NewsletterCampaign::create(['subject' => 'Info', 'content' => '<p>x</p>']);

        $this->actingAs($this->user())->post("/admin/campaigns/{$campaign->id}/send")->assertSessionHas('success');
        $campaign->refresh();
        $this->assertSame('sending', $campaign->status);
        $this->assertSame(4, $campaign->recipients_total);

        $this->artisan('newsletter:send-pending')->assertSuccessful();
        $this->assertSame(2, $campaign->fresh()->sent_count);
        $this->assertSame('sending', $campaign->fresh()->status);

        $this->artisan('newsletter:send-pending');
        $this->artisan('newsletter:send-pending');

        $campaign->refresh();
        $this->assertSame('sent', $campaign->status);
        $this->assertSame(4, $campaign->sent_count);
        $this->assertNotNull($campaign->finished_at);
        Mail::assertSent(NewsletterMail::class, 4);
        Mail::assertNotSent(NewsletterMail::class, fn ($m) => $m->hasTo('abonne2@example.com'));

        // Plus aucun envoi une fois terminée.
        $this->artisan('newsletter:send-pending');
        Mail::assertSent(NewsletterMail::class, 4);
    }

    public function test_each_email_has_a_personal_unsubscribe_link_and_header(): void
    {
        Mail::fake();
        $this->subscribers(1);
        $subscriber = NewsletterSubscriber::first();
        $campaign = NewsletterCampaign::create(['subject' => 'Info', 'content' => '<p>Bonjour</p>', 'status' => 'sending']);

        app(\App\Support\NewsletterSender::class)->sendBatch($campaign, 10);

        Mail::assertSent(NewsletterMail::class, function (NewsletterMail $mail) use ($subscriber) {
            $url = route('newsletter.unsubscribe', $subscriber->token);

            return $mail->unsubscribeUrl === $url
                && str_contains($mail->render(), $url)
                && ($mail->headers()->text['List-Unsubscribe'] ?? null) === "<{$url}>";
        });
    }

    public function test_campaign_guards(): void
    {
        Mail::fake();
        $admin = $this->user();
        $campaign = NewsletterCampaign::create(['subject' => 'Info', 'content' => '<p>x</p>']);

        // Aucun abonné : refus clair.
        $this->actingAs($admin)->post("/admin/campaigns/{$campaign->id}/send")->assertSessionHas('error');
        $this->assertSame('draft', $campaign->fresh()->status);

        // Une fois lancée : ni modification, ni relance.
        $this->subscribers(3);
        $this->actingAs($admin)->post("/admin/campaigns/{$campaign->id}/send");
        $this->actingAs($admin)->put("/admin/campaigns/{$campaign->id}", ['subject' => 'Hack', 'content' => '<p>x</p>'])->assertForbidden();
        $this->actingAs($admin)->post("/admin/campaigns/{$campaign->id}/send")->assertForbidden();
        $this->actingAs($admin)->delete("/admin/campaigns/{$campaign->id}")->assertForbidden();

        // Interruption.
        $this->actingAs($admin)->post("/admin/campaigns/{$campaign->id}/cancel");
        $this->assertSame('cancelled', $campaign->fresh()->status);
        $this->artisan('newsletter:send-pending');
        Mail::assertNothingSent();
    }

    public function test_campaigns_are_admin_only_and_scheduled(): void
    {
        $this->actingAs($this->user(User::ROLE_EDITOR))->get('/admin/campaigns')->assertForbidden();
        $this->actingAs($this->user())->get('/admin/campaigns')->assertOk()->assertSee('Campagnes newsletter');
        $this->artisan('schedule:list')->expectsOutputToContain('newsletter:send-pending')->assertSuccessful();
    }

    // ============================================================ 3. Contacts directs, chat, consentement

    public function test_click_events_are_recorded_for_visitors_only(): void
    {
        $visitor = (string) Str::uuid();

        $this->human()->withCookie('eraba_vid', $visitor)
            ->post('/track/click', ['type' => 'whatsapp', 'page' => '/contact?x=1'])->assertNoContent();

        $event = ClickEvent::firstOrFail();
        $this->assertSame('whatsapp', $event->type);
        $this->assertSame('/contact', $event->page);
        $this->assertSame($visitor, $event->visitor_id);

        // Robots et équipe connectée : ignorés.
        $this->withHeader('User-Agent', 'Googlebot/2.1')->post('/track/click', ['type' => 'phone'])->assertNoContent();
        $this->actingAs($this->user())->post('/track/click', ['type' => 'email'])->assertNoContent();
        $this->assertSame(1, ClickEvent::count());
    }

    public function test_click_endpoint_validates_type_and_is_rate_limited(): void
    {
        $this->human()->postJson('/track/click', ['type' => 'virus'])->assertStatus(422);
        $this->human()->postJson('/track/click', [])->assertStatus(422);

        for ($i = 0; $i < 60; $i++) {
            $this->human()->post('/track/click', ['type' => 'phone']);
        }
        $this->human()->post('/track/click', ['type' => 'phone'])->assertStatus(429);
    }

    public function test_dashboard_counts_direct_contacts_by_type(): void
    {
        foreach (['whatsapp', 'whatsapp', 'phone', 'chat'] as $type) {
            ClickEvent::create(['type' => $type]);
        }

        $stats = DashboardStats::fromRequest(new Request(['period' => 'today']));
        $this->assertSame(['whatsapp' => 2, 'phone' => 1, 'email' => 0, 'chat' => 1], $stats->contactClicks());
        $this->assertSame(4, $stats->metrics()['direct_contacts']);

        $this->actingAs($this->user())->get('/admin/dashboard?period=today')
            ->assertOk()->assertSee('Contacts directs')->assertSee('Chat en direct')->assertSee('WhatsApp');
    }

    public function test_no_banner_and_no_third_party_script_without_configured_tools(): void
    {
        $this->get('/')->assertOk()
            ->assertDontSee('consent-banner', false)
            ->assertDontSee('googletagmanager', false)
            ->assertSee('assets/js/tracking.js', false)
            ->assertSee('name="csrf-token"', false);
    }

    public function test_trackers_are_held_back_until_consent(): void
    {
        Setting::create(['key' => 'ga_measurement_id', 'value' => 'G-ABCD1234']);
        Setting::create(['key' => 'meta_pixel_id', 'value' => '123456789']);
        Setting::create(['key' => 'tawk_property_id', 'value' => 'a1b2c3d4e5f6a1b2c3d4e5f6']);
        Setting::create(['key' => 'tawk_widget_id', 'value' => '1abcdefgh']);

        $html = $this->get('/')->assertOk()->assertSee('id="consent-banner"', false)->getContent();

        // Aucun script tiers exécutable : tous en « text/plain » (inertes) tant que le visiteur n'a pas accepté.
        $this->assertDoesNotMatchRegularExpression('/<script(?![^>]*type="(?:text\/plain|application\/ld\+json)")[^>]*(googletagmanager|facebook|tawk)/', $html);
        $this->assertStringContainsString('type="text/plain" data-consent data-src="https://www.googletagmanager.com/gtag/js?id=G-ABCD1234"', $html);
        $this->assertStringContainsString('embed.tawk.to/a1b2c3d4e5f6a1b2c3d4e5f6/1abcdefgh', $html);
        $this->assertStringContainsString("erabaTrack('chat')", $html);
        $this->assertStringContainsString('data-consent-reopen', $html);
    }

    public function test_tawk_and_analytics_ids_are_validated(): void
    {
        $admin = $this->user();

        $this->actingAs($admin)->post('/admin/settings', ['tawk_property_id' => '"><script>', 'tawk_widget_id' => 'a b'])
            ->assertSessionHasErrors(['tawk_property_id', 'tawk_widget_id']);

        $this->actingAs($admin)->post('/admin/settings', ['tawk_property_id' => 'a1b2c3d4e5f6a1b2c3d4e5f6', 'tawk_widget_id' => 'default'])
            ->assertSessionHasNoErrors();
    }

    public function test_tracking_script_is_shipped_and_detects_contact_links(): void
    {
        $js = file_get_contents(public_path('assets/js/tracking.js'));

        foreach (['wa\\.me', 'tel:', 'mailto:', 'sendBeacon', 'eraba_consent'] as $needle) {
            $this->assertStringContainsString($needle, $js);
        }
    }

    // ============================================================ 4. Visiteurs uniques fiables

    public function test_visit_sets_a_first_party_visitor_cookie_and_stores_it(): void
    {
        $response = $this->human()->get('/faq')->assertOk();

        $response->assertCookie('eraba_vid');
        $visit = Visit::firstOrFail();
        $this->assertTrue(Str::isUuid($visit->visitor_id));
    }

    public function test_existing_cookie_is_reused_and_invalid_one_is_replaced(): void
    {
        $id = (string) Str::uuid();

        $this->human()->withCookie('eraba_vid', $id)->get('/faq');
        $this->human()->withCookie('eraba_vid', $id)->get('/');
        $this->human()->withCookie('eraba_vid', 'pas-un-uuid')->get('/');

        $ids = Visit::orderBy('id')->pluck('visitor_id')->all();
        $this->assertSame([$id, $id], array_slice($ids, 0, 2));
        $this->assertTrue(Str::isUuid($ids[2]));
        $this->assertNotSame('pas-un-uuid', $ids[2]);
    }

    public function test_unique_visitors_use_cookie_not_ip(): void
    {
        $now = now()->toDateTimeString();

        // Même IP (réseau partagé), trois navigateurs différents -> 3 visiteurs.
        foreach ([(string) Str::uuid(), (string) Str::uuid(), (string) Str::uuid()] as $i => $visitor) {
            Visit::create(['visitor_id' => $visitor, 'session_id' => "s{$i}", 'ip_address' => '10.0.0.1', 'url' => '/']);
        }
        // Un même navigateur qui change d'IP (4G puis Wi-Fi) -> 1 seul visiteur.
        $same = (string) Str::uuid();
        Visit::create(['visitor_id' => $same, 'session_id' => 's9', 'ip_address' => '10.0.0.2', 'url' => '/']);
        Visit::create(['visitor_id' => $same, 'session_id' => 's9', 'ip_address' => '10.0.0.3', 'url' => '/faq']);
        // Ancienne visite sans identifiant : repli sur l'IP.
        Visit::create(['session_id' => 's10', 'ip_address' => '10.0.0.4', 'url' => '/']);

        $metrics = DashboardStats::fromRequest(new Request(['period' => 'today']))->metrics();

        $this->assertSame(5, $metrics['visitors']);   // 3 + 1 + 1 (repli IP)
    }

    public function test_returning_visitors_are_counted(): void
    {
        $returning = (string) Str::uuid();
        $new = (string) Str::uuid();

        $old = Visit::create(['visitor_id' => $returning, 'session_id' => 'a', 'ip_address' => '1.1.1.1', 'url' => '/']);
        $old->forceFill(['created_at' => now()->subDays(60)])->saveQuietly();
        Visit::create(['visitor_id' => $returning, 'session_id' => 'b', 'ip_address' => '1.1.1.1', 'url' => '/']);
        Visit::create(['visitor_id' => $new, 'session_id' => 'c', 'ip_address' => '2.2.2.2', 'url' => '/']);

        $metrics = DashboardStats::fromRequest(new Request(['period' => '7d']))->metrics();

        $this->assertSame(2, $metrics['visitors']);
        $this->assertSame(1, $metrics['returning_visitors']);
    }

    public function test_contact_form_still_works_with_cookie_middleware(): void
    {
        $this->human()->from('/contact')->post('/contact', [
            'name' => 'Ada', 'email' => 'ada@example.com', 'subject' => 'Salut', 'message' => 'Test',
        ]);

        $this->assertSame(1, ContactMessage::count());
    }
}
