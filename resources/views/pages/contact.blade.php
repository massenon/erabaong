@extends('layouts.app')

@section('title', 'Contactez-nous')
@section('description', 'Contactez l\'ONG ERABA pour toute question sur nos enseignements, nos rituels, le Sanctuaire ou pour une demande de guidance. Nous sommes à votre écoute.')

@include('layouts.partials.jq-assets')

@section('content')

    <!-- ========================
       page title 
    =========================== -->
    <section class="page-title-layout1 page-title-light text-center bg-overlay">
      <div class="bg-img"><img width="1600" height="1200" loading="lazy" decoding="async" src="{{ asset('assets/images/page-titles/1.webp') }}" alt="Contactez ERABA" title="Contactez ERABA"></div>
      <div class="container">
        <div class="row">
          <div class="col-12 col-xl-6 offset-xl-3">
            <h1 class="pagetitle-heading">Contactez-Nous</h1>
            <p class="pagetitle-desc">Une question ? Une demande ? Ou simplement l'envie de nous dire bonjour ? Nous sommes à votre écoute. Votre message est le bienvenu et sera lu avec la plus grande attention.</p>
            <nav aria-label="Fil d\'Ariane">
              <ol class="breadcrumb d-flex justify-content-center align-items-center mt-90 mb-0">
                <li class="breadcrumb-item"><a href="{{ route('home') }}">Accueil</a></li>
                <li class="breadcrumb-item active" aria-current="page">Contact</li>
              </ol>
            </nav>
          </div>
        </div>
      </div>
    </section>

    <section>
      <div class="container">
        <div class="row">
          <div class="col-sm-12 col-md-12 col-lg-4">
            <div class="sidebar has-marign-end sticky-top mb-50">
              <div class="widget widget-banner bg-overlay bg-overlay-primary overflow-hidden rounded-1">
                <div class="bg-img"><img width="548" height="599" loading="lazy" decoding="async" src="{{ asset('assets/images/banners/4.webp') }}" alt="Le Guide Edomahoussi" title="Le Guide Edomahoussi"></div>
                <div class="widget-content">
                  <h2 class="widget-title">Une Voie Directe</h2>
                  <p class="widget-desc">Pour une réponse plus rapide ou un échange de vive voix, n'hésitez pas à nous appeler. Nous sommes disponibles pour vous guider.</p>
                   <ul class="contact-list list-unstyled">
                        <li>
                            <a href="tel:0022996720874" class="d-flex align-items-center">
                                <i class="contact-icon icon-phone mr-20"></i>
                                <span class="text-white">+229 96 72 08 74</span>
                            </a>
                        </li>
                        <li>
                            <a href="mailto:contact@erabaong.com" class="d-flex align-items-center">
                                <i class="contact-icon icon-email mr-20"></i>
                                <span class="text-white">contact@erabaong.com</span>
                            </a>
                        </li>
                    </ul>
                  <a href="{{ route('soutenir.visite') }}" class="btn btn-white-style2 mt-30 btn-block"><span>Planifier une Visite</span><i class="icon-arrow-right-up"></i></a>
                </div>
              </div>
            </div>
          </div>
          <div class="col-sm-12 col-md-12 col-lg-8">
            <div class="contact-panel">
              
              @if(session('success'))
                <div class="alert alert-success" role="alert">{{ session('success') }}</div>
              @endif
              @if(session('error'))
                  <div class="alert alert-danger" role="alert">{{ session('error') }}</div>
              @endif
              @if($errors->any())
                <div class="alert alert-danger" role="alert">Veuillez corriger les erreurs dans le formulaire.</div>
              @endif

              <form class="contact-panel-form" method="POST" action="{{ route('contact.store') }}">
                <x-honeypot />
                @csrf
                <h3 class="contact-panel-title">Envoyez-nous un message</h3>
                <p class="contact-panel-desc mb-30">Nous nous engageons à vous répondre dans les plus brefs délais.</p>
                <div class="row">
                  <div class="col-sm-6">
                      <div class="form-group"><label for="name">Nom Complet</label><input type="text" class="form-control" placeholder="Votre nom" id="name" name="name" value="{{ old('name') }}" required>@error('name')<span class="text-danger mt-1 d-block">{{$message}}</span>@enderror</div>
                  </div>
                  <div class="col-sm-6">
                      <div class="form-group"><label for="email">Email</label><input type="email" class="form-control" placeholder="Votre email" id="email" name="email" value="{{ old('email') }}" required>@error('email')<span class="text-danger mt-1 d-block">{{$message}}</span>@enderror</div>
                  </div>
                  <div class="col-sm-6">
                      <div class="form-group"><label for="phone">Téléphone (facultatif)</label><input type="text" class="form-control" placeholder="Votre numéro" id="phone" name="phone" value="{{ old('phone') }}">@error('phone')<span class="text-danger mt-1 d-block">{{$message}}</span>@enderror</div>
                  </div>
                  <div class="col-sm-6">
                    <div class="form-group">
                      <label for="subject">Sujet</label>
                      <select id="subject" name="subject" class="form-control">
                        <option value="Question générale" @if(old('subject') == 'Question générale') selected @endif>Question générale</option>
                        <option value="Demande de guidance" @if(old('subject') == 'Demande de guidance') selected @endif>Demande de guidance</option>
                        <option value="Visiter le sanctuaire" @if(old('subject') == 'Visiter le sanctuaire') selected @endif>Visiter le sanctuaire</option>
                        <option value="Partenariat" @if(old('subject') == 'Partenariat') selected @endif>Partenariat</option>
                        <option value="Autre" @if(old('subject') == 'Autre') selected @endif>Autre</option>
                      </select>
                      @error('subject')<span class="text-danger mt-1 d-block">{{$message}}</span>@enderror
                    </div>
                  </div>
                  <div class="col-12">
                    <div class="form-group">
                      <label for="message">Votre Message</label>
                      <textarea class="form-control" placeholder="Écrivez votre message ici..." id="message" name="message" required>{{ old('message') }}</textarea>
                      @error('message')<span class="text-danger mt-1 d-block">{{$message}}</span>@enderror
                    </div>
                  </div>
                  <div class="col-12">
                    <button type="submit" class="btn btn-primary-200 btn-block btn-xhight mt-10"><span>Envoyer</span> <i class="icon-arrow-right-up"></i></button>
                  </div>
                </div>
              </form>
            </div>
          </div>
        </div>
      </div>
    </section>

@endsection