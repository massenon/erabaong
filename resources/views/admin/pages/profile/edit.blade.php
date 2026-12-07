@extends('admin.layouts.app')
@section('title', 'Mon Profil')

@section('content')
<div class="container-fluid">
    <div class="py-3">
        <h2 class="fs-18 fw-semibold m-0">Profil de l'Administrateur</h2>
    </div>

    <div class="row">
        <div class="col-lg-6">
            <!-- Formulaire de mise à jour des informations du profil -->
            <div class="card">
                <div class="card-body">
                    <h3 class="card-title mb-4 fs-16">Informations du Profil</h3>
                    <p class="card-subtitle mb-4">Mettez à jour les informations de profil et l'adresse e-mail de votre compte.</p>

                    <form method="post" action="{{ route('profile.update') }}">
                        @csrf
                        @method('patch')

                        <div class="mb-3">
                            <label for="name" class="form-label">Nom</label>
                            <input id="name" name="name" type="text" class="form-control" value="{{ old('name', $user->name) }}" required autofocus>
                            @error('name') <div class="text-danger mt-1">{{ $message }}</div> @enderror
                        </div>

                        <div class="mb-3">
                            <label for="email" class="form-label">Email</label>
                            <input id="email" name="email" type="email" class="form-control" value="{{ old('email', $user->email) }}" required>
                             @error('email') <div class="text-danger mt-1">{{ $message }}</div> @enderror
                        </div>

                        <div class="d-flex align-items-center gap-4">
                            <button type="submit" class="btn btn-primary">Enregistrer</button>
                            @if (session('status') === 'profile-updated')
                                <p class="text-success m-0">Enregistré.</p>
                            @endif
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-lg-6">
            <!-- Formulaire de mise à jour du mot de passe -->
            <div class="card">
                <div class="card-body">
                    <h3 class="card-title mb-4 fs-16">Mettre à Jour le Mot de Passe</h3>
                    <p class="card-subtitle mb-4">Assurez-vous que votre compte utilise un mot de passe long et aléatoire pour rester sécurisé.</p>

                    <form method="post" action="{{ route('password.update') }}">
                        @csrf
                        @method('put')

                        <div class="mb-3">
                            <label for="current_password" class="form-label">Mot de passe actuel</label>
                            <input id="current_password" name="current_password" type="password" class="form-control" required>
                             @error('current_password', 'updatePassword') <div class="text-danger mt-1">{{ $message }}</div> @enderror
                        </div>

                        <div class="mb-3">
                            <label for="password" class="form-label">Nouveau mot de passe</label>
                            <input id="password" name="password" type="password" class="form-control" required>
                             @error('password', 'updatePassword') <div class="text-danger mt-1">{{ $message }}</div> @enderror
                        </div>

                        <div class="mb-3">
                            <label for="password_confirmation" class="form-label">Confirmer le nouveau mot de passe</label>
                            <input id="password_confirmation" name="password_confirmation" type="password" class="form-control" required>
                        </div>

                        <div class="d-flex align-items-center gap-4">
                            <button type="submit" class="btn btn-primary">Enregistrer</button>
                             @if (session('status') === 'password-updated')
                                <p class="text-success m-0">Enregistré.</p>
                            @endif
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-12">
            <!-- Section de suppression du compte -->
            <div class="card">
                 <div class="card-body">
                    <h3 class="card-title text-danger mb-4 fs-16">Supprimer le Compte</h3>
                    <p class="card-subtitle mb-4">Une fois votre compte supprimé, toutes ses ressources et données seront définitivement effacées. Avant de supprimer votre compte, veuillez télécharger toutes les données ou informations que vous souhaitez conserver.</p>

                    <!-- Vous pouvez utiliser un Modal Bootstrap pour la confirmation -->
                    <button type="button" class="btn btn-danger" data-bs-toggle="modal" data-bs-target="#confirm-user-deletion">
                        Supprimer le Compte
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal de Confirmation de Suppression -->
<div class="modal fade" id="confirm-user-deletion" tabindex="-1" aria-labelledby="confirmUserDeletionLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <form method="post" action="{{ route('profile.destroy') }}">
                @csrf
                @method('delete')

                <div class="modal-header">
                    <h5 class="modal-title" id="confirmUserDeletionLabel">Êtes-vous sûr de vouloir supprimer votre compte ?</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <p>Une fois votre compte supprimé, toutes ses ressources et données seront définitivement effacées. Veuillez entrer votre mot de passe pour confirmer que vous souhaitez supprimer définitivement votre compte.</p>
                    <div class="mb-3">
                        <label for="password_delete" class="form-label">Mot de passe</label>
                        <input id="password_delete" name="password" type="password" class="form-control" required placeholder="Votre mot de passe">
                        @error('password', 'userDeletion') <div class="text-danger mt-1">{{ $message }}</div> @enderror
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                    <button type="submit" class="btn btn-danger">Supprimer le Compte</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
@if($errors->userDeletion->isNotEmpty())
<script>
    // Si il y a une erreur de suppression (mauvais mot de passe), on ré-ouvre le modal.
    document.addEventListener('DOMContentLoaded', function () {
        const modal = new bootstrap.Modal(document.getElementById('confirm-user-deletion'));
        modal.show();
    });
</script>
@endif
@endpush