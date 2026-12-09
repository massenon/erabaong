@extends('layouts.app')

@section('title', 'Notre Mission')
@section('description', 'Découvrez la mission sacrée de l\'ONG ERABA : guider chaque individu vers la création de son propre paradis sur Terre grâce aux enseignements ancestraux.')

@section('content')

    {{-- ========================
       page title 
    =========================== --}}
    <section class="page-title-layout1 page-title-light text-center bg-overlay">
      <div class="bg-img"><img width="1600" height="1200" loading="lazy" decoding="async" src="{{ asset('assets/images/page-titles/1.webp') }}" alt="Un chemin s'ouvrant vers la lumière" title="Un chemin s'ouvrant vers la lumière"></div>
      <div class="container">
        <div class="row">
          <div class="col-12 col-xl-6 offset-xl-3">
            <h1 class="pagetitle-heading">Notre Mission</h1>
            <p class="pagetitle-desc">Le monde est rempli de maux. ERABA est née, non comme une solution de plus, mais
              comme la révélation d'un chemin authentique pour guider chaque être humain vers son propre succès.
            </p>
            <div class="d-flex flex-wrap align-items-center justify-content-center">
              <a href="{{ route('enseignements.guidance') }}" class="btn btn-white-style2 mb-10 mx-3">
                <span>Nos Enseignements</span>
                <i class="icon-arrow-right-up"></i>
              </a>
              <a href="{{ route('contact') }}" class="btn btn-white btn-outlined mb-10 mx-3">
                <span>Nous Contacter</span>
              </a>
            </div>
            <nav aria-label="Fil d\'Ariane">
              <ol class="breadcrumb d-flex align-items-center justify-content-center mt-90 mb-0">
                <li class="breadcrumb-item"><a href="{{ route('home') }}">Accueil</a></li>
                <li class="breadcrumb-item active" aria-current="page">Notre Mission</li>
              </ol>
            </nav>
          </div>{{-- /.col-xl-6 --}}
        </div>{{-- /.row --}}
      </div>{{-- /.container --}}
    </section>{{-- /.page-title --}}

    {{-- ========================
      About Layout 1 - Le Coeur de la Mission
    =========================== --}}
    <section class="banner-layout7 section-with-space-end pt-140 pb-0">
      <div class="container-fluid">
        <div class="row">
          <div class="col-sm-12 col-md-12 col-lg-7 col-xl-6 order-2 order-xl-1">
            <div class="banner-img">
              <img width="499" height="546" src="{{ asset('assets/images/banners/10.webp') }}" alt="banner" class="w-100" title="banner" loading="lazy" decoding="async">
              <div class="banner-statistics">
                <h2 class="statistics-title">ROYAUME DE MAHOU ADIMOULA</h2>
                <p class="statistics-desc">"Votre paradis se trouve dans votre coeur. Nous vous donnons les clés pour
                  l'atteindre."
                </p>
                <ul class="features-list-layout1 features-light list-unstyled mb-0">
                  <li class="feature-item">
                    <h3 class="feature-title mb-0">Révéler la Vérité cachée dans le Vodoun Sacré.</h3>
                  </li>
                  <li class="feature-item">
                    <h4 class="feature-title mb-0">Prouver que nul n'est voué à l'échec.</h4>
                  </li>
                </ul>
              </div>{{-- /.banner-statistics --}}
            </div>{{-- /.banner-img --}}
          </div>{{-- /.col-xl-6 --}}
          <div class="col-sm-12 col-md-12 col-lg-5 col-xl-6 order-1 order-xl-2">
            <div class="heading heading-layout2 mb-50">
              <p class="heading-subtitle">Le Royaume d'Amour, de Bonheur et d'Abondance</p>
              <h2 class="heading-title">Accompagner chaque âme sur le chemin de son succès, telle est notre
                raison d'être.</h2>
            </div>{{-- /.heading-layout2 --}}
            <div class="banner-text">
              <div class="banner-text-inner">
                <p class="color-primary-200 fw-bold">Mahou-Adimoula, le créateur suprême, a montré le vrai chemin par son
                messager, <strong>le guide Edomahoussi</strong>. Sa propre histoire, marquée par l'épreuve et la révélation, est le
                témoignage vivant que la transformation est possible pour tous.
              </p>
              <p class="mb-30">ERABA n'est pas là pour offrir un paradis lointain et inaccessible. Notre mission est de
                vous transmettre la connaissance et les outils pour que vous puissiez bâtir votre propre royaume de
                paix, de joie et de prospérité, ici et maintenant.
              </p>
                <a href="{{ route('soutenir.don') }}" class="btn btn-primary-200 mt-20">
                  <span>Soutenir la Mission</span>
                  <i class="icon-arrow-right-up rotate-right-45"></i>
                </a>
              </div>
            </div>
          </div>{{-- /.col-xl-6 --}}
        </div>{{-- /.row --}}
      </div>{{-- /.container --}}
    </section>{{-- /.Banner Layout 7 --}}

    {{-- ========================
        Services Layout 2 - Le Hub de Découverte
    =========================== --}}
    <section class="services-layout2 services-carousel py-130 bg-overlay bg-overlay-primary-gradient">
      <div class="bg-img"><img width="1600" height="1099" loading="lazy" decoding="async" src="{{ asset('assets/images/backgrounds/1.webp') }}" alt="Fond spirituel abstrait" title="Fond spirituel abstrait"></div>
      <div class="container">
        <div class="row">
          <div class="col-12">
            <div class="heading heading-light mb-50 text-center">
              <p class="heading-subtitle">Plongez au coeur de notre univers</p>
              <h2 class="heading-title">Explorez les fondements d'ERABA</h2>
            </div>
          </div>
        </div>
        <div class="row">
          <div class="col-12">
            <div class="slick-carousel"
              data-slick='{"slidesToShow": 3, "slidesToScroll": 1, "arrows": true, "dots": false, "responsive": [ {"breakpoint": 992, "settings": {"slidesToShow": 2}}, {"breakpoint": 767, "settings": {"slidesToShow": 1}}, {"breakpoint": 480, "settings": {"slidesToShow": 1}}]}'>
              
              <div class="service-item">
                <div class="service-body" style="margin-top: 50px;">
                  <h3 class="service-title"><a href="{{ route('a-propos.histoire') }}">Notre Histoire</a></h3>
                  <p class="service-desc">Découvrez le récit de la révélation divine qui a donné naissance à une mission sacrée.</p>
                  <div class="divider"></div>
                  <a href="{{ route('a-propos.histoire') }}" class="btn btn-primary-200 btn-link btn-underlined"><span>Lire la suite</span><i class="icon-arrow-right-up"></i></a>
                </div>
              </div>

              <div class="service-item">
                <div class="service-body" style="margin-top: 50px;">
                  <h4 class="service-title"><a href="{{ route('a-propos.guide') }}">Le Guide Edomahoussi</a></h4>
                  <p class="service-desc">Apprenez à connaître l'homme choisi pour être le 5ème guide spirituel et le porteur de la vision d'ERABA.</p>
                  <div class="divider"></div>
                  <a href="{{ route('a-propos.guide') }}" class="btn btn-primary-200 btn-link btn-underlined"><span>Découvrir le guide</span><i class="icon-arrow-right-up"></i></a>
                </div>
              </div>

              <div class="service-item">
                <div class="service-body" style="margin-top: 50px;">
                  <h4 class="service-title"><a href="{{ route('a-propos.sanctuaire') }}">Le Sanctuaire SOCLOGBO</a></h4>
                  <p class="service-desc">Visitez le lieu sacré, source de protection, de purification et de bénédictions depuis 1672.</p>
                  <div class="divider"></div>
                  <a href="{{ route('a-propos.sanctuaire') }}" class="btn btn-primary-200 btn-link btn-underlined"><span>Explorer le lieu</span><i class="icon-arrow-right-up"></i></a>
                </div>
              </div>

            </div>{{-- /.carousel --}}
          </div>{{-- /.col-12 --}}
        </div>{{-- /.row --}}
      </div>{{-- /.container --}}
    </section>{{-- /.Services Layout 2 --}}

@include('layouts.partials.carousel-script')
@endsection