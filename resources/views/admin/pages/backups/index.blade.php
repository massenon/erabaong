@extends('admin.layouts.app')

@section('title', 'Sauvegardes')

@section('content')
<div class="container-fluid">
    <div class="py-3">
        <h4 class="fs-18 fw-semibold m-0">Sauvegardes</h4>
        <small class="text-muted">Base de données + fichiers téléversés (images, PDF, vidéos) + configuration. Sauvegarde automatique chaque nuit à 01h30 (tâche planifiée), conservée {{ $keepDays }} jours minimum.</small>
    </div>

    @if(session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif
    @if($errors->any())<div class="alert alert-danger">{{ $errors->first() }}</div>@endif

    @if($lastRun)
        @php($at = \Carbon\Carbon::parse($lastRun['at']))
        <div class="alert {{ $lastRun['status'] === 'success' ? 'alert-success' : ($lastRun['status'] === 'running' ? 'alert-info' : 'alert-danger') }}">
            Dernière sauvegarde manuelle :
            <strong>{{ ['success' => 'réussie', 'failed' => 'échouée', 'running' => 'en cours'][$lastRun['status']] ?? $lastRun['status'] }}</strong>
            le {{ $at->format('d/m/Y à H:i') }}@if(!empty($lastRun['by'])) par {{ $lastRun['by'] }}@endif.
            @if(!empty($lastRun['message']))<br><small>{{ $lastRun['message'] }}</small>@endif
        </div>
    @endif

    <div class="card">
        <div class="card-body">
            <form action="{{ route('admin.backups.run') }}" method="POST" class="d-flex flex-wrap align-items-center gap-2">
                @csrf
                <select name="scope" class="form-select form-select-sm w-auto" aria-label="Contenu de la sauvegarde">
                    <option value="full">Complète (base + fichiers)</option>
                    <option value="database">Base de données seulement</option>
                </select>
                <button type="submit" class="btn btn-primary btn-sm">Lancer une sauvegarde maintenant</button>
            </form>
        </div>
    </div>

    <div class="card">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-centered table-hover mb-0">
                    <thead class="text-muted table-light">
                        <tr><th>Fichier</th><th>Date</th><th>Taille</th><th style="width: 190px;">Actions</th></tr>
                    </thead>
                    <tbody>
                        @forelse($backups as $backup)
                            <tr>
                                <td>{{ $backup['name'] }}</td>
                                <td>{{ $backup['date']->format('d/m/Y H:i') }}</td>
                                <td>{{ number_format($backup['size'] / 1048576, 2, ',', ' ') }} Mo</td>
                                <td class="d-flex gap-1">
                                    <a href="{{ route('admin.backups.download', $backup['name']) }}" class="btn btn-primary btn-sm">Télécharger</a>
                                    <form action="{{ route('admin.backups.destroy', $backup['name']) }}" method="POST" onsubmit="return confirm('Supprimer cette sauvegarde ?');">
                                        @csrf @method('DELETE')
                                        <button class="btn btn-danger btn-sm">Suppr.</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="4" class="text-center p-4">Aucune sauvegarde pour le moment.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <p class="text-muted fs-13 mt-3 mb-0">Les archives contiennent le fichier <code>.env</code> (mots de passe) : ne les partagez pas et conservez une copie hors du serveur.</p>
        </div>
    </div>
</div>
@endsection
