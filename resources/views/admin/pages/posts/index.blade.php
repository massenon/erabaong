{{-- Fichier: resources/views/admin/pages/posts/index.blade.php --}}
@extends('admin.layouts.app')
@section('title', 'Gestion des Actualités')

@section('content')
<div class="container-fluid">
    <div class="py-3 d-flex justify-content-between align-items-center">
        <h4 class="fs-18 fw-semibold m-0">Actualités</h4>
        <a href="{{ route('admin.posts.create') }}" class="btn btn-primary"><i class="mdi mdi-plus"></i> Ajouter un article</a>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="card">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-centered table-hover mb-0">
                    <thead>
                        <tr>
                            <th>Titre</th>
                            <th>Catégorie</th>
                            <th>Date de création</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($posts as $post)
                        <tr>
                            <td>{{ $post->title }}</td>
                            <td><span class="badge bg-secondary">{{ $post->category->name ?? 'N/A' }}</span></td>
                            <td>{{ $post->created_at->format('d/m/Y') }}</td>
                            <td class="d-flex">
                                
                                <a href="{{ route('admin.posts.show', $post->id) }}" class="btn btn-light btn-sm me-1">Voir</a>

                                <a href="{{ route('admin.posts.edit', $post->id) }}" class="btn btn-primary btn-sm me-1">Modifier</a>
                                
                                <form action="{{ route('admin.posts.destroy', $post->id) }}" method="POST" onsubmit="return confirm('Confirmer la suppression ?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm">Suppr.</button>
                                </form>
                            </td>
                        </tr>
                        @empty
                        <tr><td colspan="4" class="text-center p-4">Aucun article pour le moment.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection