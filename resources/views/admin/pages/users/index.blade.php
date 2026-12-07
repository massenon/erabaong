
@extends('admin.layouts.app')
@section('title', 'Gestion des Administrateurs')

@section('content')
<div class="container-fluid">
    <div class="py-3 d-flex justify-content-between align-items-center">
        <h2 class="fs-18 fw-semibold m-0">Gestion des Administrateurs</h2>
        <a href="{{ route('admin.users.create') }}" class="btn btn-primary"><i class="mdi mdi-plus"></i> Ajouter un Administrateur</a>
    </div>

    @if(session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif
    @if(session('error'))<div class="alert alert-danger">{{ session('error') }}</div>@endif

    <div class="card">
        <div class="card-body">
            <div class="row mb-3">
                <div class="col-md-4">
                    <form action="{{ route('admin.users.index') }}" method="GET">
                        <div class="input-group">
                            <input type="text" name="q" class="form-control" placeholder="Rechercher par nom ou email..." value="{{ request()->get('q') }}">
                            <button class="btn btn-primary" type="submit" aria-label="Rechercher"><i class="mdi mdi-magnify" aria-hidden="true"></i></button>
                        </div>
                    </form>
                </div>
            </div>
            <div class="table-responsive">
                <table class="table table-centered table-hover mb-0">
                    <thead>
                        <tr>
                            <th>Avatar</th>
                            <th>Nom</th>
                            <th>Email</th>
                            <th>Rôle</th>
                            <th>Créé le</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($users as $user)
                        <tr>
                            <td>
                                @if($user->avatar)
                                    <img src="{{ asset('storage/' . $user->avatar) }}" alt="{{ $user->name }}" class="rounded-circle" height="40" width="40">
                                @else
                                    <img src="{{ asset('admin-assets/images/users/user-13.jpg') }}" alt="Avatar par défaut" class="rounded-circle" height="40" width="40">
                                @endif
                            </td>
                            <td>{{ $user->name }}</td>
                            <td>{{ $user->email }}</td>
                            <td><span class="badge bg-primary">{{ $user->role }}</span></td>
                            <td>{{ $user->created_at->format('d/m/Y') }}</td>
                            <td class="d-flex">
                                <a href="{{ route('admin.users.edit', $user->id) }}" class="btn btn-primary btn-sm me-1">Modifier</a>
                                @if(auth()->id() !== $user->id && $user->id !== 1) {{-- Sécurité améliorée pour ne pas supprimer l'utilisateur #1 --}}
                                <form action="{{ route('admin.users.destroy', $user->id) }}" method="POST" onsubmit="return confirm('Confirmer la suppression ?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm">Suppr.</button>
                                </form>
                                @endif
                            </td>
                        </tr>
                        @empty
                        <tr><td colspan="6" class="text-center p-4">Aucun utilisateur trouvé.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection