@extends('layouts.app')

@section('title', 'Bain de Purification Sacré - Nettoyage Énergétique')
@section('description', 'Découvrez le pouvoir du Bain de Purification Sacré d\'ERABA, utilisant l\'eau de l\'étang de SOCLOGBO pour le nettoyage énergétique, le désenvoûtement et attirer la prospérité.')

@section('content')

    {{-- ========================
       page title 
    =========================== --}}
    <section class="page-title-layout1 page-title-light text-center bg-overlay">
      <div class="bg-img"><img width="628" height="471" loading="lazy" decoding="async" src="{{ asset('assets/images/page-titles/7.webp') }}" alt="Eau pure et sacrée de l'étang de purification" title="Eau pure et sacrée de l'étang de purification"></div>
      <div class="container">
        <div class="row">
          <div class="col-12 col-xl-6 offset-xl-3">
            <h1 class="pagetitle-heading">Bain de Purification Sacré</h1>
            <p class="pagetitle-desc">Libérez-vous des énergies négatives et attirez la prospérité. Un rituel ancestral puissant utilisant l'eau de l'étang sacré de SOCLOGBO pour nettoyer le corps, l'âme et l'esprit.</p>
            <div class="d-flex flex-wrap align-items-center justify-content-center">
              <a href="{{ route('enseignements.guidance') }}#demande-guidance" class="btn btn-white-style2 mb-10 mr-30"><span>Demander ce Rituel</span><i class="icon-arrow-right-up"></i></a>
              <a href="{{ route('soutenir.visite') }}" class="btn btn-white btn-outlined mb-10 mx-3">
                <span>  Visiter le Sanctuaire </span>
              </a>
            </div>
            <nav aria-label="Fil d\'Ariane">
              <ol class="breadcrumb d-flex align-items-center justify-content-center mt-90 mb-0">
                <li class="breadcrumb-item"><a href="{{ route('home') }}">Accueil</a></li>
                <li class="breadcrumb-item"><a href="{{ route('enseignements.guidance') }}">Guidance Spirituelle</a></li>
                <li class="breadcrumb-item active" aria-current="page">Bain de Purification</li>
              </ol>
            </nav>
          </div>
        </div>
      </div>
    </section>

    <section class="pb-80">
      <div class="container">
        <div class="row">
          <div class="col-sm-12 col-md-4 col-lg-4">
            {{-- On inclut la sidebar dédiée à la section Guidance --}}
            @include('pages.enseignements.partials._sidebar-guidance')
          </div>
          <div class="col-sm-12 col-md-8 col-lg-8">
            <div class="text-block">
              <h2 class="text-block-title">Une Renaissance par l'Eau Sacrée de SOCLOGBO</h2>
              <p class="text-block-desc mb-20">Le Bain de Purification n'est pas un simple bain hygiénique. C'est un puissant rituel de nettoyage spirituel et énergétique, réalisé avec l'eau froide de l'étang qui réside au pied de la colline sacrée de SOCLOGBO. Cette eau, chargée de l'histoire et de la puissance du lieu, est connue depuis des siècles pour ses vertus exceptionnelles.</p>
              <p class="text-block-desc mb-20">Elle est utilisée pour la purification de l'âme, le désenvoûtement et pour attirer la prospérité. Ce rituel, guidé par nos soins, vous permet de vous délester des fardeaux invisibles que vous portez et de faire place au neuf dans votre vie.</p>
              <div class="video-banner mb-50">
                <img width="840" height="629" src="{{ asset('assets/images/banners/15.webp') }}" alt="Eau sacrée de l'étang de SOCLOGBO" title="Eau sacrée de l'étang de SOCLOGBO" loading="lazy" decoding="async">
                <div class="cta-banner-wrapper">
                  <div class="cta-banner">
                    <h3 class="cta-title">"L'eau ne lave pas seulement le corps. Celle-ci purifie l'âme des fardeaux invisibles et ouvre les portes de la chance." - Edomahoussi</h3>
                  </div>
                </div>
              </div>
            </div>
            <div class="text-block">
              <h4 class="text-block-title">Les Bienfaits d'un Nettoyage Profond</h4>
              <p class="text-block-desc mb-20">Ce rituel ancestral agit sur plusieurs plans de votre être pour une transformation globale.</p>
            </div>
            <div class="accordion accordion-bordered mb-50" id="accordion1">
              <div class="accordion-item opened">
                <div class="accordion-header"><h3 class="accordion-heading"><button type="button" class="accordion-title" data-bs-toggle="collapse" data-bs-target="#collapse1" aria-expanded="true" aria-controls="collapse1">Libération des Poids du Passé</button></h3></div>
                <div id="collapse1" class="collapse show" data-bs-parent="#accordion1"><div class="accordion-body"><p>Lavez les traces énergétiques des épreuves, des chocs émotionnels et des relations passées qui pèsent encore sur vous et vous empêchent d'avancer librement.</p></div></div>
              </div>
              <div class="accordion-item">
                <div class="accordion-header"><h3 class="accordion-heading"><button type="button" class="accordion-title" data-bs-toggle="collapse" data-bs-target="#collapse2" aria-expanded="false" aria-controls="collapse2">Restauration de l'Énergie Vitale</button></h3></div>
                <div id="collapse2" class="collapse" data-bs-parent="#accordion1"><div class="accordion-body"><p>En vous débarrassant des "scories" énergétiques, vous retrouvez votre vitalité, un esprit plus clair et une plus grande force pour faire face aux défis quotidiens.</p></div></div>
              </div>
              <div class="accordion-item">
                <div class="accordion-header"><h3 class="accordion-heading"><button type="button" class="accordion-title" data-bs-toggle="collapse" data-bs-target="#collapse3" aria-expanded="false" aria-controls="collapse3">Attraction des Opportunités</button></h3></div>
                <div id="collapse3" class="collapse" data-bs-parent="#accordion1"><div class="accordion-body"><p>Un champ énergétique propre et vibrant attire naturellement des situations et des personnes positives. Le bain de purification ouvre la voie à la chance, à la prospérité et aux nouvelles rencontres.</p></div></div>
              </div>
              <div class="accordion-item">
                <div class="accordion-header"><h3 class="accordion-heading"><button type="button" class="accordion-title" data-bs-toggle="collapse" data-bs-target="#collapse4" aria-expanded="false" aria-controls="collapse4">Renforcement de la Protection Spirituelle</button></h3></div>
                <div id="collapse4" class="collapse" data-bs-parent="#accordion1"><div class="accordion-body"><p>Le rituel renforce votre aura et agit comme un bouclier contre les influences négatives futures, vous rendant plus résistant(e) aux énergies basses de votre environnement.</p></div></div>
              </div>
            </div>
            <div class="row">
              <div class="col-sm-12 col-md-12">
                <div class="text-block">
                  <h4 class="text-block-title">Le Déroulement du Rituel</h4>
                  <p class="text-block-desc mb-20">Le rituel est un processus guidé, réalisé avec le plus grand respect. <br>1. <strong>Préparation :</strong> Une courte consultation permet de définir vos intentions personnelles.<br>2. <strong>Le Bain Sacré :</strong> Le rituel du bain est effectué avec des incantations et des prières spécifiques pour activer le pouvoir de l'eau.<br>3. <strong>Intégration :</strong> Après le bain, un temps de recueillement vous permet d'intégrer les bienfaits et de recevoir des conseils pour la suite.</p>
                </div>
              </div>
            </div>
            <div class="mt-50">
              <a href="{{ route('enseignements.guidance') }}#demande-guidance" class="btn btn-primary btn-xhight">
                <span>Demander Votre Bain de Purification</span><i class="icon-arrow-right-up"></i>
              </a>
            </div>
          </div>
        </div>
      </div>
    </section>

@endsection