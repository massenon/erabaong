<?php

namespace Tests\Feature;

use App\Models\Visit;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class VisitTrackingTest extends TestCase
{
    use RefreshDatabase;

    public function test_human_visit_is_recorded(): void
    {
        $this->withHeader('User-Agent', 'Mozilla/5.0 (Windows NT 10.0) Firefox/130.0')->get('/faq')->assertOk();

        $this->assertSame(1, Visit::count());
    }

    public function test_bots_are_not_recorded(): void
    {
        $this->withHeader('User-Agent', 'Mozilla/5.0 (compatible; Googlebot/2.1)')->get('/faq')->assertOk();
        $this->withHeader('User-Agent', 'facebookexternalhit/1.1')->get('/faq')->assertOk();

        $this->assertSame(0, Visit::count());
    }
}
