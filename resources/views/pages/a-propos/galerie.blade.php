@extends('layouts.app')

@section('title', 'Galerie - L\'Univers d\'ERABA en Images')
@section('description', 'Plongez dans l\'univers visuel d\'ERABA. Découvrez les photos du Sanctuaire SOCLOGBO, du Guide Edomahoussi, de notre communauté et de nos cérémonies sacrées.')

@include('layouts.partials.jq-assets')

@section('content')

    <!-- ========================
       page title 
    =========================== -->
    <section class="page-title-layout1 page-title-light text-center bg-overlay">
      <div class="bg-img"><img width="1280" height="960" loading="lazy" decoding="async" src="{{ asset('assets/images/page-titles/6.jpg') }}" alt="Magnifique photo du Sanctuaire au coucher du soleil" title="Magnifique photo du Sanctuaire au coucher du soleil"></div>
      <div class="container">
        <div class="row">
          <div class="col-12 col-xl-6 offset-xl-3">
            <h1 class="pagetitle-heading">Notre Galerie</h1>
            <p class="pagetitle-desc">Une image vaut mille mots. Plongez au cœur de la spiritualité, de la beauté et de la communauté d'ERABA à travers notre collection de photos.</p>
            <nav aria-label="Fil d\'Ariane">
              <ol class="breadcrumb d-flex align-items-center justify-content-center mt-90 mb-0">
                <li class="breadcrumb-item"><a href="{{ route('home') }}">Accueil</a></li>
                <li class="breadcrumb-item"><a href="#">À Propos</a></li>
                <li class="breadcrumb-item active" aria-current="page">Galerie</li>
              </ol>
            </nav>
          </div>
        </div>
      </div>
    </section>

    <!-- ========================
     gallery 
    =========================== -->
    <section class="gallery pt-130 pb-90">
      <div class="container">
        
        @forelse ($albums as $album)
            @if($album->photos->isNotEmpty())
                <div class="row" id="{{ $album->slug }}"> {{-- Ajout d'un ID pour les ancres --}}
                  <div class="col-12">
                    <div class="heading-layout2 text-center mb-50">
                      <h2 class="heading-title">{{ $album->title }}</h2>
                    </div>
                  </div>
                </div>
                <div class="row">
                    @foreach($album->photos as $photo)
                      <div class="col-sm-6 col-md-4 col-lg-4">
                        <div class="gallery-img">
                          <a class="popup-gallery-item" href="{{ asset('storage/' . $photo->path) }}"><i class="fas fa-plus"></i></a>
                          <img src="{{ asset('storage/' . $photo->path) }}" alt="{{ $photo->title ?? $album->title }}" loading="lazy" title="{{ $photo->title ?? $album->title }}">
                        </div>
                      </div>
                    @endforeach
                </div>
                {{-- Ajoute un espaceur sauf pour le dernier album --}}
                @if(!$loop->last) <hr class="mt-80 mb-80"> @endif
            @endif
        @empty
            <div class="col-12 text-center">
                <h2 class="hs-3">La galerie est en cours de construction.</h2>
                <p>Revenez bientôt pour découvrir notre univers en images.</p>
            </div>
        @endforelse

      </div>
    </section>

@endsection