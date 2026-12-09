@extends('layouts.app')

@section('title', 'FAQ - Foire Aux Questions')
@section('description', 'Trouvez les réponses à vos questions sur l\'ONG ERABA, notre mission, le Vodoun, le parcours d\'initié et le Sanctuaire SOCLOGBO. Notre FAQ pour éclairer votre chemin.')

@section('content')

    {{-- ========================
       page title 
    =========================== --}}
    <section class="page-title-layout1 page-title-light text-center bg-overlay bg-parallax">
      <div class="bg-img"><img width="628" height="471" loading="lazy" decoding="async" src="{{ asset('assets/images/page-titles/5.webp') }}" alt="Un ciel clair et serein" title="Un ciel clair et serein"></div>
      <div class="container">
        <div class="row">
          <div class="col-12 col-xl-6 offset-xl-3">
            <h1 class="pagetitle-heading">Foire Aux Questions</h1>
            <p class="pagetitle-desc">Nous savons que le chemin spirituel suscite de nombreuses interrogations. Nous avons rassemblé ici les réponses aux questions les plus fréquentes pour éclairer votre voie.
            </p>
            <div class="d-flex flex-wrap align-items-center justify-content-center">
              <a href="{{ route('enseignements.principes') }}" class="btn btn-white mb-10 mx-3">
                <i class="icon-arrow-right"></i>
                <span>Nos Enseignements</span>
              </a>
              <a href="{{ route('contact') }}" class="btn btn-white btn-outlined mb-10 mx-3">
                <span>Nous Contacter</span>
              </a>
            </div>
            <nav aria-label="Fil d\'Ariane">
              <ol class="breadcrumb d-flex justify-content-center mt-80 mb-0">
                <li class="breadcrumb-item"><a href="{{ route('home') }}">Accueil</a></li>
                <li class="breadcrumb-item active" aria-current="page">FAQ</li>
              </ol>
            </nav>
          </div>{{-- /.col-xl-6 --}}
        </div>{{-- /.row --}}
      </div>{{-- /.container --}}
      <div class="curve-top-shape">
        <svg class="curve-svg" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1000 100" preserveAspectRatio="none">
          <path class="curve-path" d="M1000,4.3V0H0v4.3C0.9,23.1,126.7,99.2,500,100S1000,22.7,1000,4.3z"></path>
        </svg>
      </div>{{-- /.curve --}}
    </section>{{-- /.page-title --}}

    {{-- ======================
       FAQ - Catégorie 1
    ========================= --}}
    <section class="faq pt-90 pb-0">
      <div class="container">
        <div class="row">
          <div class="col-12"><div class="heading-layout2"><h2 class="heading-title mb-40">Sur ERABA et sa Mission</h2></div></div>
        </div>
        <div class="row">
          <div class="col-sm-12 col-md-12 col-lg-6">
            <div class="accordion" id="accordion1">
              <div class="accordion-item opened">
                <div class="accordion-header"><h3 class="accordion-heading"><button type="button" class="accordion-title" data-bs-toggle="collapse" data-bs-target="#collapse1" aria-expanded="true" aria-controls="collapse1">Qu'est-ce que ERABA exactement ?</button></h3></div>
                <div id="collapse1" class="collapse show" data-bs-parent="#accordion1">
                  <div class="accordion-body"><p>ERABA est une organisation non gouvernementale (ONG) à caractère culturel et spirituel. Notre mission est d'accompagner chaque individu sur le chemin de son succès personnel en révélant les vérités ancestrales et les enseignements de Mahou-Adimoula.</p></div>
                </div>
              </div>
              <div class="accordion-item">
                <div class="accordion-header"><h3 class="accordion-heading"><button type="button" class="accordion-title" data-bs-toggle="collapse" data-bs-target="#collapse2" aria-expanded="false" aria-controls="collapse2">ERABA est-elle une religion ?</button></h3></div>
                <div id="collapse2" class="collapse" data-bs-parent="#accordion1">
                  <div class="accordion-body"><p>ERABA transmet une voie spirituelle basée sur la sagesse du Vodoun, mais n'est pas une religion au sens dogmatique. Nous accueillons des personnes de toutes croyances qui cherchent à créer leur propre paradis sur Terre, en se basant sur des principes de vie universels.</p></div>
                </div>
              </div>
            </div>
          </div>
          <div class="col-sm-12 col-md-12 col-lg-6">
            <div class="accordion" id="accordion2">
              <div class="accordion-item">
                <div class="accordion-header"><h3 class="accordion-heading"><button type="button" class="accordion-title" data-bs-toggle="collapse" data-bs-target="#collapse6" aria-expanded="false" aria-controls="collapse6">Qui est derrière ERABA ?</button></h3></div>
                <div id="collapse6" class="collapse" data-bs-parent="#accordion2">
                  <div class="accordion-body"><p>ERABA a été fondée par le <a href="{{ route('a-propos.guide') }}">Guide Spirituel Edomahoussi</a>, suite à une révélation divine. Il est le 5ème gardien du Sanctuaire SOCLOGBO et le messager des enseignements de Mahou-Adimoula.</p></div>
                </div>
              </div>
              <div class="accordion-item">
                <div class="accordion-header"><h3 class="accordion-heading"><button type="button" class="accordion-title" data-bs-toggle="collapse" data-bs-target="#collapse7" aria-expanded="false" aria-controls="collapse7">Où est basée l'organisation ?</button></h3></div>
                <div id="collapse7" class="collapse" data-bs-parent="#accordion2">
                  <div class="accordion-body"><p>Le cœur spirituel d'ERABA est le <a href="{{ route('a-propos.sanctuaire') }}">Sanctuaire SOCLOGBO</a>, situé dans la zone Nago, à Doudoua, au Bénin. Cependant, notre communauté et notre portée sont internationales.</p></div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>

    {{-- ======================
       FAQ - Catégorie 2
    ========================= --}}
    <section class="faq pt-90 pb-0">
      <div class="container">
        <div class="row">
          <div class="col-12"><div class="heading-layout2"><h2 class="heading-title mb-40">Sur la Spiritualité et les Croyances</h2></div></div>
        </div>
        <div class="row">
          <div class="col-sm-12 col-md-12 col-lg-6">
            <div class="accordion" id="accordion3">
              <div class="accordion-item">
                <div class="accordion-header"><h3 class="accordion-heading"><button type="button" class="accordion-title" data-bs-toggle="collapse" data-bs-target="#collapse11" aria-expanded="false" aria-controls="collapse11">Quelle est votre vision du Vodoun ?</button></h3></div>
                <div id="collapse11" class="collapse" data-bs-parent="#accordion3">
                  <div class="accordion-body"><p>Pour nous, "le Vodoun est Sacré". Il contient la parole vivante et les vérités cachées. Ce n'est pas de la sorcellerie ou de la magie noire, mais un chemin de connaissance profonde, de connexion à la nature et au divin, et un outil puissant pour l'accomplissement personnel.</p></div>
                </div>
              </div>
              <div class="accordion-item">
                <div class="accordion-header"><h3 class="accordion-heading"><button type="button" class="accordion-title" data-bs-toggle="collapse" data-bs-target="#collapse12" aria-expanded="false" aria-controls="collapse12">Que signifie "créer son paradis sur Terre" ?</button></h3></div>
                <div id="collapse12" class="collapse" data-bs-parent="#accordion3">
                  <div class="accordion-body"><p>Cela signifie que vous n'avez pas à attendre une vie après la mort pour connaître le bonheur, l'amour et l'abondance. Votre "paradis" est un état d'être qui se trouve dans votre cœur. Nos enseignements vous donnent les clés pour le manifester dans votre vie quotidienne.</p></div>
                </div>
              </div>
            </div>
          </div>
          <div class="col-sm-12 col-md-12 col-lg-6">
            <div class="accordion" id="accordion4">
                <div class="accordion-item">
                    <div class="accordion-header"><h3 class="accordion-heading"><button type="button" class="accordion-title" data-bs-toggle="collapse" data-bs-target="#collapse16" aria-expanded="false" aria-controls="collapse16">Que sont les 16 principes de Mahou-Adimoula ?</button></h3></div>
                    <div id="collapse16" class="collapse" data-bs-parent="#accordion4">
                      <div class="accordion-body"><p>Ce sont les lois fondamentales de la vie et du succès transmises par le divin. Les connaître et les respecter permet de s'aligner avec les forces de l'univers pour atteindre ses objectifs et vivre en harmonie. Vous pouvez en apprendre plus sur notre page <a href="{{ route('enseignements.principes') }}">Enseignements</a>.</p></div>
                    </div>
                  </div>
            </div>
          </div>
        </div>
      </div>
    </section>

    {{-- ======================
       FAQ - Catégorie 3
    ========================= --}}
    <section class="faq pt-90">
      <div class="container">
        <div class="row">
          <div class="col-12"><div class="heading-layout2"><h2 class="heading-title mb-40">Sur le Parcours d'Initié et le Soutien</h2></div></div>
        </div>
        <div class="row">
          <div class="col-sm-12 col-md-12 col-lg-6">
            <div class="accordion" id="accordion5">
              <div class="accordion-item">
                <div class="accordion-header"><h3 class="accordion-heading"><button type="button" class="accordion-title" data-bs-toggle="collapse" data-bs-target="#collapse21" aria-expanded="false" aria-controls="collapse21">Comment puis-je devenir un initié ?</button></h3></div>
                <div id="collapse21" class="collapse" data-bs-parent="#accordion5">
                  <div class="accordion-body"><p>Le chemin commence par un premier pas sincère. Vous pouvez remplir le formulaire sur notre page <a href="{{ route('soutenir.initie') }}">"Devenir Initié"</a>. Un guide vous contactera pour un entretien confidentiel afin de comprendre votre démarche et vous orienter.</p></div>
                </div>
              </div>
              <div class="accordion-item">
                <div class="accordion-header"><h3 class="accordion-heading"><button type="button" class="accordion-title" data-bs-toggle="collapse" data-bs-target="#collapse22" aria-expanded="false" aria-controls="collapse22">Puis-je visiter le Sanctuaire SOCLOGBO ?</button></h3></div>
                <div id="collapse22" class="collapse" data-bs-parent="#accordion5">
                  <div class="accordion-body"><p>Oui, le sanctuaire est ouvert à tous ceux qui viennent avec respect et un cœur ouvert. Pour les visites de groupe ou les demandes spécifiques, il est préférable de nous contacter à l'avance. Plus d'infos sur la page <a href="{{ route('soutenir.visite') }}">Organiser une Visite</a>.</p></div>
                </div>
              </div>
            </div>
          </div>
          <div class="col-sm-12 col-md-12 col-lg-6">
            <div class="accordion" id="accordion6">
                <div class="accordion-item">
                    <div class="accordion-header"><h3 class="accordion-heading"><button type="button" class="accordion-title" data-bs-toggle="collapse" data-bs-target="#collapse26" aria-expanded="false" aria-controls="collapse26">Comment puis-je soutenir ERABA ?</button></h3></div>
                    <div id="collapse26" class="collapse" data-bs-parent="#accordion6">
                      <div class="accordion-body"><p>Votre soutien est essentiel. Vous pouvez nous aider de plusieurs manières : par un <a href="{{ route('soutenir.don') }}">don financier</a> pour la pérennisation du patrimoine, en devenant bénévole, ou simplement en parlant de notre mission autour de vous.</p></div>
                    </div>
                  </div>
              <div class="accordion-item">
                <div class="accordion-header"><h3 class="accordion-heading"><button type="button" class="accordion-title" data-bs-toggle="collapse" data-bs-target="#collapse30" aria-expanded="false" aria-controls="collapse30">Ma question n'est pas dans cette liste.</button></h3></div>
                <div id="collapse30" class="collapse" data-bs-parent="#accordion6">
                  <div class="accordion-body"><p>Si vous n'avez pas trouvé la réponse à votre question, nous vous invitons à nous la poser directement. Votre curiosité est la bienvenue. Veuillez utiliser le formulaire sur notre page <a href="{{ route('contact') }}">Contact</a>.</p></div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>

@endsection