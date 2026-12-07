<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ContactMessage;
use App\Models\Initiation;
use App\Support\DashboardStats;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $request->validate([
            'period' => ['nullable', 'in:' . implode(',', array_keys(DashboardStats::PERIODS))],
            'from' => ['nullable', 'date'],
            'to' => ['nullable', 'date'],
        ]);

        $stats = DashboardStats::fromRequest($request);
        $current = $stats->metrics();
        $previous = $stats->previous()->metrics();

        // Indicateur => [valeur, variation en %, "plus bas = mieux"]
        $deltas = collect($current)->map(
            fn ($value, $key) => DashboardStats::delta($value, $previous[$key])
        )->all();

        return view('admin.pages.dashboard', [
            'stats' => $stats,
            'periods' => DashboardStats::PERIODS,
            'current' => $current,
            'deltas' => $deltas,
            'inbox' => $stats->inbox(),
            'contactClicks' => $stats->contactClicks(),
            'contactLabels' => \App\Models\ClickEvent::TYPES,
            'traffic' => $stats->trafficSeries(),
            'sources' => $stats->sources(),
            'conversions' => $stats->conversionSeries(),
            'topPages' => $stats->topPages(),
            'recentContacts' => ContactMessage::latest()->take(5)->get(),
            'recentInitiations' => Initiation::latest()->take(5)->get(),
        ]);
    }
}
