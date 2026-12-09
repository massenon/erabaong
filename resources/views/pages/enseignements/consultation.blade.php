@extends('layouts.app')

@section('title', 'Consultation Personnelle - Guidance avec le Guide Edomahoussi')
@section('description', 'Obtenez clarté et orientation grâce à une consultation personnelle et confidentielle avec le Guide Spirituel Edomahoussi. Libérez vos blocages et prenez des décisions alignées.')

@section('content')

    {{-- ========================
       page title 
    =========================== --}}
    <section class="page-title-layout1 page-title-light text-center bg-overlay">
      <div class="bg-img"><img width="628" height="471" loading="lazy" decoding="async" src="{{ asset('assets/images/page-titles/7.webp') }}" alt="Le Guide Edomahoussi en consultation, écoutant avec bienveillance" title="Le Guide Edomahoussi en consultation, écoutant avec bienveillance"></div>
      <div class="container">
        <div class="row">
          <div class="col-12 col-xl-6 offset-xl-3">
            <h1 class="pagetitle-heading">Consultation Personnelle</h1>
            <p class="pagetitle-desc">Retrouvez la clarté et le sens. Un entretien privé et confidentiel avec le Guide Edomahoussi pour éclaircir votre chemin de vie, comprendre vos défis et prendre des décisions alignées avec votre âme.</p>
            <div class="d-flex flex-wrap align-items-center justify-content-center">
              <a href="{{ route('enseignements.guidance') }}#demande-guidance" class="btn btn-white-style2 mb-10 mx-3">
                <span>Demander une Consultation</span>
                <i class="icon-arrow-right-up"></i>
              </a>
              <a href="{{ route('soutenir.visite') }}" class="btn btn-white btn-outlined mb-10 mx-3">
                <span>  Visiter le Sanctuaire </span>
              </a>
            </div>
            <nav aria-label="Fil d\'Ariane">
              <ol class="breadcrumb d-flex align-items-center justify-content-center mt-90 mb-0">
                <li class="breadcrumb-item"><a href="{{ route('home') }}">Accueil</a></li>
                <li class="breadcrumb-item"><a href="{{ route('enseignements.guidance') }}">Guidance Spirituelle</a></li>
                <li class="breadcrumb-item active" aria-current="page">Consultation Personnelle</li>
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
            {{-- On inclut la sidebar ici --}}
            @include('pages.enseignements.partials._sidebar-guidance')
          </div>
          <div class="col-sm-12 col-md-8 col-lg-8">
            <div class="text-block">
              <h2 class="text-block-title">Un Espace d'Écoute Sacré</h2>
              <p class="text-block-desc mb-20">La consultation personnelle est un moment privilégié, un dialogue d'âme à âme avec le Guide Spirituel Edomahoussi. C'est un espace sûr, confidentiel et sans jugement, conçu pour vous aider à y voir plus clair dans votre vie. Que vous soyez à un carrefour, face à des décisions importantes, ou que vous ressentiez des blocages inexplicables, la consultation est la première étape vers la libération.</p>
              <p class="text-block-desc mb-20">Le Guide, par sa connexion unique et sa sagesse issue de son propre parcours, vous aide à identifier les sources de vos difficultés et vous transmet les clés pour les surmonter.</p>
              <div class="video-banner mb-50">
                <img width="840" height="629" src="{{ asset('assets/images/banners/15.webp') }}" alt="Un symbole de parole et d'écoute" title="Un symbole de parole et d'écoute" loading="lazy" decoding="async">
                <div class="cta-banner-wrapper">
                  <div class="cta-banner">
                    <h3 class="cta-title">"La parole juste, au bon moment, peut dénouer des années de souffrance. Mon rôle est d'être le canal pour cette parole." - Edomahoussi</h3>
                  </div>
                </div>
              </div>
            </div>
            <div class="text-block">
              <h4 class="text-block-title">Les Bienfaits d'un Regard Éclairé</h4>
              <p class="text-block-desc mb-20">Une consultation avec le Guide peut apporter des changements profonds et durables dans de nombreux aspects de votre vie.</p>
            </div>
            <div class="accordion accordion-bordered mb-50" id="accordion1">
              <div class="accordion-item opened">
                <div class="accordion-header"><h3 class="accordion-heading"><button type="button" class="accordion-title" data-bs-toggle="collapse" data-bs-target="#collapse1" aria-expanded="true" aria-controls="collapse1">Clarté et Vision</button></h3></div>
                <div id="collapse1" class="collapse show" data-bs-parent="#accordion1"><div class="accordion-body"><p>Mettez de la lumière sur les situations confuses. Comprenez les dynamiques cachées dans vos relations, votre carrière ou votre santé pour voir clairement le chemin à suivre.</p></div></div>
              </div>
              <div class="accordion-item">
                <div class="accordion-header"><h3 class="accordion-heading"><button type="button" class="accordion-title" data-bs-toggle="collapse" data-bs-target="#collapse2" aria-expanded="false" aria-controls="collapse2">Libération des Blocages</button></h3></div>
                <div id="collapse2" class="collapse" data-bs-parent="#accordion1"><div class="accordion-body"><p>Identifiez et comprenez les blocages karmiques, familiaux ou personnels qui vous empêchent d'avancer. La première étape de la libération est la prise de conscience.</p></div></div>
              </div>
              <div class="accordion-item">
                <div class="accordion-header"><h3 class="accordion-heading"><button type="button" class="accordion-title" data-bs-toggle="collapse" data-bs-target="#collapse3" aria-expanded="false" aria-controls="collapse3">Prise de Décision Alignée</button></h3></div>
                <div id="collapse3" class="collapse" data-bs-parent="#accordion1"><div class="accordion-body"><p>Recevez des conseils pour prendre des décisions qui sont en parfait alignement avec votre mission de vie et votre bien-être supérieur, évitant ainsi des erreurs coûteuses en temps et en énergie.</p></div></div>
              </div>
            </div>
            <div class="row">
              <div class="col-sm-12 col-md-12">
                <div class="text-block">
                  <h4 class="text-block-title">Le Déroulement d'une Séance</h4>
                  <p class="text-block-desc mb-20">Une consultation se déroule dans un cadre de confiance et de respect mutuel. <br>1. <strong>Accueil et Écoute :</strong> Vous exposez votre situation en toute liberté. <br>2. <strong>Consultation de l'Oracle :</strong> Le Guide interroge les oracles pour obtenir une vision spirituelle de votre situation.<br>3. <strong>Conseils et Solutions :</strong> Vous recevez des conseils pratiques et des actions concrètes à mettre en place pour initier le changement.</p>
                </div>
              </div>
            </div>
            <div class="mt-50">
              <a href="{{ route('enseignements.guidance') }}#demande-guidance" class="btn btn-primary btn-xhight">
                <span>Demander une Consultation confidentielle</span><i class="icon-arrow-right-up"></i>
              </a>
            </div>
          </div>
        </div>
      </div>
    </section>

@endsection