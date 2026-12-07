@extends('admin.layouts.app')
@section('title', 'Gestion des Commandes')

@section('content')
<div class="container-fluid">
    <div class="py-3"><h2 class="fs-18 fw-semibold m-0">Commandes de la Boutique</h2></div>
    <div class="card">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-centered table-hover mb-0">
                    <thead><tr><th>N° Commande</th><th>Client</th><th>Date</th><th>Total</th><th>Statut Paiement</th><th>Action</th></tr></thead>
                    <tbody>
                        @forelse ($orders as $order)
                        <tr>
                            <td><span class="font-monospace">{{ $order->order_number }}</span></td>
                            <td>{{ $order->first_name }} {{ $order->last_name }}</td>
                            <td>{{ $order->created_at->format('d/m/Y') }}</td>
                            <td>{{ number_format($order->total, 2, ',', ' ') }} €</td>
                            <td>
                                @if($order->payment_status == 'completed') <span class="badge bg-success">Complété</span>
                                @elseif($order->payment_status == 'pending') <span class="badge bg-warning">En attente</span>
                                @else <span class="badge bg-danger">Échoué</span>
                                @endif
                            </td>
                            <td><a href="{{ route('admin.orders.show', $order->id) }}" class="btn btn-primary btn-sm">Voir Détails</a></td>
                        </tr>
                        @empty
                        <tr><td colspan="6" class="text-center p-4">Aucune commande pour le moment.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="mt-3">{{ $orders->links() }}</div>
        </div>
    </div>
</div>
@endsection