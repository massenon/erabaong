@extends('layouts.app')

@section('title', 'Politique de Confidentialité')
@section('description', 'Découvrez comment l\'ONG ERABA collecte, utilise et protège vos données personnelles. Votre vie privée est importante pour nous.')

@section('content')

    {{-- ========================
       page title 
    =========================== --}}
    <section class="page-title-layout1 page-title-light text-center bg-overlay">
      <div class="bg-img"><img width="1600" height="1200" loading="lazy" decoding="async" src="{{ asset('assets/images/page-titles/2.webp') }}" alt="Fond abstrait pour page légale" title="Fond abstrait pour page légale"></div>
      <div class="container">
        <div class="row">
          <div class="col-12 col-xl-6 offset-xl-3">
            <h1 class="pagetitle-heading">Politique de Confidentialité</h1>
            <nav aria-label="Fil d\'Ariane">
              <ol class="breadcrumb d-flex justify-content-center align-items-center mt-90 mb-0">
                <li class="breadcrumb-item"><a href="{{ route('home') }}">Accueil</a></li>
                <li class="breadcrumb-item active" aria-current="page">Politique de Confidentialité</li>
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
              <p class="text-block-desc">L'ONG ERABA s'engage à ce que la collecte et le traitement de vos données, effectués à partir du site eraba-ong.org, soient conformes au règlement général sur la protection des données (RGPD) et à la loi Informatique et Libertés.</p>
            </div>
            
            <div class="text-block">
              <h2 class="text-block-title">1. Collecte des données personnelles</h2>
              <p class="text-block-desc">Nous collectons les données que vous nous transmettez volontairement via nos formulaires, notamment :</p>
              <ul class="list-items list-items-layout2 list-unstyled">
                  <li>Formulaire "Devenir Initié" : nom, prénom, email, téléphone, votre quête et message.</li>
                  <li>Formulaire "Demande de Guidance" : nom, email, téléphone, type de service et message.</li>
                  <li>Formulaire "Organiser une Visite" : nom, email, téléphone, nombre de personnes, type et date de visite, message.</li>
                  <li>Formulaire "Faire un Don" : nom, prénom, email, montant.</li>
              </ul>
            </div>

            <div class="text-block">
              <h3 class="text-block-title">2. Utilisation de vos données</h3>
              <p class="text-block-desc">Vos données sont utilisées exclusivement pour :</p>
               <ul class="list-items list-items-layout2 list-unstyled">
                  <li>Répondre à vos demandes et vous recontacter.</li>
                  <li>Traiter et enregistrer administrativement vos dons.</li>
                  <li>Gérer l'organisation de votre visite.</li>
                  <li>Vous envoyer des communications relatives à l'ONG ERABA, si vous y avez consenti.</li>
              </ul>
            </div>

            <div class="text-block">
              <h4 class="text-block-title">3. Partage des données</h4>
              <p class="text-block-desc">Vos données personnelles ne sont jamais vendues ou partagées avec des tiers à des fins commerciales. Elles sont traitées en interne par les personnes habilitées de l'ONG.</p>
            </div>

            <div class="text-block">
              <h4 class="text-block-title">4. Vos droits</h4>
              <p class="text-block-desc">Conformément à la loi, vous disposez d’un droit d’accès, de rectification et de suppression de vos données personnelles. Pour exercer ce droit, vous pouvez nous contacter à l'adresse suivante : contact@erabaong.com.</p>
            </div>

             <div class="text-block">
              <h4 class="text-block-title">5. Cookies</h4>
              <p class="text-block-desc">Le site peut être amené à vous demander l’acceptation des cookies pour des besoins de statistiques et d'affichage. Un cookie est une information déposée sur votre disque dur par le serveur du site que vous visitez.</p>
            </div>

          </div>
        </div>
      </div>
    </section>

@endsection