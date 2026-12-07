@extends('admin.layouts.app')

@section('title', 'Campagnes newsletter')

@section('content')
<div class="container-fluid">
    <div class="py-3 d-flex align-items-sm-center flex-sm-row flex-column">
        <div class="flex-grow-1">
            <h2 class="fs-18 fw-semibold m-0">Campagnes newsletter</h2>
            <small class="text-muted">{{ $activeCount }} abonné(s) actif(s) · envoi par lots de {{ $batchSize }} e-mails par minute (planificateur requis) · lien de désinscription automatique</small>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('admin.newsletter.index') }}" class="btn btn-light btn-sm">Abonnés</a>
            <a href="{{ route('admin.campaigns.create') }}" class="btn btn-primary btn-sm">Nouvelle campagne</a>
        </div>
    </div>

    @if(session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif
    @if(session('error'))<div class="alert alert-danger">{{ session('error') }}</div>@endif

    <div class="card">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-centered table-hover mb-0">
                    <thead class="text-muted table-light">
                        <tr><th>Sujet</th><th>État</th><th>Envoi</th><th>Date</th><th style="width: 220px;">Actions</th></tr>
                    </thead>
                    <tbody>
                        @forelse($campaigns as $campaign)
                            @php
                                [$label, $badge] = \App\Models\NewsletterCampaign::STATUS_LABELS[$campaign->status];
                            @endphp
                            <tr>
                                <td>{{ $campaign->subject }}</td>
                                <td><span class="badge {{ $badge }}">{{ $label }}</span></td>
                                <td style="min-width: 180px;">
                                    @if($campaign->recipients_total)
                                        <div class="progress" style="height: 6px;" role="progressbar" aria-label="Progression de l'envoi" aria-valuenow="{{ $campaign->progressPercent() }}" aria-valuemin="0" aria-valuemax="100">
                                            <div class="progress-bar" style="width: {{ $campaign->progressPercent() }}%"></div>
                                        </div>
                                        <small class="text-muted">{{ $campaign->sent_count }} / {{ $campaign->recipients_total }} envoyés @if($campaign->failed_count)<span class="text-danger">· {{ $campaign->failed_count }} échec(s)</span>@endif</small>
                                    @else
                                        <small class="text-muted">—</small>
                                    @endif
                                </td>
                                <td>{{ ($campaign->finished_at ?? $campaign->started_at ?? $campaign->created_at)->format('d/m/Y H:i') }}</td>
                                <td class="d-flex gap-1">
                                    @if($campaign->isDraft())
                                        <a href="{{ route('admin.campaigns.edit', $campaign) }}" class="btn btn-primary btn-sm">Modifier</a>
                                    @endif
                                    @if($campaign->isSending())
                                        <form action="{{ route('admin.campaigns.cancel', $campaign) }}" method="POST" onsubmit="return confirm('Interrompre cet envoi ?');">@csrf<button class="btn btn-warning btn-sm">Interrompre</button></form>
                                    @else
                                        <form action="{{ route('admin.campaigns.destroy', $campaign) }}" method="POST" onsubmit="return confirm('Supprimer cette campagne ?');">@csrf @method('DELETE')<button class="btn btn-danger btn-sm">Suppr.</button></form>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="5" class="text-center p-4">Aucune campagne pour le moment.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="mt-3">{{ $campaigns->links() }}</div>
        </div>
    </div>
</div>
@endsection
