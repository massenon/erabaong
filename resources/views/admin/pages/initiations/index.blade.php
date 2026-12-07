{{-- Fichier: resources/views/admin/pages/initiations/index.blade.php --}}
@extends('admin.layouts.app')

@section('title', 'Demandes d\'Initiation')

@section('content')
<div class="container-fluid">
    <div class="py-3"><h2 class="fs-18 fw-semibold m-0">Demandes d'Initiation</h2></div>
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    <h3 class="card-title mb-3 fs-16">Liste des demandes pour devenir initié</h3>
                    <div class="table-responsive">
                        @include('admin.partials.lead-toolbar', ['leadType' => 'initiations'])
<table class="table table-centered table-hover mb-0">
                            <thead>
                                <tr>
                                    <th>Date</th>
                                    <th>Nom</th>
                                    <th>Email & Tél</th>
                                    <th>Quête Principale</th>
                                    <th>Statut</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($initiations as $initiation)
                                <tr>
                                    <td>{{ $initiation->created_at->format('d/m/Y H:i') }}</td>
                                    <td>{{ $initiation->first_name }} {{ $initiation->last_name }}</td>
                                    <td>
                                        {{ $initiation->email }}<br>
                                        <small>{{ $initiation->phone }}</small>
                                    </td>
                                    <td>{{ $initiation->quest }}</td>
                                    <td><span class="badge {{ $initiation->status->badge() }}">{{ $initiation->status->label() }}</span></td>
                                    <td class="d-flex">
                                        <a href="{{ route('admin.initiations.show', $initiation->id) }}" class="btn btn-primary btn-sm me-1">Voir</a>
                                        <form action="{{ route('admin.initiations.destroy', $initiation->id) }}" method="POST" onsubmit="return confirm('Confirmer la suppression ?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-danger btn-sm">Suppr.</button>
                                        </form>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="6" class="text-center p-4">Aucune demande pour le moment.</td>
                                </tr>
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