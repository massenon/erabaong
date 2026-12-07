{{-- Filtre par statut + export CSV. Variables : $leadType (clé de LeadTypes) --}}
@php($current = request('status'))
<div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3">
    <div class="btn-group btn-group-sm" role="group" aria-label="Filtrer par statut">
        <a href="{{ request()->fullUrlWithQuery(['status' => null]) }}"
           class="btn {{ $current ? 'btn-outline-secondary' : 'btn-secondary' }}">Tous</a>
        @foreach(\App\Enums\LeadStatus::cases() as $status)
            <a href="{{ request()->fullUrlWithQuery(['status' => $status->value]) }}"
               class="btn {{ $current === $status->value ? 'btn-secondary' : 'btn-outline-secondary' }}">{{ $status->label() }}</a>
        @endforeach
    </div>
    <a href="{{ route('admin.leads.export', ['type' => $leadType, 'status' => $current]) }}" class="btn btn-success btn-sm">
        <i class="mdi mdi-download"></i> Exporter en CSV
    </a>
</div>
