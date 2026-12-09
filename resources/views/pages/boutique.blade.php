@extends('layouts.app')

@section('title', 'Boutique Spirituelle - Objets Sacrés & Livres')
@section('description', 'Découvrez la boutique spirituelle d\'ERABA. Obtenez des objets sacrés, des livres de sagesse, des noix de palmier et de l\'eau de purification pour vous accompagner dans votre cheminement.')


@section('content')

    {{-- ========================
       page title 
    =========================== --}}
    <section class="page-title-layout1 page-title-light text-center bg-overlay">
      <div class="bg-img"><img width="1280" height="960" loading="lazy" decoding="async" src="{{ asset('assets/images/page-titles/4.webp') }}" alt="Boutique spirituelle ERABA" title="Boutique spirituelle ERABA"></div>
      <div class="container">
        <div class="row">
          <div class="col-12 col-xl-6 offset-xl-3">
            <h1 class="pagetitle-heading">Boutique Spirituelle</h1>
            <p class="pagetitle-desc">Objets Sacrés et Livres de Sagesse pour accompagner votre cheminement.</p>
            <nav aria-label="Fil d\'Ariane">
              <ol class="breadcrumb d-flex align-items-center justify-content-center mt-90 mb-0">
                <li class="breadcrumb-item"><a href="{{ route('home') }}">Accueil</a></li>
                <li class="breadcrumb-item active" aria-current="page">Boutique</li>
              </ol>
            </nav>
          </div>
        </div>
      </div>
    </section>

    {{-- ========================
       shop 
    =========================== --}}
    <section class="shop">
      <div class="container">
        <div class="row">
          <div class="col-sm-12 col-md-8 col-lg-9">
            @if(session('success'))
                <div class="alert alert-success mb-30">{{ session('success') }}</div>
            @endif

            <div class="sorting-options d-flex flex-wrap justify-content-between align-items-center mb-30">
              <strong>Affichage de {{ $products->firstItem() }}-{{ $products->lastItem() }} sur {{ $products->total() }} produits</strong>
              {{-- Le tri peut être ajouté plus tard avec une logique dans le contrôleur --}}
              <select class="form-control" aria-label="Trier les produits">
                <option selected="" value="0">Trier par défaut</option>
              </select>
            </div>
            <div class="row">

              @forelse ($products as $product)
              {{-- Produit #{{ $loop->iteration }} --}}
              <div class="col-sm-6 col-md-4">
                <div class="product-item">
                  <div class="product-img">
                    <a href="{{ route('products.show', $product->slug) }}">
                      @if($product->image)
                          <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}" loading="lazy" title="{{ $product->name }}">
                      @else
                          <img width="130" height="167" loading="lazy" decoding="async" src="{{ asset('assets/images/products/1.webp') }}" alt="{{ $product->name }}" title="{{ $product->name }}">
                      @endif
                    </a>
                    <div class="product-action">
                      <form action="{{ route('cart.add') }}" method="POST">
                          @csrf
                          <input type="hidden" name="product_id" value="{{ $product->id }}">
                          <input type="hidden" name="quantity" value="1">
                          <button type="submit" class="btn btn-primary w-100 justify-content-between">
                              <span>Ajouter au Panier</span> <i class="icon-cart custom-icon"></i>
                          </button>
                      </form>
                    </div>
                  </div>
                  <div class="product-info">
                    <h2 class="product-title"><a href="{{ route('products.show', $product->slug) }}">{{ $product->name }}</a></h2>
                    <span class="product-price">{{ number_format($product->price, 2, ',', ' ') }} €</span>
                  </div>
                </div>
              </div>
              @empty
                <div class="col-12">
                    <div class="alert alert-info text-center py-5">
                        <h2 class="hs-4">La boutique est vide pour le moment.</h2>
                        <p>Revenez bientôt pour découvrir nos objets sacrés et nos livres de sagesse.</p>
                    </div>
                </div>
              @endforelse

            </div>{{-- /.row --}}

            <div class="row">
              <div class="col-12 text-center">
                <nav class="pagination-area">
                  {{-- Affichage des liens de pagination --}}
                  {{ $products->links() }}
                </nav>
              </div>
            </div>{{-- /.row --}}

          </div>{{-- /.col-lg-9 --}}

          <div class="col-sm-12 col-md-4 col-lg-3">
            <div class="sidebar-layout2 has-marign-start">
              @php
                // On récupère les catégories qui ont au moins un produit
                $categories = \App\Models\ProductCategory::whereHas('products')->withCount('products')->get();
              @endphp
              @if($categories->isNotEmpty())
              <div class="widget widget-categories-layout2">
                <h2 class="widget-title hs-4">Catégories</h2>
                <div class="widget-content">
                  <ul class="list-unstyled mb-0">
                    @foreach($categories as $category)
                        {{-- Le lien du href peut mener à une page de catégorie plus tard --}}
                        <li><a href="#">{{ $category->name }} ({{ $category->products_count }})</a></li>
                    @endforeach
                  </ul>
                </div>
              </div>
              @endif
              
              {{-- ... (les autres widgets de la sidebar peuvent être ajoutés ici) ... --}}
              
            </div>
          </div>
        </div>
      </div>
    </section>

@endsection