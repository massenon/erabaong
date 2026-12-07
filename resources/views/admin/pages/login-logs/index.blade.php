@extends('admin.layouts.app')
@section('title', 'Logs de Connexion')
@section('content')
<div class="container-fluid">
<div class="py-3 d-flex justify-content-between align-items-center">
<h4 class="fs-18 fw-semibold m-0">Historique des Connexions</h4>
</div>
<div class="card">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-centered table-hover mb-0">
                <thead>
                    <tr>
                        <th>Date & Heure</th>
                        <th>Utilisateur</th>
                        <th>Email Tenté</th>
                        <th>Adresse IP</th>
                        <th>Statut</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($logs as $log)
                    <tr>
                        <td>{{ $log->login_at->format('d/m/Y H:i:s') }}</td>
                        <td>
                            {{-- On vérifie si un utilisateur est associé au log --}}
                            @if($log->user)
                                <a href="{{ route('admin.users.edit', $log->user->id) }}">{{ $log->user->name }}</a>
                            @else
                                <span class="text-muted">Utilisateur inconnu</span>
                            @endif
                        </td>
                        <td>{{ $log->email }}</td>
                        <td>{{ $log->ip_address }}</td>
                        <td>
                            @if($log->successful)
                                <span class="badge bg-success-subtle text-success">Réussie</span>
                            @else
                                <span class="badge bg-danger-subtle text-danger">Échouée</span>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="5" class="text-center p-4">Aucun log de connexion enregistré.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- Affichage des liens de pagination en bas du tableau --}}
        <div class="mt-3">
            {{ $logs->links() }}
        </div>
    </div>
</div>
</div>
@endsection