@extends('admin.layouts.app')

@section('title', 'Pages')

@section('content')
<div class="container-fluid">
    <div class="py-3 d-flex align-items-sm-center flex-sm-row flex-column">
        <div class="flex-grow-1">
            <h4 class="fs-18 fw-semibold m-0">Pages du site</h4>
            <small class="text-muted">Pages libres (mentions, partenaires, annonces...) modifiables sans toucher au code.</small>
        </div>
        <a href="{{ route('admin.cms-pages.create') }}" class="btn btn-primary btn-sm">Nouvelle page</a>
    </div>

    @if(session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif

    <div class="card">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-centered table-hover mb-0">
                    <thead class="text-muted table-light">
                        <tr><th>Titre</th><th>Adresse</th><th>État</th><th>Mise à jour</th><th style="width: 160px;">Actions</th></tr>
                    </thead>
                    <tbody>
                        @forelse($pages as $page)
                            <tr>
                                <td>{{ $page->title }}</td>
                                <td><code>/page/{{ $page->slug }}</code></td>
                                <td>
                                    <span class="badge {{ $page->is_published ? 'bg-success' : 'bg-secondary' }}">{{ $page->is_published ? 'Publiée' : 'Brouillon' }}</span>
                                    @if($page->show_in_footer)<span class="badge bg-info">Pied de page</span>@endif
                                </td>
                                <td>{{ $page->updated_at->format('d/m/Y H:i') }}</td>
                                <td class="d-flex gap-1">
                                    <a href="{{ route('admin.cms-pages.edit', $page) }}" class="btn btn-primary btn-sm">Modifier</a>
                                    <form action="{{ route('admin.cms-pages.destroy', $page) }}" method="POST" onsubmit="return confirm('Supprimer cette page ?');">
                                        @csrf @method('DELETE')
                                        <button class="btn btn-danger btn-sm">Suppr.</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="5" class="text-center p-4">Aucune page pour le moment.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
