<?php

namespace Tests\Feature;

use App\Enums\LeadStatus;
use App\Models\ContactMessage;
use App\Models\Initiation;
use App\Models\User;
use App\Models\Visit;
use App\Support\DashboardStats;
use App\Support\TrafficSource;
use Carbon\CarbonImmutable;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Request;
use Tests\TestCase;

class DashboardTest extends TestCase
{
    use RefreshDatabase;

    private function admin(string $role = User::ROLE_ADMIN): User
    {
        if (User::count() === 0) {
            User::factory()->create(['role' => User::ROLE_SUPER_ADMIN]);
        }

        return User::factory()->create(['role' => $role]);
    }

    private function visit(string $session, string $when, array $extra = []): Visit
    {
        $visit = Visit::create($extra + [
            'session_id' => $session,
            'ip_address' => '10.0.0.' . (crc32($session) % 200),
            'user_agent' => 'Mozilla',
            'url' => '/',
        ]);
        $visit->forceFill(['created_at' => $when, 'updated_at' => $when])->saveQuietly();

        return $visit;
    }

    public function test_default_period_is_last_30_days_and_previous_has_same_length(): void
    {
        $stats = DashboardStats::fromRequest(new Request());

        $this->assertSame('30d', $stats->period);
        $this->assertSame(30, $stats->days());
        $this->assertSame(30, $stats->previous()->days());
        $this->assertTrue($stats->previous()->to->lessThan($stats->from));
    }

    public function test_custom_period_is_clamped_and_invalid_input_falls_back(): void
    {
        $future = DashboardStats::fromRequest(new Request(['period' => 'custom', 'from' => '2020-01-01', 'to' => '2999-01-01']));
        $this->assertLessThanOrEqual(367, $future->days());
        $this->assertLessThanOrEqual(now()->endOfDay()->timestamp, $future->to->timestamp);

        $this->assertSame('30d', DashboardStats::fromRequest(new Request(['period' => 'custom', 'from' => 'oups']))->period);
        $this->assertSame('30d', DashboardStats::fromRequest(new Request(['period' => 'nimportequoi']))->period);
    }

    public function test_delta_handles_zero_baseline(): void
    {
        $this->assertSame(12.5, DashboardStats::delta(9, 8));
        $this->assertSame(-50.0, DashboardStats::delta(1, 2));
        $this->assertNull(DashboardStats::delta(5, 0));
        $this->assertSame(0.0, DashboardStats::delta(0, 0));
    }

    public function test_metrics_sessions_bounce_duration_and_conversion(): void
    {
        $now = now();
        // Session A : 3 pages en 4 minutes. Session B : un rebond.
        $this->visit('A', $now->copy()->subMinutes(10)->toDateTimeString());
        $this->visit('A', $now->copy()->subMinutes(8)->toDateTimeString(), ['url' => 'faq']);
        $this->visit('A', $now->copy()->subMinutes(6)->toDateTimeString(), ['url' => 'faq']);
        $this->visit('B', $now->copy()->subMinutes(5)->toDateTimeString());
        ContactMessage::create(['name' => 'X', 'email' => 'x@example.com', 'subject' => 's', 'message' => 'm']);

        $metrics = DashboardStats::fromRequest(new Request(['period' => 'today']))->metrics();

        $this->assertSame(4, $metrics['page_views']);
        $this->assertSame(2, $metrics['sessions']);
        $this->assertSame(50.0, $metrics['bounce_rate']);
        $this->assertSame(240, $metrics['avg_duration']);
        $this->assertSame(2, $metrics['visitors']);
        $this->assertSame(1, $metrics['leads']);
        $this->assertSame(50.0, $metrics['conversion_rate']);
    }

    public function test_sources_use_first_page_of_each_session(): void
    {
        $now = now()->toDateTimeString();
        $this->visit('A', $now, ['source' => 'organic']);
        $this->visit('A', $now, ['source' => 'internal', 'url' => 'faq']);
        $this->visit('B', $now, ['source' => 'social']);
        $this->visit('C', $now, ['source' => 'direct']);

        $sources = DashboardStats::fromRequest(new Request(['period' => 'today']))->sources();

        $this->assertSame(['Recherche organique' => 1, 'Réseaux sociaux' => 1, 'Accès direct' => 1], $sources);
    }

    public function test_inbox_counts_pending_and_response_time(): void
    {
        $handled = ContactMessage::create(['name' => 'A', 'email' => 'a@example.com', 'subject' => 's', 'message' => 'm']);
        $handled->forceFill(['created_at' => now()->subHours(3)])->saveQuietly();
        $handled->changeStatus(LeadStatus::Done);
        $handled->forceFill(['handled_at' => now()->subHour()])->saveQuietly();

        Initiation::create(['first_name' => 'B', 'email' => 'b@example.com', 'phone' => '1', 'quest' => 'q']);

        $inbox = DashboardStats::fromRequest(new Request(['period' => '7d']))->inbox();

        $this->assertSame(1, $inbox['pending']);
        $this->assertSame(2.0, $inbox['avg_response_hours']);
    }

    public function test_series_cover_every_day_of_the_period(): void
    {
        $series = DashboardStats::fromRequest(new Request(['period' => '7d']))->trafficSeries();

        $this->assertCount(7, $series['labels']);
        $this->assertCount(7, $series['pageViews']);

        $conversions = DashboardStats::fromRequest(new Request(['period' => '7d']))->conversionSeries();
        $this->assertCount(5, $conversions['series']);
        $this->assertCount(7, $conversions['series'][0]['data']);
    }

    public function test_long_periods_are_grouped_by_month(): void
    {
        $stats = DashboardStats::fromRequest(new Request([
            'period' => 'custom',
            'from' => CarbonImmutable::now()->subDays(200)->format('Y-m-d'),
            'to' => CarbonImmutable::now()->format('Y-m-d'),
        ]));

        $this->assertLessThanOrEqual(8, count($stats->trafficSeries()['labels']));
    }

    public function test_dashboard_renders_for_each_period_with_data(): void
    {
        $this->visit('A', now()->toDateTimeString(), ['source' => 'organic']);
        $admin = $this->admin();

        foreach (['today', '7d', '30d', 'month'] as $period) {
            $this->actingAs($admin)->get("/admin/dashboard?period={$period}")
                ->assertOk()
                ->assertSee('Visiteurs uniques')
                ->assertSee('Taux de conversion')
                ->assertSee('Sources de trafic');
        }

        $this->actingAs($admin)
            ->get('/admin/dashboard?period=custom&from=' . now()->subDays(5)->format('Y-m-d') . '&to=' . now()->format('Y-m-d'))
            ->assertOk();
    }

    public function test_dashboard_rejects_bad_period(): void
    {
        $this->actingAs($this->admin())->get('/admin/dashboard?period=evil')->assertSessionHasErrors('period');
    }

    public function test_editor_sees_traffic_but_not_lead_details(): void
    {
        ContactMessage::create(['name' => 'Secret Person', 'email' => 'secret@example.com', 'subject' => 's', 'message' => 'm']);

        $this->actingAs($this->admin(User::ROLE_EDITOR))->get('/admin/dashboard')
            ->assertOk()
            ->assertSee('Pages vues')
            ->assertDontSee('secret@example.com')
            ->assertDontSee('Derniers messages');
    }

    public function test_traffic_source_classification(): void
    {
        $classify = function (string $uri, ?string $referer = null) {
            $request = Request::create('https://erabaong.com' . $uri, 'GET', [], [], [], $referer ? ['HTTP_REFERER' => $referer] : []);

            return TrafficSource::classify($request);
        };

        $this->assertSame('direct', $classify('/'));
        $this->assertSame('internal', $classify('/faq', 'https://erabaong.com/'));
        $this->assertSame('organic', $classify('/', 'https://www.google.com/'));
        $this->assertSame('organic', $classify('/', 'https://duckduckgo.com/'));
        $this->assertSame('social', $classify('/', 'https://l.facebook.com/'));
        $this->assertSame('social', $classify('/?utm_source=instagram'));
        $this->assertSame('paid', $classify('/?utm_medium=cpc&utm_source=google'));
        $this->assertSame('paid', $classify('/?gclid=abc'));
        $this->assertSame('referral', $classify('/', 'https://blog.example.org/article'));
    }

    public function test_visit_middleware_records_source_and_utm(): void
    {
        $this->withHeaders(['User-Agent' => 'Mozilla/5.0 Firefox/130', 'Referer' => 'https://www.google.com/'])
            ->get('/faq?utm_campaign=hiver')->assertOk();

        $visit = Visit::firstOrFail();
        $this->assertSame('organic', $visit->source);
        $this->assertSame('hiver', $visit->utm_campaign);
        $this->assertSame('https://www.google.com/', $visit->referer);
    }
}
