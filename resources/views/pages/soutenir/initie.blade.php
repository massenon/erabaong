@extends('layouts.app')

@section('title', 'Devenir Initié - Rejoindre la Communauté ERABA')
@section('description', 'Entamez votre cheminement spirituel et devenez un initié d\'ERABA. Découvrez les étapes pour rejoindre notre communauté, recevoir les enseignements et créer votre paradis sur Terre.')

@include('layouts.partials.jq-assets')

@section('content')

    <!-- ========================
       page title 
    =========================== -->
    <section class="page-title-layout1 page-title-light text-center bg-overlay">
      <div class="bg-img"><img width="1280" height="960" loading="lazy" decoding="async" src="{{ asset('assets/images/page-titles/11.webp') }}" alt="Une porte s'ouvrant sur un chemin lumineux" title="Une porte s'ouvrant sur un chemin lumineux"></div>
      <div class="container">
        <div class="row">
          <div class="col-12 col-xl-6 offset-xl-3">
            <h1 class="pagetitle-heading">Devenir Initié</h1>
            <p class="pagetitle-desc">Rejoindre ERABA, ce n'est pas adhérer à un dogme, c'est choisir de marcher sur un chemin de connaissance de soi, de vérité et d'abondance. C'est faire le premier pas pour créer votre paradis sur Terre.</p>
            <nav aria-label="Fil d\'Ariane">
              <ol class="breadcrumb d-flex align-items-center justify-content-center mt-90 mb-0">
                <li class="breadcrumb-item"><a href="{{ route('home') }}">Accueil</a></li>
                <li class="breadcrumb-item active" aria-current="page">Devenir Initié</li>
              </ol>
            </nav>
          </div><!-- /.col-xl-6 -->
        </div><!-- /.row -->
      </div><!-- /.container -->
    </section><!-- /.page-title -->

    <section>
      <div class="container">
        <div class="row">
          <div class="col-sm-12 col-md-12 col-lg-4">
            <div class="sidebar has-marign-end sticky-top mb-50">
              <div class="widget widget-banner bg-overlay bg-overlay-primary overflow-hidden rounded-1">
                <div class="bg-img"><img width="548" height="599" loading="lazy" decoding="async" src="{{ asset('assets/images/banners/4.webp') }}" alt="Le Guide Edomahoussi vous accueille" title="Le Guide Edomahoussi vous accueille"></div>
                <div class="widget-content">
                  <h2 class="widget-title">Le Chemin est Ouvert à Tous</h2>
                  <p class="widget-desc">Quelle que soit votre histoire, votre origine ou vos croyances, si votre cœur cherche sincèrement la vérité, vous êtes le bienvenu.</p>
                  <ul class="contact-list list-unstyled">
                    <li><h3 class="text-white mt-20 hs-5">Quelques questions fréquentes :</h3></li>
                    <li><strong>Est-ce pour moi ?</strong> Si vous aspirez à plus de bonheur, de succès et de paix, la réponse est oui.</li>
                    <li><strong>Y a-t-il des obligations ?</strong> La seule obligation est l'engagement envers vous-même et le respect des principes de vie.</li>
                    <li><strong>Comment commencer ?</strong> Simplement en faisant le premier pas. Remplissez ce formulaire et un guide vous contactera.</li>
                  </ul>
                  <a href="{{ route('contact') }}" class="btn btn-white-style2 mt-30 btn-block"><span>Poser une autre question</span><i class="icon-arrow-right-up"></i></a>
                </div><!-- /.widget-content -->
              </div><!-- /.widget-banner -->
            </div><!-- /.sidebar -->
          </div><!-- /.col-lg-4 -->
          <div class="col-sm-12 col-md-12 col-lg-8">
            <div class="contact-panel">

              @if(session('success'))
                <div class="alert alert-success" role="alert">
                  {{ session('success') }}
                </div>
              @endif

              @if(session('error'))
                <div class="alert alert-danger" role="alert">
                  {{ session('error') }}
                </div>
              @endif

              @if ($errors->any())
                  <div class="alert alert-danger" role="alert">
                      <p class="fw-bold">Certains champs contiennent des erreurs. Veuillez vérifier le formulaire.</p>
                  </div>
              @endif


              <form class="contact-panel-form" method="POST" action="{{ route('soutenir.initie.store') }}">
                <x-honeypot />
                @csrf

                <h4 class="contact-panel-title">Faire le Premier Pas</h4>
                <p class="contact-panel-desc mb-30">Veuillez remplir ce formulaire avec sincérité. Il nous aidera à mieux comprendre votre quête et à vous orienter. Un guide vous contactera personnellement pour un premier échange, sans engagement. Ou appelez-nous au <a href="tel:0022996720874" class="fw-600 underlined-text-primary">+229 96 72 08 74</a>.
                </p>
                <div class="row">
                  <div class="col-sm-6">
                    <div class="form-group"><label for="first_name">Prénom</label>
                        <input type="text" class="form-control" placeholder="Votre prénom" id="first_name" name="first_name" value="{{ old('first_name') }}" required>
                        @error('first_name')<span class="text-danger mt-1 d-block">{{ $message }}</span>@enderror
                    </div>
                  </div>
                  <div class="col-sm-6">
                    <div class="form-group"><label for="last_name">Nom</label>
                        <input type="text" class="form-control" placeholder="Votre nom" id="last_name" name="last_name" value="{{ old('last_name') }}">
                        @error('last_name')<span class="text-danger mt-1 d-block">{{ $message }}</span>@enderror
                    </div>
                  </div>
                  <div class="col-sm-6">
                    <div class="form-group"><label for="email">Email</label>
                        <input type="email" class="form-control" placeholder="Votre email" id="email" name="email" value="{{ old('email') }}" required>
                        @error('email')<span class="text-danger mt-1 d-block">{{ $message }}</span>@enderror
                    </div>
                  </div>
                  <div class="col-sm-6">
                    <div class="form-group"><label for="phone">Téléphone</label>
                        <input type="text" class="form-control" placeholder="Votre numéro de téléphone" id="phone" name="phone" value="{{ old('phone') }}" required>
                        @error('phone')<span class="text-danger mt-1 d-block">{{ $message }}</span>@enderror
                    </div>
                  </div>
                  <div class="col-sm-12">
                    <div class="form-group">
                      <label for="quest">Quel est votre besoin ou votre quête principale ?</label>
                      <select id="quest" name="quest" class="form-control">
                        <option value="Guidance" @if(old('quest') == 'Guidance') selected @endif>Guidance et Orientation</option>
                        <option value="Guérison" @if(old('quest') == 'Guérison') selected @endif>Guérison (spirituelle, émotionnelle)</option>
                        <option value="Connaissance" @if(old('quest') == 'Connaissance') selected @endif>Connaissance et Enseignements</option>
                        <option value="Prospérité" @if(old('quest') == 'Prospérité') selected @endif>Prospérité et Abondance</option>
                        <option value="Protection" @if(old('quest') == 'Protection') selected @endif>Protection</option>
                        <option value="Communauté" @if(old('quest') == 'Communauté') selected @endif>Rejoindre une communauté spirituelle</option>
                        <option value="Autre" @if(old('quest') == 'Autre') selected @endif>Autre (à préciser dans le message)</option>
                      </select>
                      @error('quest')<span class="text-danger mt-1 d-block">{{ $message }}</span>@enderror
                    </div>
                  </div>
                  <div class="col-12">
                    <div class="form-group">
                      <label for="message">Votre Message</label>
                      <textarea class="form-control" placeholder="En quelques mots, parlez-nous de vous et de ce qui vous amène ici..." id="message" name="message">{{ old('message') }}</textarea>
                       @error('message')<span class="text-danger mt-1 d-block">{{ $message }}</span>@enderror
                    </div>
                  </div>
                  <div class="col-12">
                    <button type="submit" class="btn btn-primary-200 btn-block btn-xhight mt-10"><span>Envoyer ma Demande</span> <i class="icon-arrow-right-up"></i></button>
                    <p class="fw-bold mt-30 mb-0">En soumettant votre demande, vous acceptez qu'un guide d'ERABA vous contacte pour un entretien confidentiel, et que vos données soient utilisées dans le respect de notre politique de confidentialité.</p>
                  </div>
                </div>
              </form>
            </div>
          </div>
        </div>
      </div>
    </section>

@endsection