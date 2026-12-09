@extends('layouts.app')

@section('title', 'Les 16 Principes de Mahou - La Carte de la Vie')
@section('description', 'Découvrez les 16 Principes de Mahou-Adimoula, les lois universelles du succès et du bonheur transmises par ERABA. La carte pour créer votre paradis sur Terre.')

@section('content')

    {{-- ========================
       page title 
    =========================== --}}
    <section class="page-title-layout1 page-title-light text-center bg-overlay">
      <div class="bg-img"><img width="1600" height="577" loading="lazy" decoding="async" src="{{ asset('assets/images/page-titles/9.webp') }}" alt="Symboles anciens gravés dans la pierre" title="Symboles anciens gravés dans la pierre"></div>
      <div class="container">
        <div class="row">
          <div class="col-12 col-xl-6 offset-xl-3">
            <h1 class="pagetitle-heading">Les 16 Principes de Mahou</h1>
            <p class="pagetitle-desc">La connaissance sacrée qui vous conduira vers l'accomplissement de tout ce que vous désirez sur la terre. Voici la carte de la vie, révélée par le divin pour guider l'humanité.</p>
            <nav aria-label="Fil d\'Ariane">
              <ol class="breadcrumb d-flex align-items-center justify-content-center mt-90 mb-0">
                <li class="breadcrumb-item"><a href="{{ route('home') }}">Accueil</a></li>
                <li class="breadcrumb-item"><a href="{{ route('enseignements.principes') }}">Nos Enseignements</a></li>
                <li class="breadcrumb-item active" aria-current="page">Les 16 Principes de Mahou</li>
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
            {{-- On inclut la sidebar dédiée à la section Principes --}}
            @include('pages.enseignements.partials._sidebar-principes')
          </div>
          <div class="col-sm-12 col-md-8 col-lg-8">
            <div class="text-block">
              <h2 class="text-block-title">Les Lois Universelles du Succès et de l'Harmonie</h2>
              <p class="text-block-desc mb-20">ERABA enseigne que tout le monde peut réussir, à condition de connaître et de respecter les seize principes de vie dictés par Mahou-Adimoula. Ces principes ne sont pas des règles morales arbitraires, mais les lois fondamentales qui régissent le fonctionnement de l'univers. Les comprendre, c'est comme apprendre à lire la carte avant de partir en voyage : cela évite de se perdre et garantit d'arriver à destination.</p>
              <p class="text-block-desc mb-20">Ces lois sont la clé pour passer d'une vie de lutte à une vie de maîtrise, d'une vie de manque à une vie d'abondance. Nous vous présentons ici un aperçu de quelques-uns de ces piliers de sagesse.</p>
            </div>
            
            <div class="row">
              <div class="col-sm-6 col-md-6 col-lg-6">
                <div class="service-item">
                  <div class="service-body" style="margin: 30px 30px 30px 30px;">
                    <div class="service-icon"><i class="fas fa-retweet"></i></div>
                    <h3 class="service-title">1. Cause et Effet</h3>
                    <p class="service-desc">Chaque action que vous posez est une graine. Vous récolterez inévitablement ce que vous semez, en bien comme en mal.</p>
                  </div>
                </div>
              </div>
              <div class="col-sm-6 col-md-6 col-lg-6">
                <div class="service-item">
                  <div class="service-body" style="margin: 30px 30px 30px 30px;">
                    <div class="service-icon"><i class="fas fa-wave-square"></i></div>
                    <h4 class="service-title">2. Vibration</h4>
                    <p class="service-desc">Tout est énergie. Vous attirez à vous les expériences et les personnes qui vibrent à la même fréquence que vos pensées dominantes.</p>
                  </div>
                </div>
              </div>
              <div class="col-sm-6 col-md-6 col-lg-6">
                <div class="service-item">
                  <div class="service-body" style="margin: 30px 30px 30px 30px;">
                    <div class="service-icon"><i class="fas fa-sync-alt"></i></div>
                    <h4 class="service-title">3. Rythme</h4>
                    <p class="service-desc">La vie est faite de cycles. Tout a ses flux et reflux. Comprendre cela permet de traverser les tempêtes avec foi et d'accueillir l'abondance avec humilité.</p>
                  </div>
                </div>
              </div>
              <div class="col-sm-6 col-md-6 col-lg-6">
                <div class="service-item">
                  <div class="service-body" style="margin: 30px 30px 30px 30px;">
                    <div class="service-icon"><i class="fas fa-balance-scale"></i></div>
                    <h4 class="service-title">4. Polarité</h4>
                    <p class="service-desc">Tout a son opposé. Il n'y a pas de chaud sans froid, de lumière sans ombre. Apprenez à voir l'opportunité dans chaque défi.</p>
                  </div>
                </div>
              </div>
            </div>

            <div class="text-block mt-30">
              <h5 class="text-block-title">Comment Intégrer ces Principes ?</h5>
              <p class="text-block-desc mb-20">La connaissance seule ne suffit pas. L'intégration de ces principes dans votre vie quotidienne est la clé de la transformation.</p>
            </div>
            <div class="accordion accordion-bordered mb-50" id="accordion1">
              <div class="accordion-item opened">
                <div class="accordion-header"><h3 class="accordion-heading"><button type="button" class="accordion-title" data-bs-toggle="collapse" data-bs-target="#collapse1" aria-expanded="true" aria-controls="collapse1">Par l'Étude et la Méditation</button></h3></div>
                <div id="collapse1" class="collapse show" data-bs-parent="#accordion1"><div class="accordion-body"><p>Prenez le temps d'étudier chaque principe. Méditez sur sa signification et observez comment il se manifeste dans votre vie et dans le monde qui vous entoure.</p></div></div>
              </div>
              <div class="accordion-item">
                <div class="accordion-header"><h3 class="accordion-heading"><button type="button" class="accordion-title" data-bs-toggle="collapse" data-bs-target="#collapse2" aria-expanded="false" aria-controls="collapse2">Par l'Observation Consciente</button></h3></div>
                <div id="collapse2" class="collapse" data-bs-parent="#accordion1"><div class="accordion-body"><p>Au quotidien, essayez d'identifier ces lois en action. Cette prise de conscience renforce votre compréhension et vous permet d'agir en harmonie avec elles, plutôt que contre elles.</p></div></div>
              </div>
              <div class="accordion-item">
                <div class="accordion-header"><h3 class="accordion-heading"><button type="button" class="accordion-title" data-bs-toggle="collapse" data-bs-target="#collapse3" aria-expanded="false" aria-controls="collapse3">Par l'Initiation et la Guidance</button></h3></div>
                <div id="collapse3" class="collapse" data-bs-parent="#accordion1"><div class="accordion-body"><p>La maîtrise complète des 16 principes est un chemin qui est grandement facilité par l'accompagnement d'un guide. L'initiation vous donne accès à la profondeur de chaque loi et à des rituels pour les intégrer pleinement.</p></div></div>
              </div>
            </div>
            <div class="mt-50">
              <a href="{{ route('soutenir.initie') }}" class="btn btn-primary btn-xhight">
                <span>Devenir Initié pour Maîtriser les 16 Principes</span><i class="icon-arrow-right-up"></i>
              </a>
            </div>
          </div>
        </div>
      </div>
    </section>

@endsection