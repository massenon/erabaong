@extends('layouts.app')

@section('title', 'Organiser une Visite au Sanctuaire')
@section('description', 'Planifiez et organisez votre visite au Sanctuaire sacré de SOCLOGBO. Remplissez notre formulaire pour une visite de recueillement, une visite guidée ou un séjour d\'immersion.')


@section('content')

    {{-- ========================
       page title 
    =========================== --}}
    <section class="page-title-layout1 page-title-light text-center bg-overlay">
      <div class="bg-img"><img width="628" height="471" loading="lazy" decoding="async" src="{{ asset('assets/images/page-titles/5.webp') }}" alt="Un chemin accueillant menant au Sanctuaire SOCLOGBO" title="Un chemin accueillant menant au Sanctuaire SOCLOGBO"></div>
      <div class="container">
        <div class="row">
          <div class="col-12 col-xl-6 offset-xl-3">
            <h1 class="pagetitle-heading">Organiser Votre Visite</h1>
            <p class="pagetitle-desc">Venez vous ressourcer au cœur de notre patrimoine sacré. Une expérience inoubliable de paix, de connexion et de transformation vous attend au Sanctuaire SOCLOGBO.
            </p>
            <div class="d-flex flex-wrap align-items-center justify-content-center">
              <a href="{{ route('a-propos.sanctuaire') }}" class="btn btn-white-style2 mb-10 mx-3"><span> Découvrir le Lieu </span><i class="icon-arrow-right-up"></i></a>
              <a href="#formulaire-visite" class="btn btn-white btn-outlined mb-10 mx-3"><span> Faire une Demande </span></a>
            </div>
            <nav aria-label="Fil d\'Ariane">
              <ol class="breadcrumb d-flex justify-content-center align-items-center mt-90 mb-0">
                <li class="breadcrumb-item"><a href="{{ route('home') }}">Accueil</a></li>
                 <li class="breadcrumb-item"><a href="#">Nous Soutenir</a></li>
                <li class="breadcrumb-item active" aria-current="page">Organiser une Visite</li>
              </ol>
            </nav>
          </div>
        </div>
      </div>
    </section>

    {{-- ========================= 
         Types de Visites
    ========================= --}}
    <section class="careers carousel-section overflow-x-hidden pb-70">
      <div class="container">
        <div class="row">
          <div class="col-12 col-xl-8 offset-xl-2">
            <div class="heading text-center mb-50">
              <p class="heading-subtitle color-primary">Une Expérience pour Chacun</p>
              <h2 class="heading-title px-xl-5">Trouvez la Visite qui Correspond à Votre Quête</h2>
            </div>
          </div>
        </div>
        <div class="row">
          <div class="col-12">
            <div class="slick-carousel" data-slick='{"slidesToShow": 3, "slidesToScroll": 1, "arrows": false, "dots": true, "responsive": [ {"breakpoint": 992, "settings": {"slidesToShow": 2}}, {"breakpoint": 767, "settings": {"slidesToShow": 2}}, {"breakpoint": 480, "settings": {"slidesToShow": 1}}]}'>
              <div class="job-item">
                <div class="job-meta d-flex align-items-center"><span class="job-type">Individuel</span><span class="job-location">Au Sanctuaire</span></div>
                <h3 class="job-title">Visite de Recueillement</h3>
                <p class="job-desc">Pour ceux qui cherchent la paix et la connexion personnelle. Visitez le sanctuaire à votre rythme, méditez près de la roche sacrée et ressentez l'énergie du lieu en toute quiétude.</p>
                <a href="#formulaire-visite" class="btn btn-primary-200 btn-outlined"><span>Faire une demande</span><i class="icon-arrow-right-up"></i></a>
              </div>
              <div class="job-item">
                <div class="job-meta d-flex align-items-center"><span class="job-type">Groupe</span><span class="job-location">Au Sanctuaire</span></div>
                <h4 class="job-title">Visite Guidée & Historique</h4>
                <p class="job-desc">En groupe, découvrez l'histoire fascinante du sanctuaire, les légendes de la roche et les secrets du palmier, contés par un guide de la communauté qui répondra à vos questions.</p>
                <a href="#formulaire-visite" class="btn btn-primary-200 btn-outlined"><span>Faire une demande</span><i class="icon-arrow-right-up"></i></a>
              </div>
              <div class="job-item">
                <div class="job-meta d-flex align-items-center"><span class="job-type">Immersion</span><span class="job-location">Au Sanctuaire</span></div>
                <h4 class="job-title">Séjour d'Immersion & Rituels</h4>
                <p class="job-desc">Une expérience plus profonde. Participez à des rituels de purification, recevez des enseignements personnalisés et vivez au rythme de la communauté pour une transformation durable.</p>
                <a href="#formulaire-visite" class="btn btn-primary-200 btn-outlined"><span>Faire une demande</span><i class="icon-arrow-right-up"></i></a>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>

    {{-- ========================
      Banner Layout 3 - Formulaire de Demande de Visite
    =========================== --}}
    <section id="formulaire-visite" class="banner-layout3 py-0">
        <div class="container-fluid px-0">
          <div class="row row-gutter-0 align-items-center bg-primary-300">
            <div class="col-sm-12 col-md-12 col-lg-6 d-flex banner-text-col flex-column">
              <div class="banner-text-wrap">
                <div class="banner-text">
                  <div class="heading-layout2 heading-light mb-50">
                    <p class="heading-subtitle color-secondary">Informations Pratiques</p>
                    <h2 class="heading-title mb-30">Ce qu'il faut savoir avant votre venue</h2>
                    <p class="heading-desc mb-30">Pour préserver la sacralité et l'harmonie du lieu, nous vous demandons de bien vouloir respecter quelques principes simples. Votre coopération garantit une expérience bénéfique pour tous.</p>
                  </div>
                </div>
                <div class="animated-Progressbars">
                  <div class="progress-item"><h3 class="progress-title">Respect des lieux et du silence</h3><div class="progress"><div class="progress-bar" style="width: 100%"></div></div></div>
                  <div class="progress-item"><h4 class="progress-title">Tenue correcte et décente exigée</h4><div class="progress"><div class="progress-bar" style="width: 100%"></div></div></div>
                  <div class="progress-item"><h5 class="progress-title">Esprit d'ouverture et de bienveillance</h5><div class="progress"><div class="progress-bar" style="width: 100%"></div></div></div>
                </div>
              </div>
            </div>
            <div class="col-sm-12 col-md-12 col-lg-6">
                <div class="contact-panel h-100 p-5">
                    @if(session('success'))<div class="alert alert-success" role="alert">{{ session('success') }}</div>@endif
                    @if($errors->any())<div class="alert alert-danger" role="alert">Veuillez corriger les erreurs.</div>@endif

                    <form class="contact-panel-form" method="POST" action="{{ route('soutenir.visits.store') }}">
                <x-honeypot />
                      @csrf
                      <h4 class="contact-panel-title text-white">Formulaire de Demande de Visite</h4>
                      <p class="contact-panel-desc mb-30 text-white">Veuillez remplir ce formulaire pour que nous puissions organiser au mieux votre venue. Nous vous recontacterons pour confirmer les détails.</p>
                      <div class="row">
                        <div class="col-sm-6"><div class="form-group"><label for="name">Prénom & Nom</label><input type="text" class="form-control" placeholder="Votre nom complet" id="name" name="name" value="{{ old('name') }}" required>@error('name')<span class="text-danger d-block mt-1">{{$message}}</span>@enderror</div></div>
                        <div class="col-sm-6"><div class="form-group"><label for="email">Email</label><input type="email" class="form-control" placeholder="Votre email" id="email" name="email" value="{{ old('email') }}" required>@error('email')<span class="text-danger d-block mt-1">{{$message}}</span>@enderror</div></div>
                        <div class="col-sm-6"><div class="form-group"><label for="phone">Téléphone</label><input type="text" class="form-control" placeholder="Votre téléphone" id="phone" name="phone" value="{{ old('phone') }}">@error('phone')<span class="text-danger d-block mt-1">{{$message}}</span>@enderror</div></div>
                        <div class="col-sm-6"><div class="form-group"><label for="person_count">Nombre de personnes</label><input type="number" class="form-control" placeholder="ex: 2" id="person_count" name="person_count" value="{{ old('person_count') }}" required>@error('person_count')<span class="text-danger d-block mt-1">{{$message}}</span>@enderror</div></div>
                        <div class="col-sm-12"><div class="form-group"><label for="visit_type">Type de visite souhaitée</label>
                            <select id="visit_type" name="visit_type" class="form-control">
                                <option value="Visite de Recueillement" @if(old('visit_type') == 'Visite de Recueillement') selected @endif>Visite de Recueillement</option>
                                <option value="Visite Guidée & Historique" @if(old('visit_type') == 'Visite Guidée & Historique') selected @endif>Visite Guidée & Historique</option>
                                <option value="Séjour d'Immersion & Rituels" @if(old('visit_type') == 'Séjour d\'Immersion & Rituels') selected @endif>Séjour d'Immersion & Rituels</option>
                            </select>
                            @error('visit_type')<span class="text-danger d-block mt-1">{{$message}}</span>@enderror
                        </div></div>
                        <div class="col-sm-12"><div class="form-group"><label for="visit_date">Date(s) souhaitée(s)</label><input type="text" class="form-control" placeholder="ex: Le 15 Juillet, ou la semaine du 20 au 27 Août" id="visit_date" name="visit_date" value="{{ old('visit_date') }}" required>@error('visit_date')<span class="text-danger d-block mt-1">{{$message}}</span>@enderror</div></div>
                        <div class="col-12"><div class="form-group"><label for="message">Message (facultatif)</label><textarea class="form-control" placeholder="Avez-vous des attentes particulières ou des questions ?" id="message" name="message">{{ old('message') }}</textarea>@error('message')<span class="text-danger d-block mt-1">{{$message}}</span>@enderror</div></div>
                        <div class="col-12"><button type="submit" class="btn btn-white btn-block btn-xhight mt-10"><span>Envoyer la demande</span> <i class="icon-arrow-right-up"></i></button></div>
                      </div>
                    </form>
                  </div>
            </div>
          </div>
        </div>
      </section>

@include('layouts.partials.carousel-script')
@endsection