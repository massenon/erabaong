@extends('admin.layouts.auth')

@section('title', 'Vérifier l\'Email')

@section('content')
<div class="card">
    <div class="card-body">
        <div class="mb-0 p-0 p-lg-3">
            <div class="mb-0 border-0 p-md-4 p-lg-0">
                <div class="mb-4 p-0 text-lg-start text-center">
                    <div class="auth-brand">
                        <a class='logo logo-dark' href='/'>
                            <span class="logo-lg">
                                <img width="480" height="150" src="{{ asset('assets/images/logo/eraba-logo.png') }}" alt="ERABA Logo">
                            </span>
                        </a>
                    </div>
                </div>

                <div class="auth-title-section mb-4 text-lg-start text-center"> 
                    <h3 class="text-dark fw-semibold mb-3">Vérifiez votre Adresse Email</h3>
                    <p class="text-muted fs-14 mb-0">Merci pour votre inscription ! Avant de commencer, pourriez-vous vérifier votre adresse e-mail en cliquant sur le lien que nous venons de vous envoyer ? Si vous n'avez pas reçu l'e-mail, nous vous en enverrons un autre avec plaisir.</p>
                </div>

                @if (session('status') == 'verification-link-sent')
                    <div class="alert alert-success mb-4" role="alert">
                        Un nouveau lien de vérification a été envoyé à l'adresse e-mail que vous avez fournie lors de l'inscription.
                    </div>
                @endif

                <div class="mt-4 d-flex align-items-center justify-content-between">
                    <form method="POST" action="{{ route('verification.send') }}">
                        @csrf
                        <div>
                            <button type="submit" class="btn btn-primary fw-semibold">
                                Renvoyer l'Email de Vérification
                            </button>
                        </div>
                    </form>

                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="btn btn-light border">
                            Déconnexion
                        </button>
                    </form>
                </div>
            </div>
        </div> 
    </div>
</div>
@endsection