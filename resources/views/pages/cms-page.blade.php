@extends('layouts.app')

@section('title', $page->meta_title ?: $page->title)
@section('description', $page->meta_description ?? '')
@if($page->image)
@section('og_image', $page->image)
@endif

@section('content')
    <section class="page-title-layout1 page-title-light text-center bg-overlay">
      <div class="bg-img"><img width="1600" height="1200" loading="lazy" decoding="async" src="{{ asset('assets/images/page-titles/1.webp') }}" alt="" role="presentation"></div>
      <div class="container">
        <div class="row">
          <div class="col-12 col-xl-8 offset-xl-2">
            <h1 class="pagetitle-heading">{{ $page->title }}</h1>
            <nav aria-label="Fil d'Ariane">
              <ol class="breadcrumb d-flex align-items-center justify-content-center mt-60 mb-0">
                <li class="breadcrumb-item"><a href="{{ route('home') }}">Accueil</a></li>
                <li class="breadcrumb-item active" aria-current="page">{{ $page->title }}</li>
              </ol>
            </nav>
          </div>
        </div>
      </div>
    </section>

    <section class="pt-80 pb-80">
      <div class="container">
        <div class="row">
          <div class="col-lg-8 offset-lg-2 rich-content">
            {!! \App\Support\RichText::sanitize($page->content) !!}
          </div>
        </div>
      </div>
    </section>
@endsection
