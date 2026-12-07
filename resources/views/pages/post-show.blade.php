@extends('layouts.app')

{{-- On utilise les données SEO dynamiques de l'article --}}
@section('title', $post->meta_title ?? $post->title)
@section('description', $post->meta_description ?? '')
@section('og_type', 'article')
@if($post->image)
@section('og_image', $post->image)
@endif

@push('og_meta')
<meta property="article:published_time" content="{{ ($post->published_at ?? $post->created_at)->toIso8601String() }}">
<meta property="article:modified_time" content="{{ $post->updated_at->toIso8601String() }}">
<meta property="article:section" content="{{ $post->category->name ?? 'Actualités' }}">
@endpush

@push('jsonld')
<script type="application/ld+json">{!! \App\Support\Seo::jsonLd([[
    '@type' => 'BlogPosting',
    'headline' => \Illuminate\Support\Str::limit($post->title, 110, ''),
    'description' => \App\Support\Seo::description($post->meta_description),
    'image' => \App\Support\Seo::imageUrl($post->image),
    'datePublished' => ($post->published_at ?? $post->created_at)->toIso8601String(),
    'dateModified' => $post->updated_at->toIso8601String(),
    'inLanguage' => 'fr',
    'mainEntityOfPage' => url()->current(),
    'author' => ['@id' => url('/') . '#organization'],
    'publisher' => ['@id' => url('/') . '#organization'],
]]) !!}</script>
@endpush

@section('content')

    <!-- ========================
       page title 
    =========================== -->
    <section class="page-title-layout1 page-title-light text-center bg-overlay">
      <div class="bg-img"><img src="{{ asset('assets/images/page-titles/13.jpg') }}" alt="Page d'actualités" title="Page d'actualités"></div>
      <div class="container">
        <div class="row">
          <div class="col-12 col-xl-8 offset-xl-2">
            <h1 class="pagetitle-heading">{{ $post->title }}</h1>
            <nav>
              <ol class="breadcrumb d-flex justify-content-center align-items-center mt-90 mb-0">
                <li class="breadcrumb-item"><a href="{{ route('home') }}">Accueil</a></li>
                <li class="breadcrumb-item"><a href="{{ route('actualites') }}">Actualités</a></li>
                <li class="breadcrumb-item active" aria-current="page">{{ Str::limit($post->title, 30) }}</li>
              </ol>
            </nav>
          </div>
        </div>
      </div>
    </section>

    <!-- ======================
      Blog Single
    ========================= -->
    <section class="blog blog-single pt-120 pb-80">
      <div class="container">
        <div class="row">
          <div class="col-sm-12 col-md-12 col-lg-8">
            <div class="post-item mb-0">
              <div class="post-img">
                @if($post->image)
                    <img src="{{ asset('storage/' . $post->image) }}" alt="{{ $post->title }}" loading="lazy" title="{{ $post->title }}">
                @endif
              </div><!-- /.post-img -->
              <div class="post-body">
                <div class="post-meta d-flex align-items-center mb-20">
                  <div class="post-meta-cat">
                    <a href="#">{{ $post->category->name ?? 'Non classé' }}</a>
                  </div><!-- /.post-meta-cat -->
                  <span class="post-meta-date">{{ $post->created_at->format('d M, Y') }}</span>
                  <a class="post-meta-author" href="#">Par ERABA</a>
                </div><!-- /.post-meta -->
                <h1 class="post-title">{{ $post->title }}</h1>
                <div class="post-content rich-content">
                    {!! \App\Support\RichText::sanitize($post->content) !!}
                </div><!-- /.post-content -->
              </div><!-- /.post-body -->
            </div><!-- /.post-item -->
            
            <div class="widget-nav d-flex justify-content-between mb-40">
              {{-- Logique pour afficher l'article précédent/suivant (facultatif mais pro) --}}
              @php
                $previous = \App\Models\Post::published()->where('id', '<', $post->id)->orderBy('id','desc')->first();
                $next = \App\Models\Post::published()->where('id', '>', $post->id)->orderBy('id','asc')->first();
              @endphp

              @if($previous)
              <a href="{{ route('posts.show', $previous->slug) }}" class="widget-nav-prev d-flex align-items-center">
                <div class="widget-nav-icon"><i class="icon-arrow-left"></i></div>
                <div class="widget-nav-content">
                  <span>Article Précédent</span>
                  <h5 class="widget-nav-title mb-0">{{ Str::limit($previous->title, 25) }}</h5>
                </div>
              </a>
              @endif

              @if($next)
              <a href="{{ route('posts.show', $next->slug) }}" class="widget-nav-next d-flex align-items-center">
                <div class="widget-nav-content">
                  <span>Article Suivant</span>
                  <h5 class="widget-nav-title mb-0">{{ Str::limit($next->title, 25) }}</h5>
                </div>
                <div class="widget-nav-icon"><i class="icon-arrow-right-up"></i></div>
              </a>
              @endif
            </div>

          </div><!-- /.col-lg-8 -->
          <div class="col-sm-12 col-md-12 col-lg-4">
            <aside class="sidebar">
              <!-- Search -->
              <div class="widget widget-search">
                <h5 class="widget-title">Rechercher</h5>
                <div class="widget-content">
                  <form class="widget-search-form">
                    <input type="text" class="form-control" placeholder="Rechercher...">
                    <button class="widget-search-btn" type="submit"><i class="icon-search"></i></button>
                  </form>
                </div>
              </div><!-- /.widget-search -->

              <!-- Articles Récents -->
              <div class="widget widget-posts">
                <h5 class="widget-title">Articles Récents</h5>
                <div class="widget-content">
                  @forelse ($recentPosts as $recentPost)
                  <div class="post-item-sm">
                    <div class="post-img">
                      <a href="{{ route('posts.show', $recentPost->slug) }}">
                         @if($recentPost->image)
                            <img src="{{ asset('storage/' . $recentPost->image) }}" alt="{{ $recentPost->title }}" class="rounded" loading="lazy" title="{{ $recentPost->title }}">
                         @else
                            <img src="{{ asset('assets/images/blog/grid/1.jpg') }}" alt="{{ $recentPost->title }}" class="rounded" loading="lazy" title="{{ $recentPost->title }}">
                         @endif
                      </a>
                    </div>
                    <div class="post-body">
                      <h6 class="post-title"><a href="{{ route('posts.show', $recentPost->slug) }}">{{ $recentPost->title }}</a></h6>
                      <span class="post-meta-date">{{ $recentPost->created_at->format('d M, Y') }}</span>
                    </div>
                  </div>
                  @empty
                  <p>Aucun autre article à afficher.</p>
                  @endforelse
                </div>
              </div><!-- /.widget-posts -->

              <!-- Catégories -->
              @php
                $categories = \App\Models\Category::withCount('posts')->get();
              @endphp
              <div class="widget widget-categories">
                <h5 class="widget-title">Catégories</h5>
                <div class="widget-content">
                  <ul class="list-unstyled mb-0">
                    @foreach($categories as $category)
                        <li><a href="#"><span class="cat-name">{{ $category->name }}</span><span class="cat-count">({{ $category->posts_count }})</span></a></li>
                    @endforeach
                  </ul>
                </div>
              </div><!-- /.widget-categories -->
              
            </aside><!-- /.sidebar -->
          </div><!-- /.col-lg-4 -->
        </div><!-- /.row -->
      </div><!-- /.container -->
    </section><!-- /.blog Single -->

@endsection