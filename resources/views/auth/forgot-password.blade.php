@extends('admin.layouts.auth')

@section('title', 'Mot de Passe Oublié')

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
                    <h3 class="text-dark fw-semibold mb-3">Réinitialiser le Mot de Passe</h3>
                    <p class="text-muted fs-14 mb-0">Mot de passe oublié ? Pas de problème. Indiquez-nous votre adresse e-mail et nous vous enverrons un lien pour en choisir un nouveau.</p>
                </div>

                <!-- Session Status -->
                @if (session('status'))
                    <div class="alert alert-success mb-4" role="alert">
                        {{ session('status') }}
                    </div>
                @endif

                <!-- Validation Errors -->
                @if ($errors->any())
                    <div class="alert alert-danger mb-4" role="alert">
                        <div class="fw-bold">Oups! Une erreur est survenue.</div>
                        <ul class="mt-2 mb-0 list-unstyled">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif
                <!-- Fin des Messages -->

                <div class="pt-0">
                    <form method="POST" action="{{ route('password.email') }}" class="my-4">
                        @csrf

                        <!-- Email Address -->
                        <div class="form-group mb-3">
                            <label for="email" class="form-label">Adresse Email</label>
                            <input class="form-control" type="email" name="email" id="email" required placeholder="Entrez votre email" value="{{ old('email') }}" autofocus>
                        </div>
                        
                        <div class="form-group mb-0 row">
                            <div class="col-12">
                                <div class="d-grid">
                                    <button class="btn btn-primary fw-semibold" type="submit"> Envoyer le lien de réinitialisation </button>
                                </div>
                            </div>
                        </div>
                    </form>

                    <div class="text-center text-muted mt-4">
                        <p class="mb-0">Retour à la <a class='text-primary ms-2 fw-medium' href="{{ route('login') }}">connexion</a></p>
                    </div>
                    
                </div>
            </div>
        </div> 
    </div>
</div>
@endsection