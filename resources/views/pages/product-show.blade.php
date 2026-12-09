@extends('layouts.app')

{{-- Le SEO peut être simple ou enrichi plus tard en ajoutant des champs SEO au modèle Product --}}
@section('title', $product->name)
@section('description', \App\Support\RichText::excerpt($product->description))
@section('og_type', 'product')
@if($product->image)
@section('og_image', $product->image)
@endif

@push('jsonld')
<script type="application/ld+json">{!! \App\Support\Seo::jsonLd([[
    '@type' => 'Product',
    'name' => $product->name,
    'description' => \App\Support\RichText::excerpt($product->description, 300),
    'image' => \App\Support\Seo::imageUrl($product->image),
    'sku' => 'ERABA-' . $product->id,
    'brand' => ['@type' => 'Brand', 'name' => 'ERABA'],
    'offers' => [
        '@type' => 'Offer',
        'url' => url()->current(),
        'priceCurrency' => 'EUR',
        'price' => number_format((float) $product->price, 2, '.', ''),
        'availability' => 'https://schema.org/InStock',
        'seller' => ['@id' => url('/') . '#organization'],
    ],
]]) !!}</script>
@endpush

@section('content')

    {{-- ========================
       page title 
    =========================== --}}
    <section class="page-title-layout1 page-title-light text-center bg-overlay">
      <div class="bg-img"><img width="1280" height="960" loading="lazy" decoding="async" src="{{ asset('assets/images/page-titles/4.webp') }}" alt="Boutique ERABA" title="Boutique ERABA"></div>
      <div class="container">
        <div class="row">
          <div class="col-12 col-xl-6 offset-xl-3">
            <h1 class="pagetitle-heading">{{ $product->name }}</h1>
            <nav aria-label="Fil d\'Ariane">
              <ol class="breadcrumb d-flex justify-content-center align-items-center mt-90 mb-0">
                <li class="breadcrumb-item"><a href="{{ route('home') }}">Accueil</a></li>
                <li class="breadcrumb-item"><a href="{{ route('boutique') }}">Boutique</a></li>
                <li class="breadcrumb-item active" aria-current="page">{{ $product->name }}</li>
              </ol>
            </nav>
          </div>
        </div>
      </div>
    </section>

    {{-- ========================
       shop single
    =========================== --}}
    <section class="shop-single">
      <div class="container">
        <div class="row">
          <div class="col-12">
            @if(session('success'))
                <div class="alert alert-success mb-4">{{ session('success') }}</div>
            @endif

            <div class="row">
              <div class="col-sm-12 col-md-5">
                <div class="product-img">
                    @if($product->image)
                        <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}" loading="lazy" title="{{ $product->name }}">
                    @else
                        <img width="130" height="167" loading="lazy" decoding="async" src="{{ asset('assets/images/products/1.webp') }}" alt="{{ $product->name }}" title="{{ $product->name }}">
                    @endif
                </div>{{-- /.product-img --}}
              </div>{{-- /.col-md-5 --}}
              <div class="col-sm-12 col-md-7">
                <div class="product-content">
                  <h2 class="product-title">{{ $product->name }}</h2>
                  <div class="product-price">
                    <span>{{ number_format($product->price, 2, ',', ' ') }} €</span>
                  </div>
                  <div class="product-desc">
                    <div class="product-description rich-content">{!! \App\Support\RichText::sanitize($product->description) !!}</div>
                  </div>{{-- /.product-desc --}}
                  
                  {{-- FORMULAIRE D'AJOUT AU PANIER --}}
                  <form class="product-action-form" action="{{ route('cart.add') }}" method="POST">
                    @csrf
                    <input type="hidden" name="product_id" value="{{ $product->id }}">
                    <div class="product-quantity d-flex align-items-center mb-30">
                      <label class="mr-20">Quantité:</label>
                      <input type="number" name="quantity" value="1" min="1" class="form-control text-center" aria-label="Quantité" id="product-quantity">
                    </div>{{-- /.product-quantity --}}
                    <button type="submit" class="btn btn-primary btn-block">
                      <i class="icon-cart"></i> <span>Ajouter au Panier</span>
                    </button>
                  </form>{{-- /.product-action-form --}}

                  <div class="product-meta-details">
                    <ul class="list-unstyled mb-0">
                      <li><span>Catégorie :</span> <span>{{ $product->category->name ?? 'Non classé' }}</span></li>
                    </ul>
                  </div>{{-- /.product-meta-details --}}
                </div>{{-- /.product-content --}}
              </div>{{-- /.col-md-7 --}}
            </div>{{-- /.row --}}
          </div>{{-- /.col-12 --}}
        </div>{{-- /.row --}}
      </div>{{-- /.container --}}
    </section>{{-- /.shop single --}}

@endsection