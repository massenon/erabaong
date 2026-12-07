@extends('admin.layouts.app')

@section('title', 'Messages de Contact')

@section('content')
<div class="container-fluid">

    <div class="py-3 d-flex align-items-sm-center flex-sm-row flex-column">
        <div class="flex-grow-1">
            <h2 class="fs-18 fw-semibold m-0">Messages de Contact</h2>
        </div>
    </div>

    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    <h3 class="card-title mb-3 fs-16">Liste des messages reçus</h3>
                    {{-- AJOUTER CE BLOC --}}
                    @if(session('success'))
                        <div class="alert alert-success">{{ session('success') }}</div>
                    @endif
                    @if(session('error'))
                        <div class="alert alert-danger">{{ session('error') }}</div>
                    @endif
                    {{-- FIN DU BLOC --}}

                    <div class="table-responsive">
                        @include('admin.partials.lead-toolbar', ['leadType' => 'contacts'])
<table class="table table-centered table-hover mb-0">
                            <thead class="text-muted table-light">
                                <tr>
                                    <th>Date</th>
                                    <th>Nom</th>
                                    <th>Email</th>
                                    <th>Sujet</th>
                                    <th>Statut</th>
                                    <th style="width: 100px;">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($messages as $message)
                                <tr>
                                    <td>{{ $message->created_at->format('d/m/Y H:i') }}</td>
                                    <td>{{ $message->name }}</td>
                                    <td>{{ $message->email }}</td>
                                    <td>{{ $message->subject }}</td>
                                    <td><span class="badge {{ $message->status->badge() }}">{{ $message->status->label() }}</span></td>
                                    <td class="d-flex">
                                        <a href="{{ route('admin.contacts.show', $message->id) }}" class="btn btn-primary btn-sm me-1">Voir</a>

                                        {{-- NOUVEAU FORMULAIRE DE SUPPRESSION --}}
                                        <form action="{{ route('admin.contacts.destroy', $message->id) }}" method="POST"
                                              onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer ce message ?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-danger btn-sm">Suppr.</button>
                                        </form>
                                    </td>
                                    </tr>
                                    @empty
                                    <tr>
                                    <td colspan="6" class="text-center">
                                        <p class="my-4">Aucun message pour le moment.</p>
                                    </td>
                                </tr>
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