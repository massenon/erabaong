@extends('layouts.app')

@section('title', 'Guidance Spirituelle & Rituels Sacrés')
@section('description', 'Recevez une guidance spirituelle personnalisée avec le Guide Edomahoussi. Services de consultation, bains de purification, rituels de bénédiction et désenvoûtement pour votre bien-être.')

@include('layouts.partials.jq-assets')

@section('content')

    <!-- ========================
       page title 
    =========================== -->
    <section class="page-title-layout1 page-title-light text-center bg-overlay">
      <div class="bg-img"><img width="628" height="471" loading="lazy" decoding="async" src="{{ asset('assets/images/page-titles/7.webp') }}" alt="Le Guide Edomahoussi en posture d'écoute et de guidance" title="Le Guide Edomahoussi en posture d'écoute et de guidance"></div>
      <div class="container">
        <div class="row">
          <div class="col-12 col-xl-6 offset-xl-3">
            <h1 class="pagetitle-heading">Guidance Spirituelle & Rituels Sacrés</h1>
            <p class="pagetitle-desc">Lorsque le chemin est flou, que des blocages persistent ou que vous avez besoin de clarté, ERABA vous propose un accompagnement personnalisé basé sur la sagesse ancestrale et la puissance du Sanctuaire SOCLOGBO.</p>
            <div class="d-flex flex-wrap align-items-center justify-content-center">
              <a href="#demande-guidance" class="btn btn-white-style2 mb-10 mr-30"><span>Faire une Demande</span><i class="icon-arrow-right-up"></i></a>
              <a href="{{ route('faq') }}" class="btn btn-white btn-outlined mb-10"><span>Consulter la FAQ</span></a>
              <a href="{{ route('a-propos.sanctuaire') }}" class="btn btn-white btn-outlined mb-10 mx-3">
                <span>  Visiter le Sanctuaire </span>
              </a>
            </div>
            <nav aria-label="Fil d\'Ariane">
              <ol class="breadcrumb d-flex align-items-center justify-content-center mt-90 mb-0">
                <li class="breadcrumb-item"><a href="{{ route('home') }}">Accueil</a></li>
                 <li class="breadcrumb-item"><a href="{{ route('enseignements.principes') }}">Nos Enseignements</a></li>
                <li class="breadcrumb-item active" aria-current="page">Guidance Spirituelle</li>
              </ol>
            </nav>
          </div>
        </div>
      </div>
    </section>

    <!-- ========================
        Services Layout 4 - Nos Accompagnements
    =========================== -->
    <section class="services-layout4 pt-130 pb-100">
      <div class="container">
        <div class="row">
          <div class="col-12 col-xl-6 offset-xl-3">
            <div class="heading-layout2 text-center mb-50">
              <p class="heading-subtitle">Des solutions pour l'Âme</p>
              <h2 class="heading-title">Nos Accompagnements pour Votre Bien-Être</h2>
            </div>
          </div>
        </div>
        <div class="row">
          <!-- Service item #1: Consultation -->
          <div class="col-sm-6 col-md-6 col-lg-3">
            <div class="service-item">
              <div class="service-body">
                <div class="service-icon"><i class="fas fa-comments"></i></div>
                <h3 class="service-title"><a href="{{ route('enseignements.consultation') }}">Consultation Personnelle</a></h3>
                <p class="service-desc">Un entretien privé et confidentiel avec le Guide pour éclaircir votre situation, comprendre vos blocages et recevoir des conseils adaptés.</p>
                <a href="{{ route('enseignements.consultation') }}" class="btn btn-primary btn-link btn-underlined"><span>En savoir plus</span><i class="icon-arrow-right-up"></i></a>
              </div>
              <div class="service-overlay bg-overlay bg-overlay-primary"><div class="bg-img"><img width="400" height="540" loading="lazy" decoding="async" src="{{ asset('assets/images/services/13.webp') }}" alt="service" title="service"></div></div>
            </div>
          </div>
          <!-- Service item #2: Bain de Purification -->
          <div class="col-sm-6 col-md-6 col-lg-3">
            <div class="service-item">
              <div class="service-body">
                <div class="service-icon"><i class="fas fa-tint"></i></div>
                <h4 class="service-title"><a href="{{ route('enseignements.bain-de-purification') }}">Bain de Purification</a></h4>
                <p class="service-desc">Utilisant l'eau sacrée de l'étang de SOCLOGBO, ce rituel nettoie les énergies négatives accumulées et revitalise votre être.</p>
                <a href="{{ route('enseignements.bain-de-purification') }}" class="btn btn-primary btn-link btn-underlined"><span>En savoir plus</span><i class="icon-arrow-right-up"></i></a>
              </div>
              <div class="service-overlay bg-overlay bg-overlay-primary"><div class="bg-img"><img width="400" height="540" loading="lazy" decoding="async" src="{{ asset('assets/images/services/12.webp') }}" alt="service" title="service"></div></div>
            </div>
          </div>
          <!-- Service item #3: Rituels de Bénédiction -->
          <div class="col-sm-6 col-md-6 col-lg-3">
            <div class="service-item">
              <div class="service-body">
                <div class="service-icon"><i class="fas fa-leaf"></i></div>
                <h4 class="service-title"><a href="{{ route('enseignements.rituels-de-benediction') }}">Rituels de Bénédiction</a></h4>
                <p class="service-desc">Grâce aux noix du palmier sacré, nous effectuons des rituels pour attirer la chance, la prospérité et une protection durable sur vous et vos projets.</p>
                <a href="{{ route('enseignements.rituels-de-benediction') }}" class="btn btn-primary btn-link btn-underlined"><span>En savoir plus</span><i class="icon-arrow-right-up"></i></a>
              </div>
              <div class="service-overlay bg-overlay bg-overlay-primary"><div class="bg-img"><img width="400" height="540" loading="lazy" decoding="async" src="{{ asset('assets/images/services/11.webp') }}" alt="service" title="service"></div></div>
            </div>
          </div>
          <!-- Service item #4: Désenvoûtement -->
          <div class="col-sm-6 col-md-6 col-lg-3">
            <div class="service-item">
              <div class="service-body">
                <div class="service-icon"><i class="fas fa-shield-alt"></i></div>
                <h4 class="service-title"><a href="{{ route('enseignements.desenvoutement') }}">Désenvoûtement</a></h4>
                <p class="service-desc">Pour vous libérer des influences négatives, des blocages persistants et des obstacles spirituels qui entravent votre chemin de vie.</p>
                <a href="{{ route('enseignements.desenvoutement') }}" class="btn btn-primary btn-link btn-underlined"><span>En savoir plus</span><i class="icon-arrow-right-up"></i></a>
              </div>
              <div class="service-overlay bg-overlay bg-overlay-primary"><div class="bg-img"><img width="400" height="540" loading="lazy" decoding="async" src="{{ asset('assets/images/services/14.webp') }}" alt="service" title="service"></div></div>
            </div>
          </div>
        </div>
        <div class="row">
          <div class="col-md-12 col-lg-8 offset-lg-2 text-center px-xl-5 mt-30">
            <p class="fw-bold px-xl-4 mb-0">Tous nos accompagnements sont réalisés dans le plus grand respect, la confidentialité et la bienveillance, sous la supervision directe du Guide Edomahoussi. Votre bien-être est notre seule priorité.
              <a href="{{ route('a-propos.guide') }}" class="btn btn-link btn-primary btn-underlined"><span>Qui est le Guide ?</span><i class="icon-arrow-right-up"></i></a>
            </p>
          </div>
        </div>
      </div>
    </section>

    <!-- ==========================
        contact layout 3 - Formulaire de Demande
    =========================== -->
    <section id="demande-guidance" class="contact-layout3 pt-100 pb-100 bg-overlay bg-overlay-primary-200-gradient">
      <div class="bg-img"><img width="1600" height="1286" loading="lazy" decoding="async" src="{{ asset('assets/images/backgrounds/2.webp') }}" alt="backgrounds" title="backgrounds"></div>
      <div class="container">
        <div class="row row-gutter-0 banners-wrap">
          <div class="col-sm-12 col-md-12 col-lg-6">
            <div
              class="banner-statistics bg-transparent bg-overlay bg-overlay-primary-gradient position-relative h-100 d-flex flex-column justify-content-center">
              <div class="bg-img"><img width="580" height="810" loading="lazy" decoding="async" src="{{ asset('assets/images/banners/11.webp') }}" alt="Le Guide Edomahoussi" title="Le Guide Edomahoussi"></div>
              <h3 class="statistics-title">Le Processus de Demande</h3>
              <p class="statistics-desc">1. Remplissez le formulaire avec le plus de détails possible.<br>2. Votre demande sera examinée en toute confidentialité.<br>3. Un membre de notre équipe ou le Guide lui-même vous contactera pour discuter de la meilleure approche pour vous.<br>4. Nous fixerons ensemble les modalités de votre accompagnement.</p>
              <p class="statistics-desc">N'ayez aucune crainte. Le premier pas est le plus important.</p>
            </div>
          </div>
          <div class="col-sm-12 col-md-12 col-lg-6">
            <div class="contact-panel h-100">

              @if(session('success'))
                <div class="alert alert-success" role="alert">{{ session('success') }}</div>
              @endif
              @if(session('error'))
                  <div class="alert alert-danger" role="alert">{{ session('error') }}</div>
              @endif
              @if($errors->any())
                <div class="alert alert-danger" role="alert">Veuillez corriger les erreurs ci-dessous.</div>
              @endif

              <form class="contact-panel-form" method="POST" action="{{ route('enseignements.guidance.store') }}">
                <x-honeypot />
                @csrf
                <h4 class="contact-panel-title">Demander une Guidance</h4>
                <p class="contact-panel-desc mb-30">Veuillez remplir ce formulaire. Toutes les informations resteront strictement confidentielles.</p>
                <div class="row">
                  <div class="col-sm-6">
                      <div class="form-group"><label for="name">Prénom & Nom</label><input type="text" class="form-control" placeholder="Votre nom complet" id="name" name="name" value="{{ old('name') }}" required>@error('name')<span class="text-danger d-block mt-1">{{$message}}</span>@enderror</div>
                  </div>
                  <div class="col-sm-6">
                      <div class="form-group"><label for="email">Email</label><input type="email" class="form-control" placeholder="Votre email" id="email" name="email" value="{{ old('email') }}" required>@error('email')<span class="text-danger d-block mt-1">{{$message}}</span>@enderror</div>
                  </div>
                  <div class="col-sm-6">
                      <div class="form-group"><label for="phone">Téléphone</label><input type="text" class="form-control" placeholder="Votre numéro" id="phone" name="phone" value="{{ old('phone') }}">@error('phone')<span class="text-danger d-block mt-1">{{$message}}</span>@enderror</div>
                  </div>
                  <div class="col-sm-6">
                      <div class="form-group"><label for="service_type">Type de Guidance Souhaitée</label>
                          <select id="service_type" name="service_type" class="form-control">
                              <option value="Consultation" @if(old('service_type') == 'Consultation') selected @endif>Consultation Personnelle</option>
                              <option value="Purification" @if(old('service_type') == 'Purification') selected @endif>Bain de Purification</option>
                              <option value="Bénédiction" @if(old('service_type') == 'Bénédiction') selected @endif>Rituel de Bénédiction</option>
                              <option value="Désenvoûtement" @if(old('service_type') == 'Désenvoûtement') selected @endif>Désenvoûtement</option>
                              <option value="Ne-sais-pas" @if(old('service_type') == 'Ne-sais-pas') selected @endif>Je ne sais pas, j'ai besoin de conseils</option>
                          </select>
                          @error('service_type')<span class="text-danger d-block mt-1">{{$message}}</span>@enderror
                      </div>
                  </div>
                  <div class="col-12">
                      <div class="form-group"><label for="message">Expliquez votre situation (en toute confiance)</label><textarea class="form-control" placeholder="Décrivez brièvement ce qui vous amène à nous..." id="message" name="message" required>{{ old('message') }}</textarea>@error('message')<span class="text-danger d-block mt-1">{{$message}}</span>@enderror</div>
                  </div>
                  <div class="col-12"><button type="submit" class="btn btn-primary-200 btn-block btn-xhight mt-10"><span>Envoyer ma Demande</span><i class="icon-arrow-right-up"></i></button></div>
                </div>
              </form>
            </div>
          </div>
        </div>
      </div>
    </section>
@endsection