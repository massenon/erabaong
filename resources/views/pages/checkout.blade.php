@extends('layouts.app')
@section('title', 'Finaliser la Commande')
@section('robots', 'noindex,nofollow')

@section('content')
    <h1 class="visually-hidden">Finaliser la commande</h1>
    <section class="page-title-layout5 py-0">
      <div class="breadcrumb-area">
        <div class="container">
          <nav aria-label="Fil d\'Ariane"><ol class="breadcrumb d-flex justify-content-center mb-0">
            <li class="breadcrumb-item"><a href="{{ route('home') }}">Accueil</a></li>
            <li class="breadcrumb-item"><a href="{{ route('boutique') }}">Boutique</a></li>
            <li class="breadcrumb-item"><a href="{{ route('cart.index') }}">Panier</a></li>
            <li class="breadcrumb-item active" aria-current="page">Commande</li>
          </ol></nav>
        </div>
      </div>
    </section>

    <section class="shopping-cart pt-0 pb-100">
      <div class="container">
        @if ($errors->any())
            <div class="alert alert-danger my-4">
                <strong>Oups !</strong> Veuillez corriger les erreurs ci-dessous.
            </div>
        @endif
        <form action="{{ route('checkout.store') }}" method="POST">
            @csrf
            <div class="row">
                <div class="col-lg-7">
                    <h2 class="form-title">Détails de facturation</h2>
                    <div class="row">
                        <div class="col-sm-6"><div class="form-group"><input type="text" name="first_name" class="form-control" placeholder="Prénom" required></div></div>
                        <div class="col-sm-6"><div class="form-group"><input type="text" name="last_name" class="form-control" placeholder="Nom" required></div></div>
                        <div class="col-sm-6"><div class="form-group"><input type="email" name="email" class="form-control" placeholder="Email" required></div></div>
                        <div class="col-sm-6"><div class="form-group"><input type="text" name="phone" class="form-control" placeholder="Téléphone" required></div></div>
                        <div class="col-12"><div class="form-group"><input type="text" name="address" class="form-control" placeholder="Adresse complète" required></div></div>
                        <div class="col-sm-6"><div class="form-group"><input type="text" name="city" class="form-control" placeholder="Ville" required></div></div>
                        <div class="col-sm-6"><div class="form-group"><input type="text" name="country" class="form-control" placeholder="Pays" required></div></div>
                    </div>
                </div>
                <div class="col-lg-5">
                    <h3 class="form-title">Votre Commande</h3>
                    <div class="checkout-order-summary">
                        <table class="table">
                            <tbody>
                                @foreach(Cart::getContent() as $item)
                                <tr>
                                    <td>{{ $item->name }} × {{ $item->quantity }}</td>
                                    <td>{{ number_format($item->price * $item->quantity, 2, ',', ' ') }} €</td>
                                </tr>
                                @endforeach
                                <tr class="order-total">
                                    <td>Total de la commande</td>
                                    <td><strong>{{ number_format(Cart::getTotal(), 2, ',', ' ') }} €</strong></td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                    
                    <h4 class="form-title mt-4">Moyen de Paiement</h4>
                    <div class="payment-methods">
                        @if(isset($paymentSettings['payment_manual_enabled']) && $paymentSettings['payment_manual_enabled'] == '1')
                        <div class="form-group payment-method-item">
                            <input type="radio" id="manual" name="payment_method" value="manual" checked>
                            <label for="manual">Paiement Manuel (Virement, Mobile Money)</label>
                        </div>
                        @endif
                        @if(isset($paymentSettings['payment_kkiapay_enabled']) && $paymentSettings['payment_kkiapay_enabled'] == '1')
                        <div class="form-group payment-method-item">
                            <input type="radio" id="kkiapay" name="payment_method" value="kkiapay">
                            <label for="kkiapay">KkiaPay (Carte, Mobile Money)</label>
                        </div>
                        @endif
                        @if(isset($paymentSettings['payment_fedapay_enabled']) && $paymentSettings['payment_fedapay_enabled'] == '1')
                        <div class="form-group payment-method-item">
                            <input type="radio" id="fedapay" name="payment_method" value="fedapay">
                            <label for="fedapay">FedaPay (Carte, Mobile Money)</label>
                        </div>
                        @endif
                    </div>
                    <button type="submit" class="btn btn-primary w-100 mt-3">Passer la Commande</button>
                </div>
            </div>
        </form>
      </div>
    </section>
@endsection