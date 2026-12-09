@extends('layouts.app')
@section('title', 'Votre Panier')
@section('robots', 'noindex,follow')

@section('content')
    <h1 class="visually-hidden">Votre panier</h1>
    {{-- ========================
       page title 
    =========================== --}}
    <section class="page-title-layout5 py-0">
      <div class="breadcrumb-area">
        <div class="container">
          <nav aria-label="Fil d\'Ariane">
            <ol class="breadcrumb d-flex justify-content-center mb-0">
              <li class="breadcrumb-item"><a href="{{ route('home') }}">Accueil</a></li>
              <li class="breadcrumb-item"><a href="{{ route('boutique') }}">Boutique</a></li>
              <li class="breadcrumb-item active" aria-current="page">Panier</li>
            </ol>
          </nav>
        </div>
      </div>
    </section>

    {{-- =========================
				Shopping Cart
		=========================== --}}
    <section class="shopping-cart pt-0 pb-100">
      <div class="container">
        <div class="row">
          <div class="col-12">
            @if(session('success'))
                <div class="alert alert-success my-4">{{ session('success') }}</div>
            @endif

            @if(Cart::isEmpty())
                <div class="cart-empty text-center mt-50">
                    <i class="fas fa-shopping-basket fa-4x text-gray mb-30"></i>
                    <h2 class="mb-30 hs-4">Votre panier est actuellement vide.</h2>
                    <a href="{{ route('boutique') }}" class="btn btn-primary">
                        <span>Retourner à la boutique</span><i class="icon-arrow-right-up"></i>
                    </a>
                </div>
            @else
                <div class="cart-table table-responsive">
                  <table class="table table-bordered text-center">
                    <thead>
                      <tr>
                        <th>Produit</th>
                        <th>Prix</th>
                        <th>Quantité</th>
                        <th>Total</th>
                        <th></th>
                      </tr>
                    </thead>
                    <tbody>
                      @foreach($cartItems as $item)
                      <tr>
                        <td class="cart-product">
                          <div class="cart-product-img"><img src="{{ asset('storage/' . $item->attributes->image) }}" alt="{{ $item->name }}" title="{{ $item->name }}" loading="lazy" decoding="async"></div>
                          <h3 class="cart-product-title"><a href="{{ route('products.show', $item->attributes->slug) }}">{{ $item->name }}</a></h3>
                        </td>
                        <td class="cart-product-price">{{ number_format($item->price, 2, ',', ' ') }} €</td>
                        <td class="cart-product-quantity">
                            <form action="{{ route('cart.update') }}" method="POST">
                                @csrf
                                <input type="hidden" name="id" value="{{ $item->id }}">
                                <input type="number" name="quantity" value="{{ $item->quantity }}" min="1" class="form-control" aria-label="Quantité de {{ $item->name }}" data-autosubmit>
                            </form>
                        </td>
                        <td class="cart-product-total">{{ number_format($item->price * $item->quantity, 2, ',', ' ') }} €</td>
                        <td class="cart-product-remove">
                            <form action="{{ route('cart.remove') }}" method="POST">
                                @csrf
                                <input type="hidden" name="id" value="{{ $item->id }}">
                                <button type="submit" class="btn btn-link" aria-label="Retirer {{ $item->name }} du panier"><i class="fas fa-times" aria-hidden="true"></i></button>
                            </form>
                        </td>
                      </tr>
                      @endforeach
                    </tbody>
                  </table>
                </div>

                <div class="row mt-30">
                    <div class="col-sm-12 col-md-6">
                        <a href="{{ route('boutique') }}" class="btn btn-secondary">Continuer vos achats</a>
                    </div>
                    <div class="col-sm-12 col-md-6 text-md-end">
                        <div class="cart-total-amount">
                            <h4 class="hs-6">Total du Panier : <span>{{ number_format(Cart::getTotal(), 2, ',', ' ') }} €</span></h4>
                        </div>
                        <a href="{{ route('checkout.index') }}" class="btn btn-primary">Valider la Commande</a>
                    </div>
                </div>
            @endif
          </div>
        </div>
      </div>
    </section>
@endsection