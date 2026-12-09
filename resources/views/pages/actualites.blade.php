@extends('layouts.app')

@section('title', 'Actualités & Réflexions')
@section('description', 'Suivez les actualités, réflexions et annonces de l\'ONG ERABA. Découvrez nos articles sur les enseignements, la vie de la communauté et les événements au sanctuaire.')

@section('content')

    {{-- ========================
       page title 
    =========================== --}}
    <section class="page-title-layout1 page-title-light text-center bg-overlay">
      <div class="bg-img"><img width="1600" height="492" loading="lazy" decoding="async" src="{{ asset('assets/images/page-titles/13.webp') }}" alt="Un livre ancien ouvert sur une table en bois" title="Un livre ancien ouvert sur une table en bois"></div>
      <div class="container">
        <div class="row">
          <div class="col-12 col-xl-6 offset-xl-3">
            <h1 class="pagetitle-heading">Actualités & Réflexions</h1>
            <p class="pagetitle-desc">Le cœur vivant d'ERABA. Partages, annonces et approfondissements de nos enseignements pour nourrir votre chemin spirituel.</p>
            <nav aria-label="Fil d\'Ariane">
              <ol class="breadcrumb d-flex justify-content-center align-items-center mt-90 mb-0">
                <li class="breadcrumb-item"><a href="{{ route('home') }}">Accueil</a></li>
                <li class="breadcrumb-item active" aria-current="page">Actualités</li>
              </ol>
            </nav>
          </div>
        </div>
      </div>
    </section>

    {{-- ======================
      Blog Grid
    ========================= --}}
    <section class="blog-layout1">
      <div class="container">
        <div class="row">

            @forelse ($posts as $post)
            {{-- Article #{{ $loop->iteration }} --}}
            <div class="col-sm-12 col-md-6 col-lg-4">
                <div class="post-item">
                <div class="post-img">
                    <div class="post-meta-cat">
                        {{-- On affiche la catégorie de l'article --}}
                        <a href="#">{{ $post->category->name ?? 'Non classé' }}</a>
                    </div>
                    <a href="{{ route('posts.show', $post->slug) }}">
                    {{-- Si l'article a une image, on l'affiche --}}
                    @if($post->image)
                        <img src="{{ asset('storage/' . $post->image) }}" alt="{{ $post->title }}" loading="lazy" title="{{ $post->title }}">
                    @else
                        {{-- Sinon, on affiche une image par défaut --}}
                        <img width="400" height="267" loading="lazy" decoding="async" src="{{ asset('assets/images/blog/grid/1.webp') }}" alt="{{ $post->title }}" title="{{ $post->title }}">
                    @endif
                    </a>
                    <a href="{{ route('posts.show', $post->slug) }}" class="btn btn-primary btn-more"><span>Lire la Suite</span><i class="icon-arrow-right-up"></i></a>
                </div>
                <div class="post-body">
                    <h2 class="post-title"><a href="{{ route('posts.show', $post->slug) }}">{{ $post->title }}</a></h2>
                    <p class="post-desc">{{ Str::limit(strip_tags($post->content), 150) }}</p>
                    <div class="post-meta d-flex align-items-center">
                        <span class="post-meta-date">{{ $post->created_at->format('d M, Y') }}</span>
                        {{-- Vous pouvez ajouter un nom d'auteur au modèle 'Post' si vous le souhaitez --}}
                        <a class="post-meta-author" href="#">ERABA</a>
                    </div>
                </div>
                </div>
            </div>
            @empty
            <div class="col-12">
                <div class="alert alert-info text-center py-5">
                    <h2 class="hs-4">Aucune actualité à afficher pour le moment.</h2>
                    <p>Revenez bientôt pour découvrir nos dernières réflexions et annonces.</p>
                </div>
            </div>
            @endforelse

        </div>{{-- /.row --}}

        <div class="row">
          <div class="col-12 text-center">
            <nav class="pagination-area">
              {{-- Cette ligne va générer les liens de pagination (1, 2, 3...) stylisés par Laravel --}}
              {{ $posts->links() }}
            </nav>
          </div>{{-- /.col-12 --}}
        </div>{{-- /.row --}}

      </div>{{-- /.container --}}
    </section>{{-- /.blog Grid --}}

@endsection