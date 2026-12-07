@extends('admin.layouts.app')
@section('title', 'Renommer l\'Album')

@section('content')
<div class="container-fluid">
    <div class="py-3"><h4 class="fs-18 fw-semibold m-0">Renommer : {{ $album->title }}</h4></div>
    @if ($errors->any())<div class="alert alert-danger">...</div>@endif
    <div class="card">
        <div class="card-body">
            <form action="{{ route('admin.albums.update', $album->id) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="mb-3">
                    <label for="title" class="form-label">Nouveau titre de l'album</label>
                    <input type="text" class="form-control" id="title" name="title" value="{{ old('title', $album->title) }}" required>
                </div>
                <button type="submit" class="btn btn-primary">Mettre à jour</button>
                <a href="{{ route('admin.albums.index') }}" class="btn btn-secondary">Annuler</a>
            </form>
        </div>
    </div>
</div>
@endsection