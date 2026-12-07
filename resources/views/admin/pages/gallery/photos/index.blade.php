@extends('admin.layouts.app')
@section('title', 'Gérer l\'Album : ' . $album->title)

@section('content')
<div class="container-fluid">
    <div class="py-3 d-flex justify-content-between align-items-center">
        <h2 class="fs-18 fw-semibold m-0">Gérer l'album : <strong>{{ $album->title }}</strong></h2>
        <a href="{{ route('admin.albums.index') }}" class="btn btn-secondary"><i class="mdi mdi-arrow-left"></i> Retour aux albums</a>
    </div>

    @if(session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif
    @if ($errors->any())
        <div class="alert alert-danger">
            <strong>Oups! Une erreur est survenue lors de l'upload.</strong>
            <ul>@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
        </div>
    @endif

    <!-- Formulaire d'upload -->
    <div class="card">
        <div class="card-body">
            <h3 class="card-title mb-3 fs-16">Ajouter des photos</h3>
            <form action="{{ route('admin.photos.store', $album->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="mb-3">
                    <label for="photos" class="form-label">Sélectionner une ou plusieurs images</label>
                    <input class="form-control" type="file" id="photos" name="photos[]" multiple required>
                </div>
                <button type="submit" class="btn btn-primary">Uploader les photos</button>
            </form>
        </div>
    </div>

    <!-- Galerie des photos existantes -->
    <div class="card">
        <div class="card-body">
            <h3 class="card-title mb-3 fs-16">Photos dans l'album ({{ $album->photos->count() }})</h3>
            <div class="row">
                @forelse($album->photos as $photo)
                    <div class="col-md-3 mb-3">
                        <div class="position-relative">
                            <img src="{{ asset('storage/' . $photo->path) }}" alt="Photo" class="img-fluid rounded">
                            <form action="{{ route('admin.photos.destroy', $photo->id) }}" method="POST" class="position-absolute top-0 end-0 m-1" onsubmit="return confirm('Confirmer la suppression ?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-sm rounded-circle">&times;</button>
                            </form>
                        </div>
                    </div>
                @empty
                    <p class="text-center">Cet album est vide. Uploadez des photos ci-dessus.</p>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection