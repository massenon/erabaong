@extends('layouts.app')

@section('title', 'Créer son Paradis sur Terre - La Méthode ERABA')
@section('description', 'Apprenez à créer votre propre paradis sur Terre avec la méthode d\'ERABA. Manifestez l\'amour, le bonheur et l\'abondance en appliquant nos enseignements sacrés.')

@section('content')

    {{-- ========================
       page title 
    =========================== --}}
    <section class="page-title-layout1 page-title-light text-center bg-overlay">
      <div class="bg-img"><img width="628" height="471" loading="lazy" decoding="async" src="{{ asset('assets/images/page-titles/7.webp') }}" alt="Personne épanouie contemplant un paysage paradisiaque" title="Personne épanouie contemplant un paysage paradisiaque"></div>
      <div class="container">
        <div class="row">
          <div class="col-12 col-xl-6 offset-xl-3">
            <h1 class="pagetitle-heading">Créer son Paradis sur Terre</h1>
            <p class="pagetitle-desc">La Méthode d'ERABA pour Manifester l'Amour, le Bonheur et l'Abondance. Découvrez que vous n'êtes pas voué à l'échec, mais destiné au succès et à la plénitude.</p>
            <div class="d-flex flex-wrap align-items-center justify-content-center">
              <a href="{{ route('enseignements.guidance') }}" class="btn btn-white-style2 mb-10 mr-30"><span>Commencer mon Chemin</span><i class="icon-arrow-right-up"></i></a>
              <a href="{{ route('soutenir.visite') }}" class="btn btn-white btn-outlined mb-10 mx-3">
                <span>  Visiter le Sanctuaire </span>
              </a>
            </div>
            <nav aria-label="Fil d\'Ariane">
              <ol class="breadcrumb d-flex align-items-center justify-content-center mt-90 mb-0">
                <li class="breadcrumb-item"><a href="{{ route('home') }}">Accueil</a></li>
                <li class="breadcrumb-item"><a href="{{ route('enseignements.principes') }}">Nos Enseignements</a></li>
                <li class="breadcrumb-item active" aria-current="page">Créer son Paradis sur Terre</li>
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
              <h2 class="text-block-title">Vous êtes le Créateur de Votre Réalité</h2>
              <p class="text-block-desc mb-20">L'enseignement le plus fondamental d'ERABA est que nul n'est voué à l'échec. La souffrance, le manque et le malheur ne sont pas des fatalités, mais souvent le résultat d'une méconnaissance des lois qui gouvernent la vie. "Créer son paradis" n'est pas une pensée magique, mais une discipline spirituelle et une méthode pratique.</p>
              <p class="text-block-desc mb-20">Il s'agit d'aligner consciemment vos pensées, vos émotions et vos actions avec les principes divins pour que votre réalité extérieure devienne le reflet de votre royaume intérieur : un royaume d'amour, de bonheur et d'abondance.</p>
              <div class="video-banner mb-50">
                <img width="840" height="629" src="{{ asset('assets/images/banners/14.webp') }}" alt="Un coeur lumineux symbolisant le paradis intérieur" title="Un coeur lumineux symbolisant le paradis intérieur" loading="lazy" decoding="async">
                <div class="cta-banner-wrapper">
                  <div class="cta-banner">
                    <h3 class="cta-title">"Votre paradis se trouve dans votre coeur et sans les enseignements de ERABA vous ne pouvez jamais créer ce paradis."</h3>
                  </div>
                </div>
              </div>
            </div>
            <div class="text-block">
              <h4 class="text-block-title">La Méthode en 3 Étapes Clés</h4>
              <p class="text-block-desc mb-20">Le cheminement proposé par ERABA est un processus logique et structuré.</p>
            </div>
            <div class="accordion accordion-bordered mb-50" id="accordion1">
              <div class="accordion-item opened">
                <div class="accordion-header"><h3 class="accordion-heading"><button type="button" class="accordion-title" data-bs-toggle="collapse" data-bs-target="#collapse1" aria-expanded="true" aria-controls="collapse1">1. La Connaissance : Comprendre les Règles du Jeu</button></h3></div>
                <div id="collapse1" class="collapse show" data-bs-parent="#accordion1"><div class="accordion-body"><p>On ne peut pas gagner à un jeu dont on ne connaît pas les règles. La première étape est d'étudier et de comprendre les <a href="{{ route('enseignements.les-16-principes') }}">16 Principes de Mahou</a>. Ils sont la carte et la boussole de votre voyage.</p></div></div>
              </div>
              <div class="accordion-item">
                <div class="accordion-header"><h3 class="accordion-heading"><button type="button" class="accordion-title" data-bs-toggle="collapse" data-bs-target="#collapse2" aria-expanded="false" aria-controls="collapse2">2. La Purification : Nettoyer le Terrain</button></h3></div>
                <div id="collapse2" class="collapse" data-bs-parent="#accordion1"><div class="accordion-body"><p>On ne peut pas semer de belles graines sur un terrain pollué. La deuxième étape consiste à vous libérer des blocages, des énergies négatives et des fardeaux du passé grâce aux rituels de <a href="{{ route('enseignements.bain-de-purification') }}">purification</a> et de <a href="{{ route('enseignements.desenvoutement') }}">libération</a>.</p></div></div>
              </div>
              <div class="accordion-item">
                <div class="accordion-header"><h3 class="accordion-heading"><button type="button" class="accordion-title" data-bs-toggle="collapse" data-bs-target="#collapse3" aria-expanded="false" aria-controls="collapse3">3. L'Action Alignée : Manifester Consciemment</button></h3></div>
                <div id="collapse3" class="collapse" data-bs-parent="#accordion1"><div class="accordion-body"><p>Une fois le terrain propre et les règles connues, vous apprenez à agir de manière alignée. Chaque décision, chaque parole devient une graine de bonheur, d'amour et de prospérité, attirant les bénédictions grâce aux <a href="{{ route('enseignements.rituels-de-benediction') }}">rituels consacrés</a>.</p></div></div>
              </div>
            </div>
            <div class="row">
              <div class="col-sm-12 col-md-6">
                <div class="text-block">
                  <h4 class="text-block-title">Le Royaume d'Amour, de Bonheur et d'Abondance</h4>
                  <p class="text-block-desc mb-20">C'est le résultat concret de ce cheminement : des relations harmonieuses, une paix intérieure inébranlable, une santé florissante et une prospérité matérielle qui vous permet de vivre dignement et de réaliser vos projets.</p>
                  <h5 class="text-block-title">Comment puis-je devenir un initié ?</h5>
                  <p class="text-block-desc mb-20">Le chemin commence par un premier pas sincère. Vous pouvez remplir le formulaire sur notre page <a href="{{ route('soutenir.initie') }}">"Devenir Initié"</a>. Un guide vous contactera pour un entretien confidentiel afin de comprendre votre démarche et vous orienter.</p>
                </div>
              </div>
              <div class="col-sm-12 col-md-6">
                <img width="400" height="450" src="{{ asset('assets/images/banners/18.webp') }}" alt="Famille heureuse et épanouie, symbole du paradis créé" class="rounded-1 w-100" title="Famille heureuse et épanouie, symbole du paradis créé" loading="lazy" decoding="async">
              </div>
            </div>
            <div class="mt-50">
              <a href="{{ route('enseignements.guidance') }}" class="btn btn-primary btn-xhight">
                <span>Commencez à Bâtir Votre Paradis Aujourd'hui</span><i class="icon-arrow-right-up"></i>
              </a>
            </div>
          </div>
        </div>
      </div>
    </section>

@endsection