@extends('admin.layouts.app')
@section('title', 'Créer un Album')

@section('content')
<div class="container-fluid">
    <div class="py-3"><h4 class="fs-18 fw-semibold m-0">Créer un nouvel album</h4></div>
    @if ($errors->any())<div class="alert alert-danger">...</div>@endif
    <div class="card">
        <div class="card-body">
            <form action="{{ route('admin.albums.store') }}" method="POST">
                @csrf
                <div class="mb-3">
                    <label for="title" class="form-label">Titre de l'album</label>
                    <input type="text" class="form-control" id="title" name="title" value="{{ old('title') }}" required>
                </div>
                <button type="submit" class="btn btn-primary">Créer l'album</button>
                <a href="{{ route('admin.albums.index') }}" class="btn btn-secondary">Annuler</a>
            </form>
        </div>
    </div>
</div>
@endsection