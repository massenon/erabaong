@extends('layouts.app')

@section('title', 'Page introuvable')
@section('description', "La page demandée n'existe pas ou a été déplacée. Retrouvez les enseignements, le sanctuaire, la boutique et les moyens de nous contacter.")
@section('robots', 'noindex,follow')

@section('content')
<section class="page-title-layout1 page-title-light text-center bg-overlay">
  <div class="bg-img"><img width="1600" height="1200" loading="lazy" decoding="async" src="{{ asset('assets/images/page-titles/1.webp') }}" alt="Chemin du sanctuaire ERABA" title="Chemin du sanctuaire ERABA"></div>
  <div class="container">
    <div class="row">
      <div class="col-12">
        <h1 class="pagetitle-heading">Page introuvable</h1>
        <p class="pagetitle-desc color-white mb-0">Erreur 404 : cette adresse n'existe pas ou a été déplacée.</p>
      </div>
    </div>
  </div>
</section>

<section class="section-error pt-80 pb-80">
  <div class="container">
    <div class="row justify-content-center">
      <div class="col-lg-8 text-center">
        <p class="mb-30">Pas d'inquiétude : vous pouvez revenir à l'accueil ou choisir l'une des pages ci-dessous.</p>
        <div class="d-flex flex-wrap justify-content-center gap-3">
          <a href="{{ route('home') }}" class="btn btn-primary btn-xl"><span>Retour à l'accueil</span></a>
          <a href="{{ route('contact') }}" class="btn btn-outlined btn-primary btn-xl"><span>Nous contacter</span></a>
        </div>
      </div>
    </div>
  </div>
</section>

@php($suggested = ['enseignements.principes', 'a-propos.sanctuaire', 'boutique', 'actualites', 'soutenir.don', 'faq'])
<section class="related-links" aria-labelledby="notfound-links">
  <div class="container">
    <h2 class="related-links-title" id="notfound-links">Pages les plus consultées</h2>
    <ul class="related-links-list list-unstyled">
      @foreach($suggested as $r)
        @php([$label, $hint] = \App\Support\InternalLinks::page($r))
        <li><a href="{{ route($r) }}">{{ $label }}</a><span class="related-links-hint">{{ $hint }}</span></li>
      @endforeach
    </ul>
  </div>
</section>
@endsection
