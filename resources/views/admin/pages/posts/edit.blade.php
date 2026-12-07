{{-- Fichier: resources/views/admin/pages/posts/edit.blade.php --}}
@extends('admin.layouts.app')
@section('title', 'Modifier l\'Actualité')

@section('content')
<div class="container-fluid">
    <div class="py-3"><h2 class="fs-18 fw-semibold m-0">Modifier l'article : {{ $post->title }}</h2></div>

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul>@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
        </div>
    @endif

    <div class="card">
        <div class="card-body">
            <form action="{{ route('admin.posts.update', $post->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                
                <div class="row">
                    <div class="col-md-8">
                        <div class="mb-3">
                            <label for="title" class="form-label">Titre de l'article</label>
                            <input type="text" class="form-control" id="title" name="title" value="{{ old('title', $post->title) }}" required>
                        </div>
                        <div class="mb-3">
                            <label for="content" class="form-label">Contenu</label>
                            <x-admin.rich-editor name="content" :value="old('content', $post->content)" />
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="mb-3">
                            <label for="category_id" class="form-label">Catégorie</label>
                            <select class="form-select" id="category_id" name="category_id" required>
                                @foreach($categories as $category)
                                    <option value="{{ $category->id }}" @if(old('category_id', $post->category_id) == $category->id) selected @endif>{{ $category->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="mb-3">
                            <label for="published_at" class="form-label">Date de publication</label>
                            <input type="datetime-local" class="form-control" id="published_at" name="published_at" value="{{ old('published_at', $post->published_at?->format('Y-m-d\TH:i')) }}">
                            <div class="form-text">Laissez vide pour publier immédiatement. Une date future programme l'article.</div>
                        </div>
                        <div class="mb-3">
                            <label for="image" class="form-label">Image à la une</label>
                            <input class="form-control" type="file" id="image" name="image">
                            @if($post->image)
                                <div class="mt-2">
                                    <img src="{{ asset('storage/' . $post->image) }}" alt="Image actuelle" style="max-height: 100px; border-radius: 5px;">
                                    <small class="d-block text-muted">Image actuelle. Télécharger un nouveau fichier la remplacera.</small>
                                </div>
                            @endif
                        </div>

                        <div class="mt-4 pt-3 border-top">
                             <h3 class="card-title mb-3 fs-16">Optimisation SEO</h3>
                             <div class="mb-3">
                                <label for="meta_title" class="form-label">Meta Titre</label>
                                <input type="text" class="form-control" id="meta_title" name="meta_title" value="{{ old('meta_title', $post->meta_title) }}">
                            </div>
                            <div class="mb-3">
                                <label for="meta_description" class="form-label">Meta Description</label>
                                <textarea class="form-control" id="meta_description" name="meta_description" rows="3">{{ old('meta_description', $post->meta_description) }}</textarea>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="mt-3">
                    <button type="submit" class="btn btn-primary">Mettre à jour l'article</button>
                    <a href="{{ route('admin.posts.index') }}" class="btn btn-secondary">Annuler</a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

