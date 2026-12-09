@extends('layouts.app')

@section('title', 'Plan du Site')
@section('description', 'Naviguez facilement sur le site d\'ERABA. Retrouvez ici la liste de toutes nos pages et sections pour un accès direct à l\'information que vous cherchez.')

@section('content')

    {{-- ========================
       page title 
    =========================== --}}
    <section class="page-title-layout1 page-title-light text-center bg-overlay">
      <div class="bg-img"><img width="1280" height="960" loading="lazy" decoding="async" src="{{ asset('assets/images/page-titles/6.jpg') }}" alt="Fond abstrait pour page légale" title="Fond abstrait pour page légale"></div>
      <div class="container">
        <div class="row">
          <div class="col-12 col-xl-6 offset-xl-3">
            <h1 class="pagetitle-heading">Plan du Site</h1>
            <nav aria-label="Fil d\'Ariane">
              <ol class="breadcrumb d-flex justify-content-center align-items-center mt-90 mb-0">
                <li class="breadcrumb-item"><a href="{{ route('home') }}">Accueil</a></li>
                <li class="breadcrumb-item active" aria-current="page">Plan du Site</li>
              </ol>
            </nav>
          </div>
        </div>
      </div>
    </section>

    {{-- ========================
       Contenu de la page
    =========================== --}}
    <section class="pb-80">
      <div class="container">
        <div class="row">
          
          <div class="col-sm-12 col-md-4">
            <div class="text-block">
              <h2 class="text-block-title">Pages Principales</h2>
              <ul class="list-items list-items-layout2 list-unstyled">
                <li><a href="{{ route('home') }}">Accueil</a></li>
                <li><a href="{{ route('actualites') }}">Actualités</a></li>
                <li><a href="{{ route('boutique') }}">Boutique</a></li>
                <li><a href="{{ route('contact') }}">Contact</a></li>
                <li><a href="{{ route('faq') }}">FAQ</a></li>
              </ul>
            </div>
            <div class="text-block">
              <h3 class="text-block-title">Nous Soutenir</h3>
              <ul class="list-items list-items-layout2 list-unstyled">
                <li><a href="{{ route('soutenir.don') }}">Faire un Don</a></li>
                <li><a href="{{ route('soutenir.initie') }}">Devenir Initié</a></li>
                <li><a href="{{ route('soutenir.visite') }}">Organiser une Visite</a></li>
              </ul>
            </div>
          </div>

          <div class="col-sm-12 col-md-4">
            <div class="text-block">
              <h4 class="text-block-title">À Propos</h4>
              <ul class="list-items list-items-layout2 list-unstyled">
                <li><a href="{{ route('a-propos.mission') }}">Notre Mission</a></li>
                <li><a href="{{ route('a-propos.histoire') }}">Notre Histoire</a></li>
                <li><a href="{{ route('a-propos.guide') }}">Le Guide Edomahoussi</a></li>
                <li><a href="{{ route('a-propos.sanctuaire') }}">Le Sanctuaire SOCLOGBO</a></li>
                <li><a href="{{ route('a-propos.temoignages') }}">Témoignages</a></li>
                <li><a href="{{ route('a-propos.galerie') }}">Galerie</a></li>
              </ul>
            </div>
            <div class="text-block">
              <h5 class="text-block-title">Guidance Spirituelle</h5>
              <ul class="list-items list-items-layout2 list-unstyled">
                <li><a href="{{ route('enseignements.guidance') }}">Page Principale</a></li>
                <li><a href="{{ route('enseignements.consultation') }}">Consultation Personnelle</a></li>
                <li><a href="{{ route('enseignements.bain-de-purification') }}">Bain de Purification</a></li>
                <li><a href="{{ route('enseignements.rituels-de-benediction') }}">Rituels de Bénédiction</a></li>
                <li><a href="{{ route('enseignements.desenvoutement') }}">Désenvoûtement</a></li>
              </ul>
            </div>
          </div>

          <div class="col-sm-12 col-md-4">
            <div class="text-block">
              <h5 class="text-block-title">Les Principes</h5>
               <ul class="list-items list-items-layout2 list-unstyled">
                <li><a href="{{ route('enseignements.principes') }}">Page Principale</a></li>
                <li><a href="{{ route('enseignements.les-16-principes') }}">Les 16 Principes de Mahou</a></li>
                <li><a href="{{ route('enseignements.vodoun-parole-vivante') }}">Le Vodoun, Parole Vivante</a></li>
                <li><a href="{{ route('enseignements.creer-son-paradis') }}">Créer son Paradis sur Terre</a></li>
              </ul>
            </div>
             <div class="text-block">
              <h5 class="text-block-title">Informations Légales</h5>
              <ul class="list-items list-items-layout2 list-unstyled">
                <li><a href="{{ route('legal.mentions') }}">Mentions Légales</a></li>
                <li><a href="{{ route('legal.confidentialite') }}">Politique de Confidentialité</a></li>
                <li><a href="{{ route('legal.plan-site') }}">Plan du Site</a></li>
              </ul>
            </div>
          </div>

        </div>
      </div>
    </section>

@endsection