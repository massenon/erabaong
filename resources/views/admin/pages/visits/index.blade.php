{{-- Fichier: resources/views/admin/pages/visits/index.blade.php --}}
@extends('admin.layouts.app')

@section('title', 'Demandes de Visite')

@section('content')
<div class="container-fluid">
    <div class="py-3"><h2 class="fs-18 fw-semibold m-0">Demandes de Visite</h2></div>
    <div class="card">
        <div class="card-body">
            <h3 class="card-title mb-3 fs-16">Liste des demandes de visite du sanctuaire</h3>
            <div class="table-responsive">
                @include('admin.partials.lead-toolbar', ['leadType' => 'visits'])
<table class="table table-centered table-hover mb-0">
                    <thead>
                        <tr>
                            <th>Date Demande</th>
                            <th>Nom</th>
                            <th>Date Souhaitée</th>
                            <th>Nb Pers.</th>
                            <th>Type Visite</th>
                            <th>Statut</th>
                                    <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($requests as $request)
                        <tr>
                            <td>{{ $request->created_at->format('d/m/Y') }}</td>
                            <td>{{ $request->name }}</td>
                            <td>{{ $request->visit_date }}</td>
                            <td>{{ $request->person_count }}</td>
                            <td>{{ $request->visit_type }}</td>
                            <td><span class="badge {{ $request->status->badge() }}">{{ $request->status->label() }}</span></td>
                                    <td class="d-flex">
                                <a href="{{ route('admin.visits.show', $request->id) }}" class="btn btn-primary btn-sm me-1">Voir</a>
                                <form action="{{ route('admin.visits.destroy', $request->id) }}" method="POST" onsubmit="return confirm('Confirmer la suppression ?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm">Suppr.</button>
                                </form>
                            </td>
                        </tr>
                        @empty
                        <tr><td colspan="7" class="text-center p-4">Aucune demande pour le moment.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection