{{-- Fichier: resources/views/admin/pages/categories/create.blade.php --}}
@extends('admin.layouts.app')
@section('title', 'Créer une Catégorie')

@section('content')
<div class="container-fluid">
    <div class="py-3"><h4 class="fs-18 fw-semibold m-0">Ajouter une nouvelle catégorie</h4></div>
    @if ($errors->any())
        <div class="alert alert-danger"><ul>@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>
    @endif
    <div class="card">
        <div class="card-body">
            <form action="{{ route('admin.categories.store') }}" method="POST">
                @csrf
                <div class="mb-3">
                    <label for="name" class="form-label">Nom de la catégorie</label>
                    <input type="text" class="form-control" id="name" name="name" value="{{ old('name') }}" required>
                </div>
                <button type="submit" class="btn btn-primary">Créer</button>
                <a href="{{ route('admin.categories.index') }}" class="btn btn-secondary">Annuler</a>
            </form>
        </div>
    </div>
</div>
@endsection