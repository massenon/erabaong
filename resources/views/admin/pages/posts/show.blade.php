{{-- Fichier: resources/views/admin/pages/posts/show.blade.php --}}
@extends('admin.layouts.app')
@section('title', 'Détail de l\'Article')

@section('content')
<div class="container-fluid">

    <div class="py-3 d-flex align-items-sm-center flex-sm-row flex-column">
        <div class="flex-grow-1">
            <h2 class="fs-18 fw-semibold m-0">Détail de l'Article</h2>
        </div>
        <div class="flex-shrink-0">
            <a href="{{ route('admin.posts.index') }}" class="btn btn-secondary btn-sm me-1">
                <i class="mdi mdi-arrow-left"></i> Retour à la liste
            </a>
            <a href="{{ route('admin.posts.edit', $post->id) }}" class="btn btn-primary btn-sm me-1">
                <i class="mdi mdi-pencil"></i> Modifier
            </a>
            <form action="{{ route('admin.posts.destroy', $post->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Confirmer la suppression ?');">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-danger btn-sm"><i class="mdi mdi-trash-can"></i> Supprimer</button>
            </form>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-8">
            <div class="card">
                <div class="card-body">
                    @if($post->image)
                    <img src="{{ asset('storage/' . $post->image) }}" alt="{{ $post->title }}" class="img-fluid rounded mb-4" style="max-height: 400px; width: 100%; object-fit: cover;">
                    @endif
                    
                    <h3 class="card-title mb-3">{{ $post->title }}</h3>

                    <div class="post-content">
                        {!! nl2br(e($post->content)) !!}
                    </div>
                </div>
            </div>
        </div>
        <div class="col-lg-4">
            <div class="card">
                <div class="card-body">
                    <h3 class="card-title mb-3 fs-16">Informations</h3>
                    <div class="d-flex mb-3">
                        <i data-feather="grid" class="me-2 text-muted"></i>
                        <div>
                            <h6 class="m-0">Catégorie</h6>
                            <p class="m-0">{{ $post->category->name ?? 'N/A' }}</p>
                        </div>
                    </div>
                    <div class="d-flex mb-3">
                        <i data-feather="calendar" class="me-2 text-muted"></i>
                        <div>
                            <h6 class="m-0">Date de Création</h6>
                            <p class="m-0">{{ $post->created_at->format('d/m/Y à H:i') }}</p>
                        </div>
                    </div>
                    <div class="d-flex mb-3">
                        <i data-feather="eye" class="me-2 text-muted"></i>
                        <div>
                            <h6 class="m-0">Nombre de Vues</h6>
                            <p class="m-0">{{ $post->visits_count }}</p>
                        </div>
                    </div>
                     <div class="d-flex mb-3">
                        <i data-feather="link" class="me-2 text-muted"></i>
                        <div>
                            <h6 class="m-0">Lien Public</h6>
                            <p class="m-0"><a href="{{ route('posts.show', $post->slug) }}" target="_blank">Voir l'article</a></p>
                        </div>
                    </div>
                </div>
            </div>
            <div class="card">
                 <div class="card-body">
                    <h3 class="card-title mb-3 fs-16">Informations SEO</h3>
                     <div class="mb-3">
                        <h6 class="m-0">Meta Titre</h6>
                        <p class="m-0 text-muted">{{ $post->meta_title }}</p>
                    </div>
                     <div>
                        <h6 class="m-0">Meta Description</h6>
                        <p class="m-0 text-muted">{{ $post->meta_description }}</p>
                    </div>
                 </div>
            </div>
        </div>
    </div>
</div>
@endsection