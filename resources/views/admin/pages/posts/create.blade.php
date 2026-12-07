{{-- Fichier: resources/views/admin/pages/posts/create.blade.php --}}
@extends('admin.layouts.app')
@section('title', 'Ajouter une Actualité')

@section('content')
<div class="container-fluid">
    <div class="py-3"><h2 class="fs-18 fw-semibold m-0">Ajouter l'article</h2></div>

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul>@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
        </div>
    @endif

    <div class="card">
        <div class="card-body">
            <form action="{{ route('admin.posts.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="row">
                    <div class="col-md-8">
                        {{-- Titre et Contenu de l'article --}}
                        <div class="mb-3">
                            <label for="title" class="form-label">Titre de l'article</label>
                            <input type="text" class="form-control" id="title" name="title" value="{{ old('title') }}" required>
                        </div>
                        <div class="mb-3">
                            <label for="content" class="form-label">Contenu</label>
                            <x-admin.rich-editor name="content" :value="old('content', '')" />
                        </div>
                    </div>
                    <div class="col-md-4">
                        {{-- Colonne de droite avec les options --}}
                        <div class="mb-3">
                            <label for="category_id" class="form-label">Catégorie</label>
                            <select name="category_id" id="category_id" class="form-control" required>
                                <option value="">Sélectionner...</option>
                                    @foreach($categories as $id => $name)
                                        <option value="{{ $id }}" @selected(old('category_id') == $id)>{{ $name }}</option>
                                    @endforeach
                            </select>
                        </div>
                        <div class="mb-3">
                            <label for="published_at" class="form-label">Date de publication</label>
                            <input type="datetime-local" class="form-control" id="published_at" name="published_at" value="{{ old('published_at', '') }}">
                            <div class="form-text">Laissez vide pour publier immédiatement. Une date future programme l'article.</div>
                        </div>
                        <div class="mb-3">
                            <label for="image" class="form-label">Image à la une</label>
                            <input class="form-control" type="file" id="image" name="image">
                        </div>

                        {{-- =============================================== --}}
                        {{-- === NOUVEAU BLOC POUR LE SEO === --}}
                        {{-- =============================================== --}}
                        <div class="mt-4 pt-3 border-top">
                             <h3 class="card-title mb-3 fs-16">Optimisation SEO</h3>
                             <div class="mb-3">
                                <label for="meta_title" class="form-label">Meta Titre</label>
                                <input type="text" class="form-control" id="meta_title" name="meta_title" value="{{ old('meta_title') }}">
                                <small class="form-text text-muted">Si laissé vide, le titre de l'article sera utilisé.</small>
                            </div>
                            <div class="mb-3">
                                <label for="meta_description" class="form-label">Meta Description</label>
                                <textarea class="form-control" id="meta_description" name="meta_description" rows="3">{{ old('meta_description') }}</textarea>
                                <small class="form-text text-muted">Si laissée vide, un extrait du contenu sera généré.</small>
                            </div>
                        </div>
                        {{-- =============================================== --}}
                        {{-- === FIN DU BLOC SEO === --}}
                        {{-- =============================================== --}}

                    </div>
                </div>
                <div class="mt-3">
                    <button type="submit" class="btn btn-primary">Publier l'article</button>
                    <a href="{{ route('admin.posts.index') }}" class="btn btn-secondary">Annuler</a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
