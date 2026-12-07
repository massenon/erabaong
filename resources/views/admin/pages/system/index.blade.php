@extends('admin.layouts.app')

@section('title', 'Système')

@php
    $levels = ['ok' => ['✔', 'text-success'], 'warning' => ['⚠', 'text-warning'], 'danger' => ['✖', 'text-danger']];
@endphp

@section('content')
<div class="container-fluid">
    <div class="py-3">
        <h2 class="fs-18 fw-semibold m-0">Système et mises à jour</h2>
        <small class="text-muted">État de santé du site, versions installées et procédure de mise à jour.</small>
    </div>

    <div class="row g-3">
        <div class="col-xl-6">
            <div class="card h-100">
                <div class="card-header"><h3 class="card-title mb-0 fs-16">Contrôles</h3></div>
                <div class="card-body">
                    <ul class="list-unstyled mb-0">
                        @foreach($checks as $check)
                            <li class="mb-2">
                                <span class="{{ $levels[$check['level']][1] }} fw-bold" aria-hidden="true">{{ $levels[$check['level']][0] }}</span>
                                <span class="visually-hidden">{{ ['ok' => 'OK', 'warning' => 'Attention', 'danger' => 'Problème'][$check['level']] }} :</span>
                                {{ $check['label'] }}
                                @if($check['hint'])<div class="text-muted fs-13 ms-4">{{ $check['hint'] }}</div>@endif
                            </li>
                        @endforeach
                    </ul>
                </div>
            </div>
        </div>
        <div class="col-xl-6">
            <div class="card h-100">
                <div class="card-header"><h3 class="card-title mb-0 fs-16">Environnement</h3></div>
                <div class="card-body">
                    <table class="table table-sm mb-0">
                        <tbody>
                            @foreach($environment as $label => $value)
                                <tr><th scope="row" class="fw-normal text-muted">{{ $label }}</th><td>{{ $value }}</td></tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <div class="card mt-3">
        <div class="card-header"><h3 class="card-title mb-0 fs-16">Mettre à jour le site</h3></div>
        <div class="card-body">
            <p class="mb-2">Les mises à jour du système, du thème et des extensions se font volontairement <strong>hors de l'interface web</strong> (sécurité) : une mise à jour mal passée peut rendre le site inaccessible.</p>
            <ol class="mb-2">
                <li>Lancez une <a href="{{ route('admin.backups.index') }}">sauvegarde complète</a> et téléchargez-la.</li>
                <li>Sur le serveur : <code>composer outdated</code> liste les extensions à mettre à jour, <code>composer update</code> les applique.</li>
                <li>Puis <code>php artisan migrate --force</code> et <code>php artisan optimize:clear</code>.</li>
                <li>Contrôlez le site, puis revenez ici : tous les contrôles doivent être au vert.</li>
            </ol>
            <p class="text-muted fs-13 mb-0">Pour les correctifs de sécurité : <code>composer audit</code> signale les extensions vulnérables.</p>
        </div>
    </div>

    <div class="card mt-3">
        <div class="card-header"><h3 class="card-title mb-0 fs-16">Extensions installées ({{ count($packages) }})</h3></div>
        <div class="card-body">
            <div class="table-responsive" style="max-height: 420px;" tabindex="0" role="region" aria-label="Liste défilante">
                <table class="table table-sm table-hover mb-0">
                    <thead class="table-light"><tr><th>Extension</th><th>Rôle</th><th>Version</th></tr></thead>
                    <tbody>
                        @foreach($packages as $package)
                            <tr>
                                <td class="{{ $package['label'] ? 'fw-semibold' : '' }}">{{ $package['name'] }}</td>
                                <td>{{ $package['label'] }}</td>
                                <td><code>{{ $package['version'] }}</code></td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
