@extends('admin.layouts.app')

@section('title', "Journal d'activité")

@php
    $events = ['created' => ['Création', 'bg-success'], 'updated' => ['Modification', 'bg-info'], 'deleted' => ['Suppression', 'bg-danger']];
@endphp

@section('content')
<div class="container-fluid">
    <div class="py-3">
        <h4 class="fs-18 fw-semibold m-0">Journal d'activité</h4>
        <small class="text-muted">Historique des modifications faites dans l'administration. Conservé 12 mois. Les connexions sont dans <a href="{{ route('admin.login-logs.index') }}">Journal des connexions</a>.</small>
    </div>

    <div class="card">
        <div class="card-body">
            <form method="GET" class="row g-2 mb-3">
                <div class="col-md-3">
                    <select name="user" class="form-select form-select-sm" aria-label="Utilisateur">
                        <option value="">Tous les utilisateurs</option>
                        @foreach($users as $user)
                            <option value="{{ $user->id }}" @selected((int) request('user') === $user->id)>{{ $user->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3">
                    <select name="event" class="form-select form-select-sm" aria-label="Type d'action">
                        <option value="">Toutes les actions</option>
                        @foreach($events as $key => [$label])
                            <option value="{{ $key }}" @selected(request('event') === $key)>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3">
                    <select name="log" class="form-select form-select-sm" aria-label="Type d'objet">
                        <option value="">Tous les objets</option>
                        @foreach($logNames as $name)
                            <option value="{{ $name }}" @selected(request('log') === $name)>{{ str_replace('_', ' ', $name) }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2"><button class="btn btn-primary btn-sm w-100">Filtrer</button></div>
            </form>

            <div class="table-responsive">
                <table class="table table-centered table-hover mb-0">
                    <thead class="text-muted table-light">
                        <tr><th>Date</th><th>Utilisateur</th><th>Action</th><th>Objet</th><th>Détail</th></tr>
                    </thead>
                    <tbody>
                        @forelse($activities as $activity)
                            @php
                                [$eventLabel, $eventBadge] = $events[$activity->event] ?? [$activity->event ?: $activity->description, 'bg-secondary'];
                                $changes = $activity->properties['attributes'] ?? [];
                                $old = $activity->properties['old'] ?? [];
                                $subjectClass = $activity->subject_type;
                                $subjectLabel = $subjectClass && class_exists($subjectClass) && method_exists($subjectClass, 'activityLabel') ? $subjectClass::activityLabel() : ($activity->log_name ? str_replace('_', ' ', $activity->log_name) : 'Réglages');
                            @endphp
                            <tr>
                                <td class="text-nowrap">{{ $activity->created_at->format('d/m/Y H:i') }}</td>
                                <td>{{ $activity->causer?->name ?? 'Visiteur / système' }}</td>
                                <td><span class="badge {{ $eventBadge }}">{{ $eventLabel }}</span></td>
                                <td>
                                    {{ $subjectLabel }}
                                    @if($activity->subject_id)<span class="text-muted">#{{ $activity->subject_id }}</span>@endif
                                </td>
                                <td>
                                    @if($changes || $activity->properties->has('keys'))
                                        <details>
                                            <summary class="text-primary" style="cursor: pointer;">Voir</summary>
                                            <ul class="mb-0 fs-13">
                                                @foreach($changes as $field => $new)
                                                    <li><strong>{{ $field }}</strong> :
                                                        @if(array_key_exists($field, $old))<span class="text-muted text-decoration-line-through">{{ is_scalar($old[$field]) ? \Illuminate\Support\Str::limit((string) $old[$field], 80) : json_encode($old[$field]) }}</span> →@endif
                                                        {{ is_scalar($new) || is_null($new) ? \Illuminate\Support\Str::limit((string) $new, 80) : json_encode($new) }}
                                                    </li>
                                                @endforeach
                                                @foreach($activity->properties['keys'] ?? [] as $key)
                                                    <li><strong>{{ $key }}</strong> modifié</li>
                                                @endforeach
                                            </ul>
                                        </details>
                                    @else
                                        <span class="text-muted">{{ $activity->description }}</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="5" class="text-center p-4">Aucune activité enregistrée.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-3">{{ $activities->links() }}</div>
        </div>
    </div>
</div>
@endsection
