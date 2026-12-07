@extends('admin.layouts.app')
@section('title', 'Gestion de la Galerie')

@section('content')
<div class="container-fluid">
    <div class="py-3 d-flex justify-content-between align-items-center">
        <h2 class="fs-18 fw-semibold m-0">Albums de la Galerie</h2>
        <a href="{{ route('admin.albums.create') }}" class="btn btn-primary"><i class="mdi mdi-plus"></i> Créer un album</a>
    </div>

    @if(session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif
    @if(session('error'))<div class="alert alert-danger">{{ session('error') }}</div>@endif

    <div class="card">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-centered table-hover mb-0">
                    <thead><tr><th>Titre de l'Album</th><th>Nombre de photos</th><th>Actions</th></tr></thead>
                    <tbody>
                        @forelse ($albums as $album)
                        <tr>
                            <td>{{ $album->title }}</td>
                            <td>{{ $album->photos_count }}</td>
                            <td class="d-flex">
                                <a href="{{ route('admin.photos.index', $album->id) }}" class="btn btn-info btn-sm me-1">Gérer les photos</a>
                                <a href="{{ route('admin.albums.edit', $album->id) }}" class="btn btn-primary btn-sm me-1">Renommer</a>
                                <form action="{{ route('admin.albums.destroy', $album->id) }}" method="POST" onsubmit="return confirm('Attention ! Supprimer cet album supprimera DÉFINITIVEMENT toutes les photos qu\'il contient. Confirmer ?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm">Suppr.</button>
                                </form>
                            </td>
                        </tr>
                        @empty
                        <tr><td colspan="3" class="text-center p-4">Aucun album pour le moment.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection