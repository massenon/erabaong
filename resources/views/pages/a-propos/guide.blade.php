@extends('layouts.app')

@section('title', 'Le Guide Spirituel Edomahoussi - Fondateur d\'ERABA')
@section('description', 'Découvrez le parcours du Guide Spirituel Edomahoussi, fondateur de l\'ONG ERABA, 5ème gardien du sanctuaire SOCLOGBO et messager de la parole de Mahou-Adimoula.')

@section('content')

    {{-- ========================
       page title 
    =========================== --}}
    <section class="page-title-layout1 page-title-light text-center bg-overlay">
      <div class="bg-img"><img width="1280" height="960" loading="lazy" decoding="async" src="{{ asset('assets/images/page-titles/4.webp') }}" alt="Portrait du Guide Spirituel Edomahoussi, fondateur de ERABA" title="Portrait du Guide Spirituel Edomahoussi, fondateur de ERABA"></div>
      <div class="container">
        <div class="row">
          <div class="col-12 col-xl-6 offset-xl-3">
            <h1 class="pagetitle-heading">Le Guide Edomahoussi</h1>
            <p class="pagetitle-desc">Le messager choisi, le 5ème guide de SOCLOGBO et la preuve vivante que la plus grande des missions peut naître de la plus profonde des obscurités.
            </p>
            <div class="d-flex flex-wrap align-items-center justify-content-center">
              <a href="{{ route('a-propos.histoire') }}" class="btn btn-white-style2 mb-10 mx-3">
                <span>Lire son Histoire</span>
                <i class="icon-arrow-right-up"></i>
              </a>
              <a href="{{ route('contact') }}" class="btn btn-white btn-outlined mb-10 mx-3">
                <span>Prendre Contact</span>
              </a>
            </div>
            <nav aria-label="Fil d\'Ariane">
              <ol class="breadcrumb d-flex align-items-center justify-content-center mt-90 mb-0">
                <li class="breadcrumb-item"><a href="{{ route('home') }}">Accueil</a></li>
                <li class="breadcrumb-item active" aria-current="page">Le Guide Edomahoussi</li>
              </ol>
            </nav>
          </div>{{-- /.col-xl-6 --}}
        </div>{{-- /.row --}}
      </div>{{-- /.container --}}
    </section>{{-- /.page-title --}}

    {{-- ========================
    Awards - Section transformée en "Les Facettes du Guide"
    ========================== --}}
    <section class="awards">
      <div class="container">
        <div class="row">
          <div class="col-sm-12 col-md-12 col-lg-12 col-xl-8 offset-xl-2">
            <div class="heading-layout2 text-center px-xl-4 mb-50">
              <p class="heading-subtitle">Le Vaisseau d'une Mission Sacrée</p>
              <h2 class="heading-title">Découvrez les facettes de l'homme qui incarne la vision et la sagesse d'ERABA.</h2>
            </div>{{-- /heading --}}
          </div>{{-- /.col-lg-8 --}}
        </div>{{-- /.row --}}
        <div class="row">
          {{-- Facette #1 : Le Messager --}}
          <div class="col-sm-12 col-md-12 col-lg-4">
            <div class="certificate text-center">
              <div class="certificate-body">
                <h3 class="certificate-title">Le Messager Choisi</h3>
                <p class="certificate-desc">Son parcours, marqué par la souffrance et la rédemption, a fait de lui le vaisseau parfait pour la mission d'ERABA. Son expérience personnelle est la source de sa légitimité et de sa compassion.</p>
              </div>
            </div>
          </div>
          {{-- Facette #2 : Le Gardien --}}
          <div class="col-sm-12 col-md-12 col-lg-4">
            <div class="certificate text-center">
              <div class="certificate-body">
                <h4 class="certificate-title">Le 5ème Guide de SOCLOGBO</h4>
                <p class="certificate-desc">Confirmé par l'oracle, il est le guide spirituel et l'administrateur des biens de la divinité SOCLOGBO. Un rôle de gardien d'un patrimoine ancestral et d'une puissance spirituelle.</p>
              </div>
            </div>
          </div>
          {{-- Facette #3 : Le Bâtisseur --}}
          <div class="col-sm-12 col-md-12 col-lg-4">
            <div class="certificate text-center">
              <div class="certificate-body">
                <h4 class="certificate-title">Le Bâtisseur d'Avenir</h4>
                <p class="certificate-desc">Animé par la volonté de pérenniser cet héritage, sa vision est de le transformer en une zone de tourisme spirituel, accessible à tous ceux qui cherchent la paix, la guérison et un sens à leur vie.</p>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>

    {{-- ========================
      Banner Layout 4 - La Philosophie du Guide
    =========================== --}}
    <section class="banner-layout4 py-0">
      <div class="container-fluid px-0">
        <div class="row row-gutter-0 align-items-center bg-primary-300">
          <div class="col-sm-12 col-md-12 col-lg-12 col-xl-6 d-flex banner-text-col flex-column">
            <div class="banner-text-wrap">
              <div class="banner-text">
                <div class="heading-layout2 heading-light mb-50">
                  <p class="heading-subtitle color-secondary">Une vie pour prouver que nul n'est voué à l'échec</p>
                  <h2 class="heading-title mb-30">Ses Croyances Fondamentales</h2>
                  <p class="heading-desc">Le Guide Edomahoussi est la preuve vivante des enseignements qu'il transmet. Sa philosophie, née de son expérience, est un guide pratique pour la transformation personnelle.</p>
                </div>
              </div>{{-- /.banner-text --}}
              <div class="accordion accordion-light" id="accordion1">
                <div class="accordion-item opened">
                  <div class="accordion-header"><h3 class="accordion-heading"><button type="button" class="accordion-title" data-bs-toggle="collapse" data-bs-target="#collapse1" aria-expanded="true" aria-controls="collapse1">Sur la Souffrance</button></h3></div>
                  <div id="collapse1" class="collapse show" data-bs-parent="#accordion1">
                    <div class="accordion-body"><p>La souffrance n'est pas une punition, mais une enseignante. C'est dans l'épreuve que l'on trouve la force de se transformer et d'accepter sa véritable mission de vie.</p></div>
                  </div>
                </div>
                <div class="accordion-item">
                  <div class="accordion-header"><h3 class="accordion-heading"><button type="button" class="accordion-title" data-bs-toggle="collapse" data-bs-target="#collapse2" aria-expanded="false" aria-controls="collapse2">Sur le Succès</button></h3></div>
                  <div id="collapse2" class="collapse" data-bs-parent="#accordion1">
                    <div class="accordion-body"><p>Le vrai succès n'est pas matériel. C'est un état intérieur d'harmonie, de paix et d'abondance qui devient accessible lorsque l'on s'aligne avec les principes divins.</p></div>
                  </div>
                </div>
                <div class="accordion-item">
                  <div class="accordion-header"><h3 class="accordion-heading"><button type="button" class="accordion-title" data-bs-toggle="collapse" data-bs-target="#collapse3" aria-expanded="false" aria-controls="collapse3">Sur la Mission de Vie</button></h3></div>
                  <div id="collapse3" class="collapse" data-bs-parent="#accordion1">
                    <div class="accordion-body"><p>Chaque être a une mission. La découvrir et l'accepter est la clé pour libérer son plein potentiel et contribuer au bien de l'humanité, tout en recevant les bénédictions qui en découlent.</p></div>
                  </div>
                </div>
              </div>{{-- /.accordion --}}
            </div>
          </div>{{-- /.col-xl-6 --}}
          <div class="col-sm-12 col-md-12 col-lg-12 col-xl-6">
            <div class="banner-img">
              <img width="548" height="599" src="{{ asset('assets/images/banners/4.webp') }}" alt="Le Guide Edomahoussi en posture de méditation ou d'enseignement" class="w-100" title="Le Guide Edomahoussi en posture de méditation ou d'enseignement" loading="lazy" decoding="async">
              <div class="banner-statistics">
                <h3 class="statistics-title">"Le Vodoun est sacré. Il contient la parole vivante. Les vérités cachées pendant des siècles à l'humanité."</h3>
                <p class="statistics-desc">
                  - Edomahoussi, 5ème Guide de SOCLOGBO.
                </p>
              </div>{{-- /.banner-statistics --}}
            </div>{{-- /.banner-img --}}
          </div>{{-- /.col-xl-6 --}}
        </div>{{-- /.row --}}
      </div>{{-- /.row --}}
    </section>{{-- /.Banner Layout 4 --}}
@endsection