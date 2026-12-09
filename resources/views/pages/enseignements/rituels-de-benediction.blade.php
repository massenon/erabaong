@extends('layouts.app')

@section('title', 'Rituels d\'Abondance & de Bénédiction')
@section('description', 'Attirez l\'abondance, la protection et la longévité grâce à nos rituels de bénédiction. Utilisant les noix sacrées du palmier de SOCLOGBO, ces cérémonies consacrent vos projets et protègent vos proches.')

@section('content')

    {{-- ========================
       page title 
    =========================== --}}
    <section class="page-title-layout1 page-title-light text-center bg-overlay">
      <div class="bg-img"><img width="628" height="471" loading="lazy" decoding="async" src="{{ asset('assets/images/page-titles/7.webp') }}" alt="Le palmier sacré de SOCLOGBO, source d'abondance et de bénédictions" title="Le palmier sacré de SOCLOGBO, source d'abondance et de bénédictions"></div>
      <div class="container">
        <div class="row">
          <div class="col-12 col-xl-6 offset-xl-3">
            <h1 class="pagetitle-heading">Rituels d'Abondance & de Bénédiction</h1>
            <p class="pagetitle-desc">Activez la protection, la prospérité et la longévité dans votre vie. Un rituel sacré qui utilise le pouvoir unique des noix du palmier de SOCLOGBO pour attirer les grâces divines sur vous et vos projets.</p>
            <div class="d-flex flex-wrap align-items-center justify-content-center">
              <a href="{{ route('enseignements.guidance') }}#demande-guidance" class="btn btn-white-style2 mb-10 mr-30"><span>Demander un Rituel</span><i class="icon-arrow-right-up"></i></a>
              <a href="{{ route('soutenir.visite') }}" class="btn btn-white btn-outlined mb-10 mx-3">
                <span>  Visiter le Sanctuaire </span>
              </a>
            </div>
            <nav aria-label="Fil d\'Ariane">
              <ol class="breadcrumb d-flex align-items-center justify-content-center mt-90 mb-0">
                <li class="breadcrumb-item"><a href="{{ route('home') }}">Accueil</a></li>
                <li class="breadcrumb-item"><a href="{{ route('enseignements.guidance') }}">Guidance Spirituelle</a></li>
                <li class="breadcrumb-item active" aria-current="page">Rituels de Bénédiction</li>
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
              <h2 class="text-block-title">Activer les Forces Positives avec le Palmier Sacré</h2>
              <p class="text-block-desc mb-20">Contrairement aux rituels de purification qui visent à enlever le négatif, les rituels de bénédiction sont conçus pour activement attirer et consacrer le positif dans votre vie. Leur pouvoir émane de l'élément le plus sacré du Sanctuaire SOCLOGBO : le palmier à huile qui pousse miraculeusement sur la roche.</p>
              <p class="text-block-desc mb-20">La tradition ancestrale dit qu'une seule noix de ce palmier, utilisée dans un rituel spécifique, est une source immense de bénédiction, de protection, d'abondance et de longévité. Ce rituel est un acte puissant pour aligner votre destinée avec les forces de la réussite et du bonheur.</p>
              <div class="video-banner mb-50">
                <img width="840" height="629" src="{{ asset('assets/images/banners/14.webp') }}" alt="Noix du palmier sacré dans des mains bienveillantes" title="Noix du palmier sacré dans des mains bienveillantes" loading="lazy" decoding="async">
                <div class="cta-banner-wrapper">
                  <div class="cta-banner">
                    <h3 class="cta-title">"La nature offre ses trésors à ceux qui savent demander. La noix de ce palmier est la clé qui ouvre les portes de l'abondance." - Edomahoussi</h3>
                  </div>
                </div>
              </div>
            </div>
            <div class="text-block">
              <h4 class="text-block-title">Les Bienfaits d'une Bénédiction Activée</h4>
              <p class="text-block-desc mb-20">En réalisant ce rituel, vous invitez activement des énergies bénéfiques à œuvrer pour vous.</p>
            </div>
            <div class="accordion accordion-bordered mb-50" id="accordion1">
              <div class="accordion-item opened">
                <div class="accordion-header"><h3 class="accordion-heading"><button type="button" class="accordion-title" data-bs-toggle="collapse" data-bs-target="#collapse1" aria-expanded="true" aria-controls="collapse1">Attirer l'Abondance et la Prospérité</button></h3></div>
                <div id="collapse1" class="collapse show" data-bs-parent="#accordion1"><div class="accordion-body"><p>Que ce soit pour votre entreprise, votre carrière ou vos finances, le rituel vise à lever les obstacles à la prospérité et à attirer les opportunités de succès matériel et financier.</p></div></div>
              </div>
              <div class="accordion-item">
                <div class="accordion-header"><h3 class="accordion-heading"><button type="button" class="accordion-title" data-bs-toggle="collapse" data-bs-target="#collapse2" aria-expanded="false" aria-controls="collapse2">Protection Divine pour Vous et vos Proches</button></h3></div>
                <div id="collapse2" class="collapse" data-bs-parent="#accordion1"><div class="accordion-body"><p>Le rituel crée un puissant bouclier de protection spirituelle autour de vous, de votre famille ou de votre foyer, vous préservant des énergies négatives, de la jalousie et des dangers invisibles.</p></div></div>
              </div>
              <div class="accordion-item">
                <div class="accordion-header"><h3 class="accordion-heading"><button type="button" class="accordion-title" data-bs-toggle="collapse" data-bs-target="#collapse3" aria-expanded="false" aria-controls="collapse3">Favoriser la Longévité et la Vitalité</button></h3></div>
                <div id="collapse3" class="collapse" data-bs-parent="#accordion1"><div class="accordion-body"><p>La bénédiction du palmier sacré est réputée pour renforcer l'énergie vitale, favoriser une bonne santé et contribuer à une vie longue et épanouie.</p></div></div>
              </div>
            </div>
            <div class="row">
              <div class="col-sm-12 col-md-12">
                <div class="text-block">
                  <h4 class="text-block-title">Le Déroulement d'un Rituel Sacré</h4>
                  <p class="text-block-desc mb-20">Chaque rituel est unique et adapté à votre intention.<br>1. <strong>Définition de l'Intention :</strong> Un entretien pour clarifier précisément ce que vous souhaitez bénir ou attirer.<br>2. <strong>Préparation des Offrandes :</strong> Des offrandes spécifiques sont préparées pour honorer les esprits et la divinité.<br>3. <strong>Le Rituel Guidé :</strong> Le cœur de la cérémonie, où la noix sacrée est utilisée avec des prières et des incantations pour focaliser l'énergie sur votre demande.</p>
                </div>
              </div>
            </div>
            <div class="mt-50">
              <a href="{{ route('enseignements.guidance') }}#demande-guidance" class="btn btn-primary btn-xhight">
                <span>Demander votre Rituel de Bénédiction</span><i class="icon-arrow-right-up"></i>
              </a>
            </div>
          </div>
        </div>
      </div>
    </section>

@endsection