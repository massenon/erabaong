@extends('admin.layouts.app')
@section('title', 'Dashboard')

@section('content')
<div class="container-fluid">

    <div class="py-3 d-flex align-items-sm-center flex-sm-row flex-column">
        <div class="flex-grow-1">
            <h2 class="fs-18 fw-semibold m-0">Dashboard ERABA</h2>
        </div>
    </div>
    
    <!-- Ligne des KPIs (Key Performance Indicators) -->
    <div class="row">
        <div class="col-md-6 col-xl-3">
            <div class="card">
                <div class="card-body">
                    <div class="d-flex">
                        <div class="flex-grow-1">
                            <span class="text-muted text-uppercase fs-12 fw-bold">Messages (Aujourd'hui)</span>
                            <h3 class="mb-0">{{ $kpis['contactMessagesToday'] }}</h3>
                        </div>
                        <div class="align-self-center flex-shrink-0"><i data-feather="inbox" class="icon-lg icon-dual-primary"></i></div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-6 col-xl-3">
            <div class="card">
                <div class="card-body">
                    <div class="d-flex">
                        <div class="flex-grow-1">
                            <span class="text-muted text-uppercase fs-12 fw-bold">Total Initiations</span>
                            <h3 class="mb-0">{{ $kpis['totalInitiations'] }}</h3>
                        </div>
                        <div class="align-self-center flex-shrink-0"><i data-feather="user-plus" class="icon-lg icon-dual-success"></i></div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-6 col-xl-3">
            <div class="card">
                <div class="card-body">
                    <div class="d-flex">
                        <div class="flex-grow-1">
                            <span class="text-muted text-uppercase fs-12 fw-bold">Dons (ce mois-ci)</span>
                            <h3 class="mb-0">{{ number_format($kpis['donationsTotalMonth'], 0, ',', ' ') }} €</h3>
                        </div>
                        <div class="align-self-center flex-shrink-0"><i data-feather="gift" class="icon-lg icon-dual-info"></i></div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-6 col-xl-3">
            <div class="card">
                <div class="card-body">
                    <div class="d-flex">
                        <div class="flex-grow-1">
                            <span class="text-muted text-uppercase fs-12 fw-bold">Visites à traiter</span>
                            <h3 class="mb-0">{{ $kpis['visitsPending'] }}</h3>
                        </div>
                        <div class="align-self-center flex-shrink-0"><i data-feather="map-pin" class="icon-lg icon-dual-warning"></i></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- end row -->

    <div class="row">
        <!-- Section des petits graphiques (Analytics simulés) -->
        <div class="col-md-12 col-xl-4">
            <div class="row g-3">
                <div class="col-md-6 col-xl-6">
                    <div class="card mb-0">
                        <div class="card-body">
                            <div class="fs-16 mb-1">Trafic (simulé)</div>
                            <div class="fs-22 mb-0 me-2 fw-semibold text-dark">{{ $analytics['websiteTraffic']['value'] }}</div>
                            <div id="website-traffic" class="apex-charts"></div>
                        </div>
                    </div>
                </div>
                <div class="col-md-6 col-xl-6">
                    <div class="card mb-0">
                        <div class="card-body">
                            <div class="fs-16 mb-1">Conversion (simulé)</div>
                            <div class="fs-22 mb-0 me-2 fw-semibold text-dark">{{ $analytics['conversionRate']['value'] }}</div>
                            <div id="conversion-visitors" class="apex-charts"></div>
                        </div>
                    </div>
                </div>
                <div class="col-md-6 col-xl-6">
                    <div class="card">
                        <div class="card-body">
                            <div class="fs-16 mb-1">Durée Session (simulé)</div>
                            <div class="fs-22 mb-0 me-2 fw-semibold text-dark">{{ $analytics['sessionDuration']['value'] }}</div>
                            <div id="session-duration" class="apex-charts"></div>
                        </div>
                    </div>
                </div>
                <div class="col-md-6 col-xl-6">
                    <div class="card">
                        <div class="card-body">
                            <div class="fs-16 mb-1">Utilisateurs Actifs (simulé)</div>
                            <div class="fs-22 mb-0 me-2 fw-semibold text-dark">{{ $analytics['activeUsers']['value'] }}</div>
                            <div id="active-users" class="apex-charts"></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Grand graphique (Rapport des dons) -->
        <div class="col-md-12 col-xl-8">
            <div class="card">
                <div class="card-header"><h3 class="card-title mb-0 fs-16">Rapport des Dons (30 derniers jours)</h3></div>
                <div class="card-body">
                    <div id="earning-reports-chart" class="apex-charts"></div>
                </div>
            </div>
        </div>
    </div>
    <!-- end row -->

    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header"><h3 class="card-title mb-0 fs-16">Dernières Demandes d'Initiation</h3></div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-centered table-hover mb-0">
                            <thead>
                                <tr>
                                    <th>Date</th><th>Nom</th><th>Email</th><th>Quête</th><th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($recentInitiations as $initiation)
                                <tr>
                                    <td>{{ $initiation->created_at->format('d/m/Y') }}</td>
                                    <td>{{ $initiation->first_name }} {{ $initiation->last_name }}</td>
                                    <td>{{ $initiation->email }}</td>
                                    <td>{{ $initiation->quest }}</td>
                                    <td><a href="{{ route('admin.initiations.show', $initiation->id) }}" class="btn btn-sm btn-light">Voir</a></td>
                                </tr>
                                @empty
                                <tr><td colspan="5" class="text-center p-4">Aucune demande récente.</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
    <!-- Apexcharts JS -->
    <script src="{{ asset('admin-assets/libs/apexcharts/apexcharts.min.js') }}"></script>
    
    <script>
    // Ce script va initialiser tous les graphiques avec les données envoyées par le contrôleur
    document.addEventListener("DOMContentLoaded", function() {
        
        // --- Graphique principal : Rapport des dons ---
        var earningReportsOptions = {
            chart: { height: 350, type: 'area', toolbar: { show: false } },
            dataLabels: { enabled: false },
            stroke: { curve: 'smooth', width: 2 },
            series: [{ name: 'Dons (€)', data: {!! json_encode($earningChartData['data']) !!} }],
            xaxis: { categories: {!! json_encode($earningChartData['labels']) !!} },
            colors: ['#287F71'],
            tooltip: { y: { formatter: function(val) { return val + " €" } } }
        };
        new ApexCharts(document.querySelector("#earning-reports-chart"), earningReportsOptions).render();

        // --- Petits graphiques simulés ---
        // Les options sont inspirées du fichier analytics-dashboard.init.js de Hando
        var commonOptions = {
            chart: { type: 'area', height: 100, sparkline: { enabled: true } },
            stroke: { width: 2, curve: 'straight' },
            fill: { opacity: 0.2 },
            yaxis: { min: 0 },
        };
        
        var trafficOptions = { ...commonOptions, series: [{ data: {!! json_encode($analytics['websiteTraffic']['series']) !!} }], colors: ['#c26316'] };
        new ApexCharts(document.querySelector("#website-traffic"), trafficOptions).render();
        
        var conversionOptions = { ...commonOptions, series: [{ data: {!! json_encode($analytics['conversionRate']['series']) !!} }], colors: ['#E7366B'] };
        new ApexCharts(document.querySelector("#conversion-visitors"), conversionOptions).render();
        
        var durationOptions = { ...commonOptions, series: [{ data: {!! json_encode($analytics['sessionDuration']['series']) !!} }], colors: ['#287F71'] };
        new ApexCharts(document.querySelector("#session-duration"), durationOptions).render();

        var usersOptions = { ...commonOptions, series: [{ data: {!! json_encode($analytics['activeUsers']['series']) !!} }], colors: ['#108dff'] };
        new ApexCharts(document.querySelector("#active-users"), usersOptions).render();
    });
    </script>
@endpush