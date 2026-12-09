@extends('layouts.app')

@section('title', 'Le Sanctuaire SOCLOGBO - Coeur Spirituel d\'ERABA')
@section('description', 'Découvrez le Sanctuaire SOCLOGBO, un lieu sacré et un patrimoine vivant depuis 1672. Explorez sa roche mystique, son palmier d\'abondance et son étang de purification.')

@section('content')

    {{-- ========================
       page title 
    =========================== --}}
    <section class="page-title-layout1 page-title-light text-center bg-overlay">
      <div class="bg-img"><img width="1280" height="960" loading="lazy" decoding="async" src="{{ asset('assets/images/page-titles/12.jpg') }}" alt="Vue panoramique du Sanctuaire SOCLOGBO" title="Vue panoramique du Sanctuaire SOCLOGBO"></div>
      <div class="container">
        <div class="row">
          <div class="col-12 col-xl-6 offset-xl-3">
            <h1 class="pagetitle-heading">Le Sanctuaire SOCLOGBO</h1>
            <p class="pagetitle-desc">Le cœur battant d'ERABA. Un lieu de pouvoir et un héritage ancestral où la nature offre ses bénédictions pour la protection, la purification et l'abondance.</p>
            <nav aria-label="Fil d\'Ariane">
              <ol class="breadcrumb d-flex align-items-center justify-content-center mt-90 mb-0">
                <li class="breadcrumb-item"><a href="{{ route('home') }}">Accueil</a></li>
                <li class="breadcrumb-item active" aria-current="page">Le Sanctuaire SOCLOGBO</li>
              </ol>
            </nav>
          </div>{{-- /.col-xl-6 --}}
        </div>{{-- /.row --}}
      </div>{{-- /.container --}}
    </section>{{-- /.page-title --}}

    {{-- ========================
     pricing-layout1 - Section transformée en "Les Trois Trésors du Sanctuaire"
    =========================== --}}
    <section class="pricing-layout2">
      <div class="container">
        <div class="row">
          <div class="col-sm-12 col-md-12 col-lg-12 col-xl-8 offset-xl-2">
            <div class="heading-layout2 text-center px-xl-5 mb-50">
              <p class="heading-subtitle">Un Lieu, Trois Sources de Bénédictions</p>
              <h2 class="heading-title">Chaque élément du sanctuaire possède un pouvoir unique et une mission sacrée.</h2>
            </div>{{-- /heading --}}
          </div>{{-- /.col-lg-8 --}}
        </div>{{-- /.row --}}
        <div class="pricing-container">
          {{-- Trésor #1 : La Roche Mystique --}}
          <div class="pricing-item d-flex">
            <div class="pricing-img">
              <div class="bg-img"><img width="598" height="448" loading="lazy" decoding="async" src="{{ asset('assets/images/banners/13.webp') }}" alt="La roche mystique de SOCLOGBO, symbole de protection" title="La roche mystique de SOCLOGBO, symbole de protection"></div>
            </div>
            <div class="pricing-widget">
              <div class="pricing-body">
                <h3 class="pricing-title">La Roche Mystique Protectrice</h3>
                <p class="pricing-desc">Incarnation de la divinité SOCLOGBO, cette roche n'est pas inerte. Elle est une gardienne qui a servi de refuge au peuple de Danhomey, utilisant sa force pour repousser les adversaires.</p>
                <ul class="features-list-layout2 list-unstyled mb-30">
                  <li class="feature-item"><h4 class="feature-title mb-0">Protection Divine</h4></li>
                  <li class="feature-item"><h4 class="feature-title mb-0">Ancrage et Stabilité</h4></li>
                  <li class="feature-item"><h4 class="feature-title mb-0">Gardienne de l'Histoire</h4></li>
                </ul>
                <a href="{{ route('a-propos.galerie') }}" class="btn btn-primary-200 btn-outlined"><span>Voir en images</span><i class="icon-arrow-right-up"></i></a>
                <div class="pricing-icon"><i class="fas fa-shield-alt"></i></div>
              </div>
            </div>
          </div>
          {{-- Trésor #2 : Le Palmier d'Abondance --}}
          <div class="pricing-item d-flex palmier" id="palmier">
            <div class="pricing-img">
              <div class="bg-img"><img width="840" height="629" loading="lazy" decoding="async" src="{{ asset('assets/images/banners/14.webp') }}" alt="Le palmier sacré poussant sur la roche, symbole d'abondance" title="Le palmier sacré poussant sur la roche, symbole d'abondance"></div>
            </div>
            <div class="pricing-widget">
              <div class="pricing-body">
                <h4 class="pricing-title">Le Palmier d'Abondance</h4>
                <p class="pricing-desc">Miraculeusement ancré dans la roche, ce palmier unique n'est pas un arbre ordinaire. Une seule de ses noix dans l'eau d'un bain est une source immense de bienfaits.</p>
                <ul class="features-list-layout2 list-unstyled mb-30">
                  <li class="feature-item"><h4 class="feature-title mb-0">Bénédiction et Abondance</h4></li>
                  <li class="feature-item"><h4 class="feature-title mb-0">Protection Spirituelle</h4></li>
                  <li class="feature-item"><h4 class="feature-title mb-0">Longévité et Vitalité</h4></li>
                </ul>
                <a href="{{ route('boutique') }}" class="btn btn-primary-200 btn-outlined"><span>Obtenir une noix</span><i class="icon-arrow-right-up"></i></a>
                <div class="pricing-icon"><i class="fas fa-leaf"></i></div>
              </div>
            </div>
          </div>
          {{-- Trésor #3 : L'Étang de Purification --}}
          <div class="pricing-item d-flex etang" id="etang">
            <div class="pricing-img">
              <div class="bg-img"><img width="840" height="629" loading="lazy" decoding="async" src="{{ asset('assets/images/banners/15.webp') }}" alt="L'étang d'eau froide, source de purification et de prospérité" title="L'étang d'eau froide, source de purification et de prospérité"></div>
            </div>
            <div class="pricing-widget">
              <div class="pricing-body">
                <h4 class="pricing-title">L'Étang de Purification</h4>
                <p class="pricing-desc">Situé en contrebas de la colline, son eau froide possède des propriétés spirituelles puissantes. Elle est utilisée dans les rituels pour nettoyer l'âme et attirer la chance.</p>
                <ul class="features-list-layout2 list-unstyled mb-30">
                  <li class="feature-item"><h4 class="feature-title mb-0">Purification Profonde</h4></li>
                  <li class="feature-item"><h4 class="feature-title mb-0">Désenvoûtement</h4></li>
                  <li class="feature-item"><h4 class="feature-title mb-0">Attraction de la Prospérité</h4></li>
                </ul>
                <a href="{{ route('contact') }}" class="btn btn-primary-200 btn-outlined"><span>Participer à un rituel</span><i class="icon-arrow-right-up"></i></a>
                <div class="pricing-icon"><i class="fas fa-tint"></i></div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>
@endsection