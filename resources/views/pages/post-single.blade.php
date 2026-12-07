@extends('layouts.app')

{{-- Utilisation dynamique des données SEO ! --}}
@section('title', $post->meta_title ?? $post->title)
@section('description', $post->meta_description ?? '')

@section('content')
    {{-- Mettez ici le HTML pour afficher votre article --}}
    <section class="pt-120 pb-80">
        <div class="container">
            <div class="row">
                <div class="col-md-8 offset-md-2">
                    <h1>{{ $post->title }}</h1>
                    <p class="text-muted">Publié le {{ $post->created_at->format('d M Y') }} dans <a href="#">{{ $post->category->name }}</a></p>
                    
                    @if($post->image)
                        <img src="{{ asset('storage/' . $post->image) }}" alt="{{ $post->title }}" class="img-fluid rounded mb-4" title="{{ $post->title }}" loading="lazy" decoding="async">
                    @endif

                    <div class="rich-content">
                        {!! \App\Support\RichText::sanitize($post->content) !!}
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection