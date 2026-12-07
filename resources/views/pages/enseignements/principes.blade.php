@extends('layouts.app')

@section('title', 'Nos Enseignements - Les Principes de Vie')
@section('description', 'Découvrez les enseignements sacrés d\'ERABA : les 16 principes de Mahou-Adimoula, la philosophie du Vodoun comme parole vivante, et comment créer votre paradis sur Terre.')

@include('layouts.partials.jq-assets')

@section('content')

    <!-- ========================
       page title 
    =========================== -->
    <section class="page-title-layout2 page-title-light bg-overlay">
      <div class="bg-img"><img width="1600" height="707" loading="lazy" decoding="async" src="{{ asset('assets/images/page-titles/8.webp') }}" alt="Un livre de sagesse ancien ouvert" title="Un livre de sagesse ancien ouvert"></div>
      <div class="container">
        <div class="row">
          <div class="col-12 col-lg-8 col-xl-7">
            <h1 class="pagetitle-heading">Nos Enseignements</h1>
            <p class="pagetitle-desc">Les clés pour comprendre l'univers, vous comprendre vous-même et manifester la vie que vous désirez. Une connaissance sacrée transmise par le Guide Edomahoussi pour vous mener au succès.</p>
            <div class="d-flex flex-wrap align-items-center">
              <a href="{{ route('soutenir.initie') }}" class="btn btn-white-style2 mb-10 mr-30"><span>Devenir Initié</span><i class="icon-arrow-right-up"></i></a>
              <a href="{{ route('faq') }}" class="btn btn-white btn-outlined mb-10"><span>Consulter la FAQ</span></a>
            </div>
            <nav aria-label="Fil d\'Ariane">
              <ol class="breadcrumb d-flex  align-items-center mt-90 mb-0">
                <li class="breadcrumb-item"><a href="{{ route('home') }}">Accueil</a></li>
                <li class="breadcrumb-item active" aria-current="page">Nos Enseignements</li>
              </ol>
            </nav>
          </div>
        </div>
      </div>
    </section>

    <!-- ========================
        Services Layout 2 - Les Piliers de la Connaissance
    =========================== -->
    <section class="services-layout2">
      <div class="container">
        <div class="row">
          <div class="col-sm-12 col-md-12 col-lg-8 offset-lg-2 col-xl-6 offset-xl-3">
            <div class="text-center px-xl-4">
              <p class="heading-subtitle">Les Fondements de la Sagesse d'ERABA</p>
              <h2 class="heading-title mb-50">Trois Piliers pour Votre Transformation</h2>
            </div>
          </div>
        </div>
        <div class="row">
          <!-- Pilier #1 -->
          <div class="col-sm-6 col-md-6 col-lg-4">
            <div class="service-item">
              <div class="service-img"><img width="400" height="267" src="{{ asset('assets/images/services/5.webp') }}" alt="Symbole des 16 principes" title="Symbole des 16 principes" loading="lazy" decoding="async"></div>
              <div class="service-body">
                <div class="service-icon"><i class="fas fa-list-ol"></i></div>
                <h3 class="service-title"><a href="{{ route('enseignements.les-16-principes') }}">Les 16 Principes de Mahou</a></h3>
                <p class="service-desc">Le cadre de vie. Les lois universelles de la réussite et de l'harmonie. Connaître et respecter ces principes est la condition pour créer son propre paradis.</p>
                <div class="divider"></div>
                <a href="{{ route('enseignements.les-16-principes') }}" class="btn btn-primary-200 btn-link btn-underlined"><span>Découvrir</span><i class="icon-arrow-right-up"></i></a>
              </div>
            </div>
          </div>
          <!-- Pilier #2 -->
          <div class="col-sm-6 col-md-6 col-lg-4">
            <div class="service-item">
              <div class="service-img"><img width="400" height="267" src="{{ asset('assets/images/services/6.webp') }}" alt="Symbole du Vodoun Sacré" title="Symbole du Vodoun Sacré" loading="lazy" decoding="async"></div>
              <div class="service-body">
                <div class="service-icon"><i class="fas fa-book-open"></i></div>
                <h4 class="service-title"><a href="{{ route('enseignements.vodoun-parole-vivante') }}">Le Vodoun, Parole Vivante</a></h4>
                <p class="service-desc">La source de la connaissance. Une philosophie profonde qui contient les vérités cachées à l'humanité et la parole directe du divin, loin des clichés et des peurs.</p>
                <div class="divider"></div>
                <a href="{{ route('enseignements.vodoun-parole-vivante') }}" class="btn btn-primary-200 btn-link btn-underlined"><span>Comprendre</span><i class="icon-arrow-right-up"></i></a>
              </div>
            </div>
          </div>
          <!-- Pilier #3 -->
          <div class="col-sm-6 col-md-6 col-lg-4">
            <div class="service-item">
              <div class="service-img"><img width="400" height="267" src="{{ asset('assets/images/services/7.webp') }}" alt="Personne épanouie dans un lieu paradisiaque" title="Personne épanouie dans un lieu paradisiaque" loading="lazy" decoding="async"></div>
              <div class="service-body">
                <div class="service-icon"><i class="fas fa-heart"></i></div>
                <h4 class="service-title"><a href="{{ route('enseignements.creer-son-paradis') }}">Créer son Paradis sur Terre</a></h4>
                <p class="service-desc">L'objectif final. Apprendre à utiliser les principes et la connaissance pour manifester activement l'amour, le bonheur et l'abondance dans votre vie de tous les jours.</p>
                <div class="divider"></div>
                <a href="{{ route('enseignements.creer-son-paradis') }}" class="btn btn-primary-200 btn-link btn-underlined"><span>Appliquer</span><i class="icon-arrow-right-up"></i></a>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- ========================
      Banner Layout 4 - Section Les 16 Principes
    =========================== -->
    <section id="les-16-principes" class="banner-layout4 py-0">
      <div class="container-fluid px-0">
        <div class="row row-gutter-0 align-items-center bg-primary-300">
          <div class="col-sm-12 col-md-12 col-lg-12 col-xl-6 d-flex banner-text-col flex-column">
            <div class="banner-text-wrap">
              <div class="banner-text">
                <div class="heading-layout2 heading-light mb-50">
                  <p class="heading-subtitle color-secondary">La Carte de la Vie</p>
                  <h2 class="heading-title mb-30">Les 16 Principes de Mahou-Adimoula</h2>
                  <p class="heading-desc">Transmis par le divin, ces 16 principes sont les lois fondamentales qui régissent l'univers et le succès. Les ignorer, c'est naviguer à l'aveugle. Les maîtriser, c'est prendre la barre de votre destinée.</p>
                </div>
              </div>
              <div class="accordion accordion-light" id="accordion1">
                <div class="accordion-item opened">
                  <div class="accordion-header"><h3 class="accordion-heading"><button type="button" class="accordion-title" data-bs-toggle="collapse" data-bs-target="#collapse1" aria-expanded="true" aria-controls="collapse1">Principe 1 : La Loi de la Cause et de l'Effet</button></h3></div>
                  <div id="collapse1" class="collapse show" data-bs-parent="#accordion1"><div class="accordion-body"><p>Chaque pensée, parole et action est une graine que vous plantez. Vous récolterez inévitablement les fruits de ce que vous avez semé. Apprenez à semer consciemment.</p></div></div>
                </div>
                <div class="accordion-item">
                  <div class="accordion-header"><h3 class="accordion-heading"><button type="button" class="accordion-title" data-bs-toggle="collapse" data-bs-target="#collapse2" aria-expanded="false" aria-controls="collapse2">Principe 2 : La Loi de la Vibration</button></h3></div>
                  <div id="collapse2" class="collapse" data-bs-parent="#accordion1"><div class="accordion-body"><p>Tout dans l'univers est énergie et vibration. Vous attirez à vous ce qui vibre à la même fréquence que vous. Élevez votre vibration pour attirer le meilleur.</p></div></div>
                </div>
                <div class="accordion-item">
                  <div class="accordion-header"><h3 class="accordion-heading"><button type="button" class="accordion-title" data-bs-toggle="collapse" data-bs-target="#collapse3" aria-expanded="false" aria-controls="collapse3">Principe 3 : La Loi du Rythme</button></h3></div>
                  <div id="collapse3" class="collapse" data-bs-parent="#accordion1"><div class="accordion-body"><p>Tout a des cycles, des marées, des hauts et des bas. Comprendre ce principe vous permet de ne pas désespérer dans les moments difficiles et de ne pas être arrogant dans le succès.</p></div></div>
                </div>
              </div>
              <p class="text-white mt-20">L'intégralité des 16 principes est révélée aux initiés. <a href="{{ route('soutenir.initie') }}" class="text-secondary text-underlined">Rejoignez-nous pour les découvrir</a>.</p>
            </div>
          </div>
          <div class="col-sm-12 col-md-12 col-lg-12 col-xl-6">
            <div class="banner-img">
              <img width="548" height="599" src="{{ asset('assets/images/banners/4.webp') }}" alt="Symboles mystiques représentant les lois de l'univers" class="w-100" title="Symboles mystiques représentant les lois de l'univers" loading="lazy" decoding="async">
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- ========================= 
      Testimonials layout 2 - Section Le Vodoun Sacré
      =========================  -->
    <section id="le-vodoun-sacre" class="testimonials-layout2 m-slides-0 overflow-x-hidden">
      <div class="container">
        <div class="row">
          <div class="col-sm-12 col-md-12 col-lg-12 col-xl-6">
            <div class="heading-layout2 mb-70">
              <p class="heading-subtitle">La Source de la Connaissance</p>
              <h2 class="heading-title">Le Vodoun, Parole Vivante</h2>
            </div>
          </div>
        </div>
        <div class="row">
          <div class="col-sm-12 col-md-12 col-lg-4">
            <div class="slider-nav-thumbnails z-index-1">
              <div class="testimonial-thmb"><img width="76" height="76" src="{{ asset('assets/images/testimonials/thumbs/3.webp') }}" alt="Symbole de la spiritualité africaine" title="Symbole de la spiritualité africaine" loading="lazy" decoding="async"></div>
              <div class="testimonial-thmb"><img width="80" height="76" src="{{ asset('assets/images/testimonials/thumbs/2.webp') }}" alt="Portrait du Guide Edomahoussi" title="Portrait du Guide Edomahoussi" loading="lazy" decoding="async"></div>
            </div>
          </div>
          <div class="col-sm-12 col-md-12 col-lg-8">
            <div class="slider-wrap">
              <div class="slider-has-navs">
                <div class="testimonial-item">
                  <h3 class="testimonial-title">"Le Vodoun est Sacré. Il contient la parole vivante. Les vérités cachées pendant des siècles à l'humanité. ERABA passe son enseignement pour prouver que tout le monde peut créer sur terre son paradis et nul n'est voué à l'échec."</h3>
                  <div class="testimonial-meta">
                    <div class="d-flex align-items-center"><h4 class="testimonial-meta-title mb-0">Edomahoussi,</h4><p class="testimonial-meta-desc px-2 mb-0">Guide Spirituel d'ERABA</p></div>
                  </div>
                </div>
                <div class="testimonial-item">
                  <h3 class="testimonial-title">"Notre vision du Vodoun est celle d'une connexion profonde avec la nature, les ancêtres et le divin. C'est une voie de sagesse et de pouvoir personnel, loin des caricatures. C'est un chemin de respect, d'équilibre et de force."</h3>
                  <div class="testimonial-meta">
                    <div class="d-flex align-items-center"><h4 class="testimonial-meta-title mb-0">ERABA,</h4><p class="testimonial-meta-desc px-2 mb-0">La Voie de la Vérité</p></div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- ======================
     banner map layout 2 - Section Créer son Paradis
    ========================= -->
    <section id="creer-son-paradis" class="banner-map-layout2 pt-130 overflow-x-hidden">
      <div class="container">
        <div class="row">
          <div class="col-sm-12 col-md-12 col-lg-10 col-xl-7">
            <div class="heading-layout2 mb-60">
              <p class="heading-subtitle">L'Objectif Ultime</p>
              <h2 class="heading-title">Créer Votre Paradis sur Terre</h2>
              <p class="heading-desc">La connaissance n'est rien sans l'application. Le but de nos enseignements est de vous donner les outils concrets pour transformer votre vie quotidienne en un royaume d'amour, de bonheur et d'abondance. Votre paradis n'est pas un lieu lointain, il est dans votre cœur et attend d'être manifesté.</p>
            </div>
          </div>
        </div>
        <div class="row">
          <div class="col-sm-12 col-md-12 col-lg-8">
            <div class="sticky-top">
              <div class="map-wrapper position-relative">
                <img width="840" height="452" src="{{ asset('assets/images/maps/world-map2.png') }}" class="w-100" alt="Personne épanouie contemplant un paysage magnifique" title="Personne épanouie contemplant un paysage magnifique" loading="lazy" decoding="async">
              </div>
            </div>
          </div>
          <div class="col-sm-12 col-md-12 col-lg-4">
            <div class="contact-panel">
              <div class="panel-header"><h3 class="panel-title">Prêt à commencer ?</h3></div>
              <div class="panel-body">
                <p class="panel-desc">Si ces enseignements résonnent en vous, c'est peut-être le signe que vous êtes prêt à entamer votre propre transformation.</p>
                <a class="btn btn-primary btn-block" href="{{ route('soutenir.initie') }}"><span>Devenir Initié</span><i class="icon-arrow-right-up"></i></a>
                <a class="btn btn-primary-200 btn-block" href="{{ route('enseignements.guidance') }}"><span>Demander une Guidance</span><i class="icon-arrow-right-up"></i></a>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>

@endsection