@extends('layouts.app')

@section('title', 'Témoignages et Paroles d\'Initiés')
@section('description', 'Lisez les témoignages poignants et les histoires de transformation des initiés d\'ERABA. Découvrez comment nos enseignements ont apporté abondance, guérison et paix.')


@section('content')

    {{-- ========================
       page title 
    =========================== --}}
    <section class="page-title-layout1 page-title-light text-center bg-overlay">
      <div class="bg-img"><img width="628" height="471" loading="lazy" decoding="async" src="{{ asset('assets/images/page-titles/5.webp') }}" alt="Communauté d'initiés ERABA partageant un moment de joie" title="Communauté d'initiés ERABA partageant un moment de joie"></div>
      <div class="container">
        <div class="row">
          <div class="col-12 col-xl-6 offset-xl-3">
            <h1 class="pagetitle-heading">Paroles d'Initiés</h1>
            <p class="pagetitle-desc">Les enseignements d'ERABA ne sont pas une théorie. Ils sont une pratique vivante qui change des vies. Voici les paroles de ceux qui ont trouvé le chemin de leur propre paradis.
            </p>
            <div class="d-flex flex-wrap align-items-center justify-content-center">
              <a href="{{ route('enseignements.guidance') }}" class="btn btn-white-style2 mb-10 mx-3">
                <span> Découvrir les Enseignements </span>
                <i class="icon-arrow-right-up"></i>
              </a>
              <a href="#partager" class="btn btn-white btn-outlined mb-10 mx-3">
                <span> Partager votre Histoire </span>
              </a>
            </div>
            <nav aria-label="Fil d\'Ariane">
              <ol class="breadcrumb d-flex justify-content-center align-items-center mt-90 mb-0">
                <li class="breadcrumb-item"><a href="{{ route('home') }}">Accueil</a></li>
                <li class="breadcrumb-item active" aria-current="page">Témoignages</li>
              </ol>
            </nav>
          </div>{{-- /.col-xl-6 --}}
        </div>{{-- /.row --}}
      </div>{{-- /.container --}}
    </section>{{-- /.page-title --}}

    {{-- ========================= 
      Testimonials layout 1
      =========================  --}}
    <section class="testimonials-layout1 carousel-section pb-0">
      <div class="container">
        <div class="row">
          <div class="col-sm-12 col-md-12 col-lg-12 col-xl-6 offset-xl-3">
            <div class="heading-layout2 text-center px-xl-5 mb-50">
              <p class="heading-subtitle">La Preuve par la Transformation</p>
              <h2 class="heading-title">Ils ont fait confiance à ERABA. Leurs vies ont changé.</h2>
            </div>{{-- /heading --}}
          </div>{{-- /.col-xl-6 --}}
        </div>{{-- /.row --}}
        <div class="row">
          <div class="col-12">
            <div class="slick-carousel"
              data-slick='{"slidesToShow": 3, "slidesToScroll": 1, "arrows": false, "dots": true, "responsive": [ {"breakpoint": 992, "settings": {"slidesToShow": 2}}, {"breakpoint": 767, "settings": {"slidesToShow": 1}}, {"breakpoint": 480, "settings": {"slidesToShow": 1}}]}'>
              
              {{-- Témoignage #1 --}}
              <div class="testimonial-item">
                <div class="testimonial-rating"><i class="fa fa-star active"></i><i class="fa fa-star active"></i><i class="fa fa-star active"></i><i class="fa fa-star active"></i><i class="fa fa-star active"></i></div>
                <h3 class="testimonial-title">"J'étais perdu dans les difficultés financières. Les 16 principes m'ont ouvert les yeux. Aujourd'hui, mon commerce prospère et j'ai retrouvé la paix intérieure. ERABA m'a sauvé."</h3>
                <div class="testimonial-meta d-flex align-items-center">
                  <div class="testimonial-thmb"><img width="60" height="60" src="{{ asset('assets/images/testimonials/thumbs/1.webp') }}" alt="Photo de Jean-C." title="Photo de Jean-C." loading="lazy" decoding="async"></div>
                  <div><h4 class="testimonial-meta-title">Jean-C.</h4><p class="testimonial-meta-desc">Cotonou, Bénin</p></div>
                </div>
              </div>

              {{-- Témoignage #2 --}}
              <div class="testimonial-item">
                <div class="testimonial-rating"><i class="fa fa-star active"></i><i class="fa fa-star active"></i><i class="fa fa-star active"></i><i class="fa fa-star active"></i><i class="fa fa-star active"></i></div>
                <h3 class="testimonial-title">"Après mon divorce, je pensais ma vie finie. Le rituel à l'étang de SOCLOGBO a été une renaissance. J'ai laissé mon passé derrière moi et j'ai rencontré l'amour à nouveau."</h3>
                <div class="testimonial-meta d-flex align-items-center">
                  <div class="testimonial-thmb"><img width="80" height="76" src="{{ asset('assets/images/testimonials/thumbs/2.webp') }}" alt="Photo de Amélie D." title="Photo de Amélie D." loading="lazy" decoding="async"></div>
                  <div><h4 class="testimonial-meta-title">Amélie D.</h4><p class="testimonial-meta-desc">Paris, France</p></div>
                </div>
              </div>

            </div>{{-- /.carousel --}}
          </div>{{-- /.col-12 --}}
        </div>{{-- /.row --}}
      </div>{{-- /.container --}}
    </section>{{-- /.testimonials layout 1 --}}

    {{-- ========================
     Banner Layout 7 - Appel à Témoignage
    =========================== --}}
    <section id="partager" class="banner-layout7 section-with-space-end pt-140 pb-0">
      <div class="container-fluid">
        <div class="row">
          <div class="col-sm-12 col-md-12 col-lg-7 col-xl-6 order-2 order-xl-1">
            <div class="banner-img">
              <img width="499" height="546" src="{{ asset('assets/images/banners/10.webp') }}" alt="Personne écrivant son histoire de transformation avec gratitude" class="w-100" title="Personne écrivant son histoire de transformation avec gratitude" loading="lazy" decoding="async">
            </div>
          </div>
          <div class="col-sm-12 col-md-12 col-lg-5 col-xl-6 order-1 order-xl-2">
            <div class="heading heading-layout2 mb-50">
              <p class="heading-subtitle">Votre Histoire Compte</p>
              <h2 class="heading-title">Partagez Votre Propre Transformation</h2>
            </div>
            <div class="banner-text">
              <div class="banner-text-inner">
                <p class="color-primary-200 fw-bold">Avez-vous, vous aussi, ressenti les bienfaits des enseignements d'ERABA ? Votre vie a-t-elle été touchée par la grâce du sanctuaire ou la sagesse du Guide ?
                </p>
                <p class="color-primary-200">Votre histoire est précieuse. Elle peut inspirer et donner de l'espoir à d'autres personnes qui sont aujourd'hui sur le chemin que vous avez déjà parcouru. En partageant votre expérience, vous participez activement à la mission d'ERABA.
                </p>
                <a href="{{ route('contact') }}" class="btn btn-primary-200 mt-20">
                  <span>Contactez-nous pour Témoigner</span>
                  <i class="icon-arrow-right-up rotate-right-45"></i>
                </a>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>

@include('layouts.partials.carousel-script')
@endsection