@extends('admin.layouts.app')
@section('title', 'Détail de la Commande')

@section('content')
<div class="container-fluid">
    <div class="py-3 d-flex justify-content-between align-items-center">
        <h2 class="fs-18 fw-semibold m-0">Commande <span class="font-monospace">{{ $order->order_number }}</span></h2>
        <a href="{{ route('admin.orders.index') }}" class="btn btn-secondary"><i class="mdi mdi-arrow-left"></i> Retour aux commandes</a>
    </div>

    @if(session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif

    <div class="row">
        <div class="col-lg-8">
            <div class="card">
                <div class="card-body">
                    <h3 class="card-title mb-3 fs-16">Produits Commandés</h3>
                    <div class="table-responsive">
                        <table class="table table-centered mb-0">
                            <thead><tr><th>Produit</th><th>Prix Unitaire</th><th>Quantité</th><th>Total</th></tr></thead>
                            <tbody>
                                @foreach($order->items as $item)
                                <tr>
                                    <td>
                                        @if($item->product->image)
                                        <img src="{{ asset('storage/' . $item->product->image) }}" alt="" height="32" class="me-2 rounded">
                                        @endif
                                        {{ $item->product->name }}
                                    </td>
                                    <td>{{ number_format($item->price, 2, ',', ' ') }} €</td>
                                    <td>{{ $item->quantity }}</td>
                                    <td>{{ number_format($item->price * $item->quantity, 2, ',', ' ') }} €</td>
                                </tr>
                                @endforeach
                                <tr class="fw-bold">
                                    <td colspan="3" class="text-end">Total Commande</td>
                                    <td>{{ number_format($order->total, 2, ',', ' ') }} €</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-lg-4">
            <div class="card">
                <div class="card-body">
                    <h3 class="card-title mb-3 fs-16">Informations Client</h3>
                    <p class="mb-1"><strong>Nom :</strong> {{ $order->first_name }} {{ $order->last_name }}</p>
                    <p class="mb-1"><strong>Email :</strong> <a href="mailto:{{$order->email}}">{{ $order->email }}</a></p>
                    <p class="mb-1"><strong>Téléphone :</strong> <a href="tel:{{$order->phone}}">{{ $order->phone }}</a></p>
                    <hr>
                    <p class="mb-1"><strong>Adresse :</strong></p>
                    <address class="mb-0">
                        {{ $order->address }}<br>
                        {{ $order->city }}<br>
                        {{ $order->country }}
                    </address>
                </div>
            </div>
             <div class="card">
                <div class="card-body">
                    <h3 class="card-title mb-3 fs-16">Statut du Paiement</h3>
                    <form action="{{ route('admin.orders.updateStatus', $order->id) }}" method="POST">
                        @csrf
                        <div class="input-group">
                             <select name="payment_status" class="form-select">
                                <option value="pending" @if($order->payment_status == 'pending') selected @endif>En attente</option>
                                <option value="completed" @if($order->payment_status == 'completed') selected @endif>Complété</option>
                                <option value="shipped" @if($order->payment_status == 'shipped') selected @endif>Expédié</option>
                                <option value="failed" @if($order->payment_status == 'failed') selected @endif>Échoué</option>
                                <option value="cancelled" @if($order->payment_status == 'cancelled') selected @endif>Annulé</option>
                            </select>
                            <button class="btn btn-primary" type="submit">Mettre à jour</button>
                        </div>
                    </form>
                    <hr>
                    <p class="mb-1"><strong>Moyen de paiement choisi :</strong></p>
                    <p class="text-muted">{{ $order->payment_method }}</p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection