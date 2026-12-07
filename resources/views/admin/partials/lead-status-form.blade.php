{{-- Changement de statut d'une demande. Variables : $leadType, $lead --}}
<form action="{{ route('admin.leads.status', ['type' => $leadType, 'id' => $lead->id]) }}" method="POST" class="d-flex align-items-center gap-2 mb-4">
    @csrf
    <label for="lead-status" class="mb-0 fw-semibold">Statut :</label>
    <span class="badge {{ $lead->status->badge() }}">{{ $lead->status->label() }}</span>
    <select name="status" id="lead-status" class="form-select form-select-sm w-auto">
        @foreach(\App\Enums\LeadStatus::options() as $value => $label)
            <option value="{{ $value }}" @selected($lead->status->value === $value)>{{ $label }}</option>
        @endforeach
    </select>
    <button type="submit" class="btn btn-primary btn-sm">Mettre à jour</button>
    @if($lead->handled_at)
        <small class="text-muted">Traitée le {{ $lead->handled_at->format('d/m/Y H:i') }}</small>
    @endif
</form>
