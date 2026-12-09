@extends('layouts.app')

@section('title', 'Mentions Légales')
@section('description', 'Consultez les mentions légales de l\'ONG ERABA. Informations sur l\'éditeur du site, l\'hébergement, la propriété intellectuelle et nos coordonnées.')

@section('content')

    {{-- ========================
       page title 
    =========================== --}}
    <section class="page-title-layout1 page-title-light text-center bg-overlay">
      <div class="bg-img"><img width="1600" height="1200" loading="lazy" decoding="async" src="{{ asset('assets/images/page-titles/1.webp') }}" alt="Fond abstrait pour page légale" title="Fond abstrait pour page légale"></div>
      <div class="container">
        <div class="row">
          <div class="col-12 col-xl-6 offset-xl-3">
            <h1 class="pagetitle-heading">Mentions Légales</h1>
            <nav aria-label="Fil d\'Ariane">
              <ol class="breadcrumb d-flex justify-content-center align-items-center mt-90 mb-0">
                <li class="breadcrumb-item"><a href="{{ route('home') }}">Accueil</a></li>
                <li class="breadcrumb-item active" aria-current="page">Mentions Légales</li>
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
          <div class="col-sm-12 col-md-12 col-lg-10 offset-lg-1">
            <div class="text-block">
              <p class="text-block-desc">Conformément aux dispositions pour la Confiance dans l’économie numérique, il est porté à la connaissance des utilisateurs et visiteurs du site ERABA les présentes mentions légales.</p>
            </div>
            
            <div class="text-block">
              <h2 class="text-block-title">1. Informations sur l'éditeur du site</h2>
              <p class="text-block-desc">
                <strong>Dénomination sociale :</strong> Organisation Non Gouvernementale ERABA<br>
                <strong>Siège social :</strong> Doudoua, Zone Nago, Bénin<br>
                <strong>Numéro de téléphone :</strong> +229 01 96 72 08 74<br>
                <strong>Adresse e-mail :</strong> contact@erabaong.com<br>
                <strong>Directeur de la publication :</strong> Le Guide Spirituel Edomahoussi
              </p>
            </div>

            <div class="text-block">
              <h3 class="text-block-title">2. Hébergement du site</h3>
              <p class="text-block-desc">
                Le site ERABA est hébergé par :<br>
                <strong>Nom de l'hébergeur :</strong> TRUEHOST<br>
              </p>
            </div>

            <div class="text-block">
              <h4 class="text-block-title">3. Propriété Intellectuelle</h4>
              <p class="text-block-desc">L'ensemble de ce site (contenus, textes, images, vidéos, logos) constitue une œuvre protégée par la législation en vigueur sur le droit d'auteur et la propriété intellectuelle. Sauf autorisation écrite de l'ONG ERABA, toute reproduction, représentation, modification ou adaptation de tout ou partie du site et de ses éléments est formellement interdite.</p>
            </div>

            <div class="text-block">
              <h4 class="text-block-title">4. Limitation de responsabilité</h4>
              <p class="text-block-desc">Les informations contenues sur ce site sont aussi précises que possible et le site est périodiquement remis à jour, mais peut toutefois contenir des inexactitudes, des omissions ou des lacunes. Si vous constatez une lacune, erreur ou ce qui parait être un dysfonctionnement, merci de bien vouloir le signaler par email à contact@erabaong.com.</p>
            </div>

          </div>
        </div>
      </div>
    </section>

@endsection