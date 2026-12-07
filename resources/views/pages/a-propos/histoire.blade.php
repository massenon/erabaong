@extends('layouts.app')

@section('title', 'Notre Histoire - La Naissance d\'une Mission Divine')
@section('description', 'Découvrez l\'histoire de la naissance d\'ERABA : la révélation divine de Dagbo Cica au guide Edomahoussi, ses années d\'épreuves et l\'épiphanie qui a fondé notre mission sacrée.')

@include('layouts.partials.jq-assets')

@section('content')

    <!-- ========================
       page title 
    =========================== -->
    <section class="page-title-layout1 page-title-light text-center bg-overlay">
      <div class="bg-img"><img width="1600" height="1200" loading="lazy" decoding="async" src="{{ asset('assets/images/page-titles/2.webp') }}" alt="Un chemin long et sinueux dans un paysage aride" title="Un chemin long et sinueux dans un paysage aride"></div>
      <div class="container">
        <div class="row">
          <div class="col-12 col-xl-6 offset-xl-3">
            <h1 class="pagetitle-heading">Notre Histoire</h1>
            <p class="pagetitle-desc">L'histoire d'ERABA n'est pas celle d'une simple idée, mais d'une promesse divine forgée dans l'épreuve, et d'une destinée acceptée pour guider l'humanité.
            </p>
            <div class="d-flex flex-wrap align-items-center justify-content-center">
              <a href="{{ route('a-propos.guide') }}" class="btn btn-white-style2 mb-10 mx-3">
                <span>Découvrir le Guide</span>
                <i class="icon-arrow-right-up"></i>
              </a>
              <a href="{{ route('a-propos.sanctuaire') }}" class="btn btn-white btn-outlined mb-10 mx-3">
                <span>Voir le Sanctuaire</span>
              </a>
            </div>
            <nav aria-label="Fil d\'Ariane">
              <ol class="breadcrumb d-flex justify-content-center align-items-center mt-90 mb-0">
                <li class="breadcrumb-item"><a href="{{ route('home') }}">Accueil</a></li>
                <li class="breadcrumb-item active" aria-current="page">Notre Histoire</li>
              </ol>
            </nav>
          </div>
        </div>
      </div>
    </section>

    <!-- ========================
     work-process : Le Récit Chronologique
    =========================== -->
    <section class="work-process-layout1 pt-130 pb-130">
      <div class="container">
        <div class="row">
          <div class="col-sm-12 col-md-12 col-lg-6 d-none d-lg-block">
            <div class="work-process-banner-wrap sticky-top">
              <div class="work-process-banner active" data-target="1">
                <img width="620" height="879" src="{{ asset('assets/images/banners/6.webp') }}" alt="Vision d'un message divin" class="image" title="Vision d'un message divin" loading="lazy" decoding="async">
                
              </div>
              <div class="work-process-banner" data-target="2">
                <img width="620" height="879" src="{{ asset('assets/images/banners/6.webp') }}" alt="Personne marchant dans l'obscurité et les épreuves" class="image" title="Personne marchant dans l'obscurité et les épreuves" loading="lazy" decoding="async">
                
              </div>
              <div class="work-process-banner" data-target="3">
                <img width="620" height="879" src="{{ asset('assets/images/banners/6.webp') }}" alt="Une lumière d'espoir dans l'obscurité d'une prison" class="image" title="Une lumière d'espoir dans l'obscurité d'une prison" loading="lazy" decoding="async">
                
              </div>
              <div class="work-process-banner" data-target="4">
                <img width="620" height="879" src="{{ asset('assets/images/banners/6.webp') }}" alt="Un lever de soleil symbolisant un nouveau départ" class="image" title="Un lever de soleil symbolisant un nouveau départ" loading="lazy" decoding="async">
                
              </div>
            </div>
          </div>
          <div class="col-sm-12 col-md-12 col-lg-6">
            <div class="work-process-text" data-target="1">
              <div class="heading heading-layout2">
                <p class="heading-subtitle">Le Début de Tout</p>
                <h2 class="heading-title mb-20">Les 4 Étapes d'une Destinée</h2>
                <p class="heading-desc mb-30">L'histoire d'ERABA est intimement liée au parcours de son fondateur, Edomahoussi. Un parcours initiatique qui l'a mené de l'ombre à la lumière pour accomplir une mission plus grande que lui.
                </p>
              </div>
            </div>
            <div class="work-process-text" data-target="1">
              <div class="process-item d-flex">
                <span class="process-number">01</span>
                <div>
                  <div class="process-icon"><i class="fas fa-bullhorn"></i></div>
                  <h3 class="process-title">La Révélation de Dagbo Cica</h3>
                  <p class="process-desc">Tout commence par un message divin transmis à Edomahoussi : *"Si tu ne fais pas cette mission, le monde aura du pouvoir sur toi, mais si tu la fais, tu sauveras le monde entier. Toi et ta postérité serez bénis !"* Une promesse et un avertissement.
                  </p>
                </div>
              </div>
            </div>
            <div class="work-process-text" data-target="2">
              <div class="process-item d-flex">
                <span class="process-number">02</span>
                <div>
                  <div class="process-icon"><i class="fas fa-times-circle"></i></div>
                  <h4 class="process-title">Les Années d'Errance et d'Épreuves</h4>
                  <p class="process-desc">Edomahoussi n'avait pas cru. S'ensuivirent des années sombres où la prophétie s'accomplit dans sa négation : il connut les délires, les emprisonnements injustes, la maladie et la misère la plus profonde. Le monde avait pouvoir sur lui.
                  </p>
                </div>
              </div>
            </div>
            <div class="work-process-text" data-target="3">
              <div class="process-item d-flex">
                <span class="process-number">03</span>
                <div>
                  <div class="process-icon"><i class="fas fa-lightbulb"></i></div>
                  <h4 class="process-title">L'Épiphanie en Prison</h4>
                  <p class="process-desc">Au cœur de sa cellule, une nuit, il revit Dagbo Cica en songe lui dire : *"Je te l'avais dit."* Le réveil fut brutal. La compréhension, totale. Il se souvint, il accepta, et son esprit fut transformé pour toujours.
                  </p>
                </div>
              </div>
            </div>
            <div class="work-process-text" data-target="4">
              <div class="process-item d-flex">
                <span class="process-number">04</span>
                <div>
                  <div class="process-icon"><i class="fas fa-building"></i></div>
                  <h4 class="process-title">La Naissance d'ERABA</h4>
                  <p class="process-desc">À sa sortie de prison, l'homme brisé avait laissé place au porteur d'une mission. Il entama les préparatifs, consulta les oracles, et fut confirmé dans son rôle. C'est ainsi qu'ERABA est né, non d'une idée, mais d'une destinée accomplie.
                  </p>
                  <a href="{{ route('a-propos.guide') }}" class="btn btn-primary btn-link btn-underlined"><span>Découvrir le Guide</span> <i class="icon-arrow-right-up"></i></a>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- ========================
      Banner Layout 3 - La Vision qui en découle
    =========================== -->
    <section class="banner-layout3 py-0">
      <div class="row row-gutter-0 align-items-center bg-primary-300">
        <div class="col-sm-12 col-md-12 col-lg-6 d-flex flex-column banner-text-col flex-column">
          <div class="banner-text-wrap">
            <div class="banner-text">
              <div class="heading-layout2 heading-light mb-50">
                <p class="heading-subtitle color-secondary">Une Organisation Née de la Vérité</p>
                <h2 class="heading-title mb-30">ERABA n'est pas une théorie, mais la concrétisation d'une promesse divine.</h2>
                <p class="heading-desc mb-30">Cette histoire n'est pas un mythe. Elle est le fondement vivant de notre organisation. Chaque enseignement, chaque action que nous menons aujourd'hui est imprégné de la force de ce parcours. C'est parce que notre guide a connu l'épreuve qu'il peut aujourd'hui montrer le chemin vers la libération.
                </p>
              </div>
            </div>
          </div>
        </div>
        <div class="col-sm-12 col-md-12 col-lg-6">
          <div class="banner-img">
            <img width="800" height="900" src="{{ asset('assets/images/about/3.webp') }}" alt="Portrait du guide Edomahoussi regardant vers l'avenir" class="w-100" title="Portrait du guide Edomahoussi regardant vers l'avenir" loading="lazy" decoding="async">
            <a class="btn btn-white justify-content-between popup-video px-0" href="{{ route('a-propos.sanctuaire') }}">
              <span class="btn-text">Explorer le Guide</span> <i class="fa fa-play custom-icon"></i>
            </a>
          </div>
        </div>
      </div>
    </section>

@endsection