{{-- Fichier: resources/views/admin/pages/categories/index.blade.php --}}
@extends('admin.layouts.app')
@section('title', 'Gestion des Catégories')

@section('content')
<div class="container-fluid">
    <div class="py-3 d-flex justify-content-between align-items-center">
        <h4 class="fs-18 fw-semibold m-0">Catégories d'Actualités</h4>
        <a href="{{ route('admin.categories.create') }}" class="btn btn-primary"><i class="mdi mdi-plus"></i> Ajouter une catégorie</a>
    </div>

    @if(session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif
    @if(session('error'))<div class="alert alert-danger">{{ session('error') }}</div>@endif

    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-centered table-hover mb-0">
                            <thead>
                                <tr>
                                    <th>Nom de la Catégorie</th>
                                    <th>Slug (URL)</th>
                                    <th>Nombre d'articles</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($categories as $category)
                                <tr>
                                    <td>{{ $category->name }}</td>
                                    <td>{{ $category->slug }}</td>
                                    <td>{{ $category->posts_count }}</td>
                                    <td class="d-flex">
                                        <a href="{{ route('admin.categories.edit', $category->id) }}" class="btn btn-primary btn-sm me-1">Modifier</a>
                                        <form action="{{ route('admin.categories.destroy', $category->id) }}" method="POST" onsubmit="return confirm('Confirmer la suppression ?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-danger btn-sm">Suppr.</button>
                                        </form>
                                    </td>
                                </tr>
                                @empty
                                <tr><td colspan="4" class="text-center p-4">Aucune catégorie pour le moment.</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection