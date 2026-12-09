@extends('layouts.app')

@section('title', 'Le Vodoun, Parole Vivante - La Philosophie d\'ERABA')
@section('description', 'Découvrez la véritable philosophie du Vodoun selon ERABA : une parole vivante, une connexion à la nature et une voie de sagesse pour atteindre le succès et créer son paradis.')

@section('content')

    {{-- ========================
       page title 
    =========================== --}}
   <section class="page-title-layout1 page-title-light text-center bg-overlay">
      <div class="bg-img"><img width="628" height="471" loading="lazy" decoding="async" src="{{ asset('assets/images/page-titles/7.webp') }}" alt="Feu sacré lors d'une cérémonie nocturne" title="Feu sacré lors d'une cérémonie nocturne"></div>
      <div class="container">
        <div class="row">
          <div class="col-12 col-xl-6 offset-xl-3">
            <h1 class="pagetitle-heading">Le Vodoun, Parole Vivante</h1>
            <p class="pagetitle-desc">Une Voie de Sagesse et de Pouvoir, au-delà des Clichés. Découvrez la source de nos enseignements, une philosophie profonde qui relie l'homme au divin, à la nature et à son propre pouvoir créateur.</p>
            <nav aria-label="Fil d\'Ariane">
              <ol class="breadcrumb d-flex align-items-center justify-content-center mt-90 mb-0">
                <li class="breadcrumb-item"><a href="{{ route('home') }}">Accueil</a></li>
                <li class="breadcrumb-item"><a href="{{ route('enseignements.principes') }}">Nos Enseignements</a></li>
                <li class="breadcrumb-item active" aria-current="page">Le Vodoun, Parole Vivante</li>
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
              <h2 class="text-block-title">La Source de Toute Connaissance</h2>
              <p class="text-block-desc mb-20">Pour ERABA, le Vodoun est sacré. Ce n'est pas un ensemble de superstitions, mais la source même de la connaissance universelle. Il contient la parole vivante du divin, les vérités qui ont été cachées ou déformées pendant des siècles. C'est une philosophie de vie complète qui explique les lois de l'univers et la place de l'homme en son sein.</p>
              <p class="text-block-desc mb-20">"Mahou Adimoula par son messager Edomahoussi a parlé et tout ce qu'il a dit est source de vie de toute l'humanité en général et de l'Afrique en particulier." Notre mission est de restaurer la noblesse et la vérité de cette voie ancestrale.</p>
              <div class="video-banner mb-50">
                <img width="840" height="630" src="{{ asset('assets/images/banners/16.webp') }}" alt="Symboles sacrés du Vodoun" title="Symboles sacrés du Vodoun" loading="lazy" decoding="async">
                <div class="cta-banner-wrapper">
                  <div class="cta-banner">
                    <h3 class="cta-title">Le Vodoun n'est pas une religion de peur, mais une science de la vie.</h3>
                  </div>
                </div>
              </div>
            </div>
            <div class="text-block">
              <h4 class="text-block-title">Les Vérités du Vodoun selon ERABA</h4>
              <p class="text-block-desc mb-20">Notre pratique repose sur des piliers fondamentaux de respect et de pouvoir personnel.</p>
            </div>
            <div class="accordion accordion-bordered mb-50" id="accordion1">
              <div class="accordion-item opened">
                <div class="accordion-header"><h3 class="accordion-heading"><button type="button" class="accordion-title" data-bs-toggle="collapse" data-bs-target="#collapse1" aria-expanded="true" aria-controls="collapse1">Une Connexion Profonde à la Nature</button></h3></div>
                <div id="collapse1" class="collapse show" data-bs-parent="#accordion1"><div class="accordion-body"><p>Le Vodoun reconnaît que chaque élément de la nature (eau, terre, feu, air) est vivant et possède une conscience. Apprendre à communiquer et à travailler en harmonie avec ces forces est essentiel.</p></div></div>
              </div>
              <div class="accordion-item">
                <div class="accordion-header"><h3 class="accordion-heading"><button type="button" class="accordion-title" data-bs-toggle="collapse" data-bs-target="#collapse2" aria-expanded="false" aria-controls="collapse2">Le Respect des Ancêtres</button></h3></div>
                <div id="collapse2" class="collapse" data-bs-parent="#accordion1"><div class="accordion-body"><p>Nous sommes le fruit de notre lignée. Les ancêtres sont des guides et des protecteurs. Honorer leur mémoire et solliciter leur sagesse est un pilier de notre pratique.</p></div></div>
              </div>
              <div class="accordion-item">
                <div class="accordion-header"><h3 class="accordion-heading"><button type="button" class="accordion-title" data-bs-toggle="collapse" data-bs-target="#collapse3" aria-expanded="false" aria-controls="collapse3">La Maîtrise de Soi et le Pouvoir Créateur</button></h3></div>
                <div id="collapse3" class="collapse" data-bs-parent="#accordion1"><div class="accordion-body"><p>Le Vodoun enseigne que vous êtes le créateur de votre réalité. Il vous donne les outils (prières, rituels, connaissance des principes) pour maîtriser vos pensées, vos émotions et vos actions afin de manifester la vie que vous désirez.</p></div></div>
              </div>
            </div>
            <div class="row">
              <div class="col-sm-12 col-md-6">
                <div class="text-block">
                  <h4 class="text-block-title">Ce que notre Vodoun N'EST PAS</h4>
                  <p class="text-block-desc mb-20">Il est crucial de dissiper les peurs et les clichés. La voie d'ERABA n'a rien à voir avec :</p>
                  <ul class="list-items list-items-layout2 list-unstyled">
                    <li>La magie noire ou les malédictions</li>
                    <li>Les poupées pour faire du mal à autrui</li>
                    <li>Les sacrifices sanglants ou les pactes</li>
                    <li>Une pratique visant à nuire ou à manipuler</li>
                  </ul>
                  <h5 class="text-block-title">Comment puis-je devenir un initié ?</h5>
                  <p class="text-block-desc mb-20">Le chemin commence par un premier pas sincère. Vous pouvez remplir le formulaire sur notre page <a href="{{ route('soutenir.initie') }}">"Devenir Initié"</a>. Un guide vous contactera pour un entretien confidentiel afin de comprendre votre démarche et vous orienter.</p>

                </div>
              </div>
              <div class="col-sm-12 col-md-6">
                <img width="400" height="450" src="{{ asset('assets/images/banners/18.webp') }}" alt="Symbole de lumière et de pureté spirituelle" class="rounded-1 w-100" title="Symbole de lumière et de pureté spirituelle" loading="lazy" decoding="async">
              </div>
            </div>
            <div class="mt-50">
              <a href="{{ route('soutenir.initie') }}" class="btn btn-primary btn-xhight">
                <span>Commencer votre Cheminement avec la Vraie Connaissance</span><i class="icon-arrow-right-up"></i>
              </a>
            </div>
          </div>
        </div>
      </div>
    </section>

@endsection