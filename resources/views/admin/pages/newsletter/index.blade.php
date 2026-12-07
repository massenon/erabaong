@extends('admin.layouts.app')

@section('title', 'Newsletter')

@section('content')
<div class="container-fluid">

    <div class="py-3 d-flex align-items-sm-center flex-sm-row flex-column">
        <div class="flex-grow-1">
            <h4 class="fs-18 fw-semibold m-0">Inscrits à la newsletter <span class="badge bg-success">{{ $activeCount }} actifs</span></h4>
        </div>
        <a href="{{ route('admin.campaigns.index') }}" class="btn btn-primary btn-sm me-2">Campagnes</a>
        <a href="{{ route('admin.newsletter.export', ['state' => request('state')]) }}" class="btn btn-success btn-sm">
            <i class="mdi mdi-download"></i> Exporter en CSV
        </a>
    </div>

    <div class="card">
        <div class="card-body">
            @if(session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif

            <form method="GET" class="row g-2 mb-3">
                <div class="col-md-5">
                    <input type="search" name="q" value="{{ request('q') }}" class="form-control form-control-sm" placeholder="Rechercher une adresse e-mail" aria-label="Rechercher une adresse e-mail">
                </div>
                <div class="col-md-3">
                    <select name="state" class="form-select form-select-sm" aria-label="Filtrer par état">
                        <option value="">Tous</option>
                        <option value="active" @selected(request('state') === 'active')>Inscrits</option>
                        <option value="unsubscribed" @selected(request('state') === 'unsubscribed')>Désinscrits</option>
                    </select>
                </div>
                <div class="col-md-2"><button class="btn btn-primary btn-sm w-100">Filtrer</button></div>
            </form>

            <div class="table-responsive">
                <table class="table table-centered table-hover mb-0">
                    <thead class="text-muted table-light">
                        <tr>
                            <th>Inscrit le</th>
                            <th>Email</th>
                            <th>Page d'origine</th>
                            <th>État</th>
                            <th style="width: 90px;">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($subscribers as $subscriber)
                            <tr>
                                <td>{{ $subscriber->subscribed_at?->format('d/m/Y H:i') }}</td>
                                <td>{{ $subscriber->email }}</td>
                                <td>{{ $subscriber->source_url }}</td>
                                <td>
                                    @if($subscriber->isActive())
                                        <span class="badge bg-success">Inscrit</span>
                                    @else
                                        <span class="badge bg-secondary">Désinscrit</span>
                                    @endif
                                </td>
                                <td>
                                    <form action="{{ route('admin.newsletter.destroy', $subscriber) }}" method="POST" onsubmit="return confirm('Supprimer définitivement cet abonné ?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-sm">Suppr.</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="5" class="text-center p-4">Aucun abonné pour le moment.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-3">{{ $subscribers->links() }}</div>
        </div>
    </div>
</div>
@endsection
