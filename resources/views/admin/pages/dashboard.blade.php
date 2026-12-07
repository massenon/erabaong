@extends('admin.layouts.app')
@section('title', 'Dashboard')

@php
    $fmt = fn ($n) => number_format($n, 0, ',', ' ');
    $duration = function (int $s) {
        return $s >= 60 ? intdiv($s, 60) . ' min ' . str_pad($s % 60, 2, '0', STR_PAD_LEFT) . ' s' : $s . ' s';
    };
    $canSeeLeads = auth()->user()->hasRole('admin');
@endphp

@section('content')
<div class="container-fluid">

    <div class="py-3 d-flex align-items-lg-center flex-lg-row flex-column gap-2">
        <div class="flex-grow-1">
            <h2 class="fs-18 fw-semibold m-0">Dashboard ERABA</h2>
            <small class="text-muted">{{ $stats->label() }} · comparé aux {{ $stats->days() }} jours précédents</small>
        </div>

        {{-- Sélecteur de période --}}
        <form method="GET" action="{{ route('admin.dashboard') }}" class="d-flex flex-wrap align-items-center gap-2" id="period-form">
            <div class="btn-group btn-group-sm" role="group" aria-label="Période">
                @foreach($periods as $key => $label)
                    @if($key !== 'custom')
                        <a href="{{ route('admin.dashboard', ['period' => $key]) }}"
                           class="btn {{ $stats->period === $key ? 'btn-primary' : 'btn-outline-primary' }}">{{ $label }}</a>
                    @endif
                @endforeach
            </div>
            <input type="hidden" name="period" value="custom">
            <input type="date" name="from" value="{{ $stats->from->format('Y-m-d') }}" max="{{ now()->format('Y-m-d') }}" class="form-control form-control-sm w-auto" aria-label="Du">
            <input type="date" name="to" value="{{ $stats->to->format('Y-m-d') }}" max="{{ now()->format('Y-m-d') }}" class="form-control form-control-sm w-auto" aria-label="Au">
            <button type="submit" class="btn btn-sm {{ $stats->period === 'custom' ? 'btn-primary' : 'btn-outline-primary' }}">Personnalisé</button>
        </form>
    </div>

    {{-- KPIs principaux (7 indicateurs) --}}
    <div class="row g-3 mb-3">
        <div class="col-sm-6 col-xl-3">
            @include('admin.partials.kpi-card', ['label' => 'Visiteurs uniques', 'value' => $fmt($current['visitors']), 'delta' => $deltas['visitors'], 'icon' => 'users', 'color' => 'success', 'sub' => $fmt($current['sessions']) . ' sessions · ' . $fmt($current['returning_visitors']) . ' déjà venus'])
        </div>
        <div class="col-sm-6 col-xl-3">
            @include('admin.partials.kpi-card', ['label' => 'Pages vues', 'value' => $fmt($current['page_views']), 'delta' => $deltas['page_views'], 'icon' => 'eye', 'color' => 'primary'])
        </div>
        <div class="col-sm-6 col-xl-3">
            @include('admin.partials.kpi-card', ['label' => 'Formulaires reçus', 'value' => $fmt($current['leads']), 'delta' => $deltas['leads'], 'icon' => 'inbox', 'color' => 'info', 'sub' => 'Contact, initiation, guidance, visite, newsletter'])
        </div>
        <div class="col-sm-6 col-xl-3">
            @include('admin.partials.kpi-card', ['label' => 'Taux de conversion', 'value' => number_format($current['conversion_rate'], 1, ',', ' ') . ' %', 'delta' => $deltas['conversion_rate'], 'icon' => 'target', 'color' => 'warning', 'sub' => 'Formulaires ÷ visiteurs uniques'])
        </div>
        <div class="col-sm-6 col-xl-4">
            @include('admin.partials.kpi-card', ['label' => 'Taux de rebond', 'value' => number_format($current['bounce_rate'], 1, ',', ' ') . ' %', 'delta' => $deltas['bounce_rate'], 'icon' => 'trending-down', 'color' => 'danger', 'lowerIsBetter' => true])
        </div>
        <div class="col-sm-6 col-xl-4">
            @include('admin.partials.kpi-card', ['label' => 'Durée moyenne de session', 'value' => $duration($current['avg_duration']), 'delta' => $deltas['avg_duration'], 'icon' => 'clock', 'color' => 'primary'])
        </div>
        <div class="col-sm-12 col-xl-4">
            <div class="card h-100">
                <div class="card-body">
                    <span class="text-muted text-uppercase fs-12 fw-bold">Demandes à traiter</span>
                    <h3 class="mb-1 mt-1">{{ $fmt($inbox['pending']) }}</h3>
                    <div class="fs-13 text-muted">
                        Temps moyen de réponse :
                        <strong>{{ $inbox['avg_response_hours'] === null ? '—' : number_format($inbox['avg_response_hours'], 1, ',', ' ') . ' h' }}</strong>
                    </div>
                    @if($canSeeLeads)
                        <a href="{{ route('admin.contacts.index', ['status' => 'new']) }}" class="btn btn-sm btn-light mt-2">Voir les nouveaux messages</a>
                    @endif
                </div>
            </div>
        </div>
    </div>

    {{-- Contacts directs : WhatsApp, téléphone, e-mail, chat --}}
    <div class="card mb-3">
        <div class="card-body">
            <div class="d-flex flex-wrap align-items-center justify-content-between gap-3">
                <div>
                    <span class="text-muted text-uppercase fs-12 fw-bold">Contacts directs</span>
                    <h3 class="mb-0">{{ $fmt($current['direct_contacts']) }}
                        @if($deltas['direct_contacts'] !== null && $deltas['direct_contacts'] != 0)
                            <small class="fs-13 {{ $deltas['direct_contacts'] > 0 ? 'text-success' : 'text-danger' }}">{{ $deltas['direct_contacts'] > 0 ? '▲ +' : '▼ ' }}{{ number_format($deltas['direct_contacts'], 1, ',', ' ') }}%</small>
                        @endif
                    </h3>
                    <small class="text-muted">Clics WhatsApp, téléphone, e-mail et conversations de chat ouvertes</small>
                </div>
                <div class="d-flex flex-wrap gap-4">
                    @foreach($contactLabels as $type => $label)
                        <div class="text-center">
                            <div class="fs-20 fw-semibold">{{ $fmt($contactClicks[$type] ?? 0) }}</div>
                            <div class="text-muted fs-12">{{ $label }}</div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>

    @if($canSeeLeads)
        <p class="text-muted fs-13">Dons reçus sur la période : <strong>{{ number_format($current['donations'], 0, ',', ' ') }} €</strong></p>
    @endif

    <div class="row g-3">
        <div class="col-xl-8">
            <div class="card h-100">
                <div class="card-header"><h3 class="card-title mb-0 fs-16">Évolution du trafic</h3></div>
                <div class="card-body"><div id="traffic-chart" class="apex-charts"></div></div>
            </div>
        </div>
        <div class="col-xl-4">
            <div class="card h-100">
                <div class="card-header"><h3 class="card-title mb-0 fs-16">Sources de trafic</h3></div>
                <div class="card-body">
                    @if(count($sources))
                        <div id="sources-chart" class="apex-charts"></div>
                    @else
                        <p class="text-muted text-center my-4">Pas encore de données de provenance.</p>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <div class="row g-3 mt-0">
        <div class="col-xl-7">
            <div class="card h-100">
                <div class="card-header"><h3 class="card-title mb-0 fs-16">Formulaires reçus</h3></div>
                <div class="card-body"><div id="conversions-chart" class="apex-charts"></div></div>
            </div>
        </div>
        <div class="col-xl-5">
            <div class="card h-100">
                <div class="card-header"><h3 class="card-title mb-0 fs-16">Pages les plus visitées</h3></div>
                <div class="card-body">
                    @php($maxViews = max(1, $topPages->max('total') ?? 1))
                    @forelse($topPages as $page)
                        <div class="mb-3">
                            <div class="d-flex justify-content-between fs-13">
                                <span class="text-truncate me-2">/{{ ltrim($page->url, '/') }}</span>
                                <span class="fw-semibold">{{ $fmt($page->total) }}</span>
                            </div>
                            <div class="progress" style="height: 6px;" role="progressbar" aria-label="Vues de /{{ ltrim($page->url, '/') }}" aria-valuenow="{{ $page->total }}" aria-valuemin="0" aria-valuemax="{{ $maxViews }}">
                                <div class="progress-bar" style="width: {{ round($page->total / $maxViews * 100) }}%"></div>
                            </div>
                        </div>
                    @empty
                        <p class="text-muted text-center my-4">Pas encore de données de visite.</p>
                    @endforelse
                </div>
            </div>
        </div>
    </div>

    @if($canSeeLeads)
    <div class="row g-3 mt-0">
        <div class="col-xl-6">
            <div class="card h-100">
                <div class="card-header d-flex justify-content-between"><h3 class="card-title mb-0 fs-16">Derniers messages</h3><a href="{{ route('admin.contacts.index') }}" class="fs-13">Tout voir</a></div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-sm table-centered mb-0">
                            <tbody>
                                @forelse($recentContacts as $message)
                                    <tr>
                                        <td>{{ $message->created_at->format('d/m') }}</td>
                                        <td>{{ $message->name }}<br><small class="text-muted">{{ $message->subject }}</small></td>
                                        <td><span class="badge {{ $message->status->badge() }}">{{ $message->status->label() }}</span></td>
                                        <td class="text-end"><a href="{{ route('admin.contacts.show', $message->id) }}" class="btn btn-sm btn-light">Voir</a></td>
                                    </tr>
                                @empty
                                    <tr><td class="text-center p-3">Aucun message.</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xl-6">
            <div class="card h-100">
                <div class="card-header d-flex justify-content-between"><h3 class="card-title mb-0 fs-16">Dernières demandes d'initiation</h3><a href="{{ route('admin.initiations.index') }}" class="fs-13">Tout voir</a></div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-sm table-centered mb-0">
                            <tbody>
                                @forelse($recentInitiations as $initiation)
                                    <tr>
                                        <td>{{ $initiation->created_at->format('d/m') }}</td>
                                        <td>{{ $initiation->first_name }} {{ $initiation->last_name }}<br><small class="text-muted">{{ $initiation->quest }}</small></td>
                                        <td><span class="badge {{ $initiation->status->badge() }}">{{ $initiation->status->label() }}</span></td>
                                        <td class="text-end"><a href="{{ route('admin.initiations.show', $initiation->id) }}" class="btn btn-sm btn-light">Voir</a></td>
                                    </tr>
                                @empty
                                    <tr><td class="text-center p-3">Aucune demande récente.</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
    @endif

</div>
@endsection

@push('scripts')
    <script src="{{ asset('admin-assets/libs/apexcharts/apexcharts.min.js') }}"></script>
    <script>
    document.addEventListener('DOMContentLoaded', function () {
        var traffic = @json($traffic);
        var sources = @json($sources);
        var conversions = @json($conversions);
        var palette = ['#108dff', '#1cc88a', '#f6c23e', '#e74a3b', '#6f42c1'];

        // Courbe d'évolution du trafic
        new ApexCharts(document.querySelector('#traffic-chart'), {
            chart: { height: 320, type: 'line', toolbar: { show: false }, zoom: { enabled: false } },
            series: [
                { name: 'Pages vues', data: traffic.pageViews },
                { name: 'Sessions', data: traffic.sessions }
            ],
            xaxis: { categories: traffic.labels, tickAmount: Math.min(traffic.labels.length, 10) },
            stroke: { curve: 'smooth', width: 3 },
            colors: palette,
            dataLabels: { enabled: false },
            legend: { position: 'top' },
            noData: { text: 'Pas encore de données' }
        }).render();

        // Répartition des sources
        var sourcesEl = document.querySelector('#sources-chart');
        if (sourcesEl) {
            new ApexCharts(sourcesEl, {
                chart: { height: 320, type: 'donut' },
                series: Object.values(sources),
                labels: Object.keys(sources),
                colors: palette,
                legend: { position: 'bottom' },
                dataLabels: { enabled: true }
            }).render();
        }

        // Histogramme des formulaires
        new ApexCharts(document.querySelector('#conversions-chart'), {
            chart: { height: 320, type: 'bar', stacked: true, toolbar: { show: false } },
            series: conversions.series,
            xaxis: { categories: conversions.labels, tickAmount: Math.min(conversions.labels.length, 12) },
            colors: palette,
            plotOptions: { bar: { columnWidth: '60%' } },
            dataLabels: { enabled: false },
            legend: { position: 'top' },
            yaxis: { labels: { formatter: function (v) { return Math.round(v); } } }
        }).render();
    });
    </script>
@endpush
