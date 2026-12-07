{{-- Fichier: resources/views/admin/pages/donations/index.blade.php --}}
@extends('admin.layouts.app')

@section('title', 'Dons Reçus')

@section('content')
<div class="container-fluid">
    <div class="py-3"><h2 class="fs-18 fw-semibold m-0">Dons Reçus</h2></div>
    <div class="card">
        <div class="card-body">
            <h3 class="card-title mb-3 fs-16">Historique des dons</h3>
            <div class="table-responsive">
                <table class="table table-centered table-hover mb-0">
                    <thead>
                        <tr>
                            <th>Date</th>
                            <th>Donateur</th>
                            <th>Email</th>
                            <th>Montant</th>
                            <th>Statut</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($donations as $donation)
                        <tr>
                            <td>{{ $donation->created_at->format('d/m/Y') }}</td>
                            <td>{{ $donation->first_name }} {{ $donation->last_name }}</td>
                            <td>{{ $donation->email }}</td>
                            <td>{{ number_format($donation->amount, 2, ',', ' ') }} €</td>
                            <td>
                                @if($donation->status == 'completed')
                                    <span class="badge bg-success">Complété</span>
                                @else
                                    <span class="badge bg-warning">En attente</span>
                                @endif
                            </td>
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
                        <tr><td colspan="5" class="text-center p-4">Aucun don pour le moment.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection