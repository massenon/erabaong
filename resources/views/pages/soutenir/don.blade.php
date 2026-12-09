@extends('layouts.app')

@section('title', 'Faire un Don - Soutenez la Mission d\'ERABA')
@section('description', 'Soutenez la mission d\'ERABA. Faites un don sécurisé pour aider à préserver le Sanctuaire SOCLOGBO, transmettre les enseignements sacrés et soutenir notre communauté.')

@section('content')

    {{-- ========================
       page title 
    =========================== --}}
    <section class="page-title-layout1 page-title-light text-center bg-overlay">
        <div class="bg-img"><img width="628" height="471" loading="lazy" decoding="async" src="{{ asset('assets/images/page-titles/5.webp') }}" alt="Mains tenant avec soin une jeune plante symbolisant le don et la croissance" title="Mains tenant avec soin une jeune plante symbolisant le don et la croissance"></div>
        <div class="container">
          <div class="row">
            <div class="col-12 col-xl-6 offset-xl-3">
              <h1 class="pagetitle-heading">Votre Don, une Bénédiction pour l'Avenir</h1>
              <p class="pagetitle-desc">Chaque contribution, petite ou grande, est une pierre ajoutée à l'édifice d'ERABA. Elle nous permet de préserver notre héritage sacré et de continuer à guider ceux qui cherchent la lumière.</p>
              <nav aria-label="Fil d\'Ariane">
                <ol class="breadcrumb d-flex justify-content-center align-items-center mt-90 mb-0">
                  <li class="breadcrumb-item"><a href="{{ route('home') }}">Accueil</a></li>
                  <li class="breadcrumb-item"><a href="#">Nous Soutenir</a></li>
                  <li class="breadcrumb-item active" aria-current="page">Faire un Don</li>
                </ol>
              </nav>
            </div>
          </div>
        </div>
    </section>

    {{-- ==========================
        contact layout 2 - Transformé en page de don
    =========================== --}}
    <section class="contact-layout2 bg-overlay bg-overlay-primary-200-gradient pb-0">
      <div class="bg-img"><img width="1280" height="960" loading="lazy" decoding="async" src="{{ asset('assets/images/backgrounds/4.webp') }}" alt="bg" title="bg"></div>
      <div class="container">
        <div class="row">
          <div class="col-sm-12 col-md-12 col-lg-7 col-xl-7 order-2 order-lg-1">
            <div class="contact-panel">
              
              @if(session('success'))
                <div class="alert alert-success" role="alert">{{ session('success') }}</div>
              @endif
              @if($errors->any())
                  <div class="alert alert-danger" role="alert">Veuillez corriger les erreurs dans le formulaire.</div>
              @endif

              <form class="contact-panel-form" method="POST" action="{{ route('soutenir.donations.store') }}">
                <x-honeypot />
                @csrf
                <h2 class="contact-panel-title">Faites Votre Don</h2>
                <p class="contact-panel-desc mb-30">Choisissez votre montant et remplissez vos informations. Le processus est simple, rapide et 100% sécurisé.</p>
                
                <input type="hidden" name="amount" id="final-amount" value="50">

                <div class="row">
                  <div class="col-12"><div class="form-group mb-20"><label>Je souhaite donner :</label><div class="d-flex flex-wrap checkbox-controls"><div class="custom-control custom-radio mb-20 mr-20"><input type="radio" class="custom-control-input" name="amount-radio" id="amount1" value="20"><label class="custom-control-label" for="amount1">20 €</label></div><div class="custom-control custom-radio mb-20 mr-20"><input type="radio" class="custom-control-input" name="amount-radio" id="amount2" value="50" checked><label class="custom-control-label" for="amount2">50 €</label></div><div class="custom-control custom-radio mb-20 mr-20"><input type="radio" class="custom-control-input" name="amount-radio" id="amount3" value="100"><label class="custom-control-label" for="amount3">100 €</label></div><div class="custom-control custom-radio mb-20"><input type="radio" class="custom-control-input" name="amount-radio" id="amount4" value="custom"><label class="custom-control-label" for="amount4">Autre</label></div></div></div></div>
                  <div class="col-12"><div class="form-group" id="custom-amount-group" style="display: none;"><input type="number" class="form-control" placeholder="Entrez votre montant" id="custom-amount" aria-label="Montant du don personnalisé" min="1"></div>@error('amount')<span class="text-danger d-block mt-1">{{$message}}</span>@enderror</div>
                  
                  <div class="col-sm-6"><div class="form-group"><label for="first_name">Prénom</label><input type="text" class="form-control" placeholder="Votre prénom" id="first_name" name="first_name" value="{{ old('first_name') }}" required>@error('first_name')<span class="text-danger d-block mt-1">{{$message}}</span>@enderror</div></div>
                  <div class="col-sm-6"><div class="form-group"><label for="last_name">Nom</label><input type="text" class="form-control" placeholder="Votre nom" id="last_name" name="last_name" value="{{ old('last_name') }}" required>@error('last_name')<span class="text-danger d-block mt-1">{{$message}}</span>@enderror</div></div>
                  <div class="col-12"><div class="form-group"><label for="email">Email (pour le reçu)</label><input type="email" class="form-control" placeholder="Votre adresse email" id="email" name="email" value="{{ old('email') }}" required>@error('email')<span class="text-danger d-block mt-1">{{$message}}</span>@enderror</div></div>
                  
                  <div class="col-12"><div class="form-group mb-20"><label>Méthode de paiement :</label><div class="d-flex flex-wrap checkbox-controls"><div class="custom-control custom-radio mb-20 mr-20"><input type="radio" class="custom-control-input" name="payment_method" id="payment1" value="Carte Bancaire" @if(old('payment_method', 'Carte Bancaire') == 'Carte Bancaire') checked @endif><label class="custom-control-label" for="payment1">Carte Bancaire</label></div><div class="custom-control custom-radio mb-20"><input type="radio" class="custom-control-input" name="payment_method" id="payment2" value="PayPal" @if(old('payment_method') == 'PayPal') checked @endif><label class="custom-control-label" for="payment2">PayPal</label></div></div></div>@error('payment_method')<span class="text-danger d-block mt-1">{{$message}}</span>@enderror</div>
                  
                  <div class="col-12">
                    <button type="submit" class="btn btn-primary-200 btn-block btn-xhight mt-10"><span>Valider mon Don de <span id="amount-display">50</span>€</span> <i class="icon-arrow-right-up"></i></button>
                    <div class="text-center mt-20">
                      <p class="text-white-50 mb-10">Paiement 100% sécurisé</p>
                      <i class="fab fa-cc-visa fa-2x mr-10"></i>
                      <i class="fab fa-cc-mastercard fa-2x mr-10"></i>
                      <i class="fab fa-cc-paypal fa-2x"></i>
                    </div>
                  </div>
                </div>
              </form>
            </div>
          </div>
          <div class="col-sm-12 col-md-12 col-lg-5 col-xl-5 order-1 order-lg-2">
            <div class="heading-layout2 heading-light mb-50">
              <h2 class="heading-title">Votre Don a un Impact Direct et Puissant.</h2>
              <p class="heading-desc fw-600">Grâce à votre générosité, nous pouvons continuer à faire vivre cet héritage unique et à guider ceux qui en ont besoin. Votre soutien est la source qui alimente notre mission.</p>
            </div>
            <div class="offset-xl-2">
              <ul class="contact-list list-unstyled">
                <li><i class="fas fa-landmark color-secondary"></i><div><span class="color-secondary d-block">Préserver le Patrimoine</span><span>Entretien du Sanctuaire SOCLOGBO.</span></div></li>
                <li><i class="fas fa-book-open color-secondary"></i><div><span class="color-secondary d-block">Transmettre la Connaissance</span><span>Création de supports et organisation de séminaires.</span></div></li>
                <li><i class="fas fa-users color-secondary"></i><div><span class="color-secondary d-block">Soutenir la Communauté</span><span>Accueil des visiteurs et organisation des rituels.</span></div></li>
              </ul>
            </div>
          </div>
        </div>
      </div>
      <div class="section-secondary bg-white">
        <div class="container">
          <div class="row">
            <div class="col-sm-12 col-md-12 col-lg-5 col-xl-5 offset-lg-7 offset-xl-7">
              <div class="contact-cta d-flex">
                <div class="contact-avatar d-flex">
                  <img width="50" height="50" src="{{ asset('assets/images/testimonials/thumbs/5.webp') }}" class="rounded-circle" alt="Guide Edomahoussi" title="Guide Edomahoussi" loading="lazy" decoding="async">
                  <div class="phone-icon"><i class="fas fa-heart"></i></div>
                </div>
                <div class="contact-text">
                  <p class="fw-600 mb-10">Au nom de toute la communauté ERABA et des esprits qui nous guident, nous vous remercions infiniment pour votre soutien.</p>
                  <a href="{{ route('a-propos.temoignages') }}" class="btn btn-primary btn-link"><span>Voir les Paroles d'Initiés</span><i class="icon-arrow-right-up"></i></a>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>
@endsection

@push('scripts')
<script nonce="{{ $cspNonce ?? '' }}">
    // Script pour afficher le champ de montant personnalisé et mettre à jour le bouton
    document.addEventListener('DOMContentLoaded', function () {
        const amountRadios = document.querySelectorAll('input[name="amount-radio"]');
        const customAmountInput = document.getElementById('custom-amount');
        const customAmountGroup = document.getElementById('custom-amount-group');
        const amountDisplaySpan = document.getElementById('amount-display');
        const finalAmountInput = document.getElementById('final-amount');

        function updateButtonText() {
            let amount = '50'; // Default value
            const selectedRadio = document.querySelector('input[name="amount-radio"]:checked');
            if (selectedRadio.value === 'custom') {
                amount = customAmountInput.value || '0';
            } else {
                amount = selectedRadio.value;
            }
            amountDisplaySpan.textContent = amount;
            finalAmountInput.value = amount; // Met à jour le champ caché qui sera envoyé
        }

        amountRadios.forEach((elem) => {
            elem.addEventListener("change", function(event) {
                if (event.target.value === "custom") {
                    customAmountGroup.style.display = 'block';
                    customAmountInput.focus();
                } else {
                    customAmountGroup.style.display = 'none';
                }
                updateButtonText();
            });
        });

        customAmountInput.addEventListener('input', updateButtonText);
        
        // Appel initial pour s'assurer que le texte du bouton est correct au chargement
        updateButtonText();
    });
</script>
@endpush