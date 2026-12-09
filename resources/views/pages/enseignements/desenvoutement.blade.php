@extends('layouts.app')

@section('title', 'Désenvoûtement & Libération Spirituelle')
@section('description', 'Libérez-vous des influences négatives et des blocages persistants grâce à nos rituels de désenvoûtement. Retrouvez votre souveraineté et votre paix intérieure avec ERABA.')

@section('content')

    {{-- ========================
       page title 
    =========================== --}}
    <section class="page-title-layout1 page-title-light text-center bg-overlay">
      <div class="bg-img"><img width="628" height="471" loading="lazy" decoding="async" src="{{ asset('assets/images/page-titles/7.webp') }}" alt="Lumière perçant l'obscurité, symbole de libération spirituelle" title="Lumière perçant l'obscurité, symbole de libération spirituelle"></div>
      <div class="container">
        <div class="row">
          <div class="col-12 col-xl-6 offset-xl-3">
            <h1 class="pagetitle-heading">Désenvoûtement & Libération Spirituelle</h1>
            <p class="pagetitle-desc">Briser les chaînes invisibles et retrouver votre souveraineté. Un rituel de haute protection pour vous libérer des influences néfastes et des blocages qui ne vous appartiennent pas.</p>
            <nav aria-label="Fil d\'Ariane">
              <ol class="breadcrumb d-flex align-items-center justify-content-center mt-90 mb-0">
                <li class="breadcrumb-item"><a href="{{ route('home') }}">Accueil</a></li>
                <li class="breadcrumb-item"><a href="{{ route('enseignements.guidance') }}">Guidance Spirituelle</a></li>
                <li class="breadcrumb-item active" aria-current="page">Désenvoûtement</li>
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
              <h2 class="text-block-title">Restaurer Votre Harmonie Naturelle</h2>
              <p class="text-block-desc mb-20">Il arrive que notre chemin soit entravé par des énergies, des influences ou des intentions qui ne viennent pas de nous. Ces blocages peuvent se manifester par une série d'échecs, un mal-être profond ou une sensation d'être "coincé". Le désenvoûtement n'est pas un acte de magie agressive, mais un processus de nettoyage spirituel profond et de restauration de votre intégrité énergétique.</p>
              <p class="text-block-desc mb-20">Sous la conduite experte du Guide Edomahoussi, ce rituel puissant vise à dissoudre les liens toxiques, à neutraliser les énergies malveillantes et à vous replacer dans votre lumière et votre pouvoir originels. C'est un acte de libération pour retrouver votre souveraineté.</p>
              <div class="video-banner mb-50">
                <img width="840" height="629" src="{{ asset('assets/images/banners/15.webp') }}" alt="Symbole de protection spirituelle et de lumière" title="Symbole de protection spirituelle et de lumière" loading="lazy" decoding="async">
                <div class="cta-banner-wrapper">
                  <div class="cta-banner">
                    <h3 class="cta-title">"Là où la lumière entre, l'ombre ne peut subsister. Mon travail est d'ouvrir la porte à cette lumière pour que vous retrouviez votre plein pouvoir." - Edomahoussi</h3>
                  </div>
                </div>
              </div>
            </div>
            <div class="text-block">
              <h4 class="text-block-title">Les Bienfaits d'une Libération Complète</h4>
              <p class="text-block-desc mb-20">Le but de ce rituel est de vous rendre à vous-même, libre et en paix.</p>
            </div>
            <div class="accordion accordion-bordered mb-50" id="accordion1">
              <div class="accordion-item opened">
                <div class="accordion-header"><h3 class="accordion-heading"><button type="button" class="accordion-title" data-bs-toggle="collapse" data-bs-target="#collapse1" aria-expanded="true" aria-controls="collapse1">Retrouver sa Souveraineté Personnelle</button></h3></div>
                <div id="collapse1" class="collapse show" data-bs-parent="#accordion1"><div class="accordion-body"><p>Cessez de subir les événements et reprenez le contrôle de votre vie. Le rituel vous aide à vous réapproprier votre pouvoir de décision et votre libre arbitre.</p></div></div>
              </div>
              <div class="accordion-item">
                <div class="accordion-header"><h3 class="accordion-heading"><button type="button" class="accordion-title" data-bs-toggle="collapse" data-bs-target="#collapse2" aria-expanded="false" aria-controls="collapse2">Briser les Cycles d'Échecs et de Malchance</button></h3></div>
                <div id="collapse2" class="collapse" data-bs-parent="#accordion1"><div class="accordion-body"><p>Mettez fin aux schémas répétitifs négatifs dans votre vie professionnelle, amoureuse ou financière, qui ne sont pas de votre fait.</p></div></div>
              </div>
              <div class="accordion-item">
                <div class="accordion-header"><h3 class="accordion-heading"><button type="button" class="accordion-title" data-bs-toggle="collapse" data-bs-target="#collapse3" aria-expanded="false" aria-controls="collapse3">Restaurer la Paix Intérieure et le Sommeil</button></h3></div>
                <div id="collapse3" class="collapse" data-bs-parent="#accordion1"><div class="accordion-body"><p>Apaisez l'anxiété, le sentiment d'oppression et les troubles du sommeil souvent liés aux influences négatives, pour retrouver un esprit calme et serein.</p></div></div>
              </div>
              <div class="accordion-item">
                <div class="accordion-header"><h3 class="accordion-heading"><button type="button" class="accordion-title" data-bs-toggle="collapse" data-bs-target="#collapse4" aria-expanded="false" aria-controls="collapse4">Réouvrir le Chemin de la Prospérité</button></h3></div>
                <div id="collapse4" class="collapse" data-bs-parent="#accordion1"><div class="accordion-body"><p>En levant les blocages invisibles, vous permettez à nouveau à l'énergie d'abondance et de succès de circuler librement dans votre vie.</p></div></div>
              </div>
            </div>
            <div class="row">
              <div class="col-sm-12 col-md-12">
                <div class="text-block">
                  <h4 class="text-block-title">Le Déroulement d'un Rituel de Libération</h4>
                  <p class="text-block-desc mb-20">Ce processus est mené avec la plus grande prudence et bienveillance.<br>1. <strong>Le Diagnostic :</strong> Une consultation approfondie est indispensable pour identifier la nature et l'origine du blocage.<br>2. <strong>Le Rituel de Libération :</strong> Une cérémonie puissante et spécifique est réalisée par le Guide pour couper les liens et neutraliser les énergies.<br>3. <strong>La Protection :</strong> Le rituel se termine par la mise en place d'un bouclier de protection spirituelle pour prévenir de futures influences.</p>
                </div>
              </div>
            </div>
            <div class="mt-50">
              <a href="{{ route('enseignements.guidance') }}#demande-guidance" class="btn btn-primary btn-xhight">
                <span>Demander un Diagnostic Confidentiel</span><i class="icon-arrow-right-up"></i>
              </a>
            </div>
          </div>
        </div>
      </div>
    </section>

@endsection