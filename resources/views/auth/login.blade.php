@extends('admin.layouts.auth')

@section('title', 'Connexion')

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
                    <h3 class="text-dark fw-semibold mb-3">Bienvenue ! Connectez-vous.</h3>
                    <p class="text-muted fs-14 mb-0">Entrez votre email et votre mot de passe pour accéder au panneau d'administration.</p>
                </div>

                <!-- Messages de Session et d'Erreurs -->
                @if (session('status'))
                    <div class="alert alert-success mb-4" role="alert">
                        {{ session('status') }}
                    </div>
                @endif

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
                    <form method="POST" action="{{ route('login') }}" class="my-4">
                        @csrf
                        <div class="form-group mb-3">
                            <label for="emailaddress" class="form-label">Adresse Email</label>
                            <input class="form-control" type="email" name="email" id="emailaddress" required placeholder="Entrez votre email" value="{{ old('email') }}" autofocus>
                        </div>
            
                        <div class="form-group mb-3">
                            <label for="password" class="form-label">Mot de passe</label>
                            <input class="form-control" type="password" name="password" required id="password" placeholder="Entrez votre mot de passe">
                        </div>
            
                        <div class="form-group d-flex mb-3">
                            <div class="col-sm-6">
                                <div class="form-check">
                                    <input type="checkbox" class="form-check-input" name="remember" id="checkbox-signin">
                                    <label class="form-check-label" for="checkbox-signin">Se souvenir de moi</label>
                                </div>
                            </div>
                             @if (Route::has('password.request'))
                            <div class="col-sm-6 text-end">
                                <a class='text-muted fs-14' href="{{ route('password.request') }}">Mot de passe oublié ?</a>                             
                            </div>
                            @endif
                        </div>
                        
                        <div class="form-group mb-0 row">
                            <div class="col-12">
                                <div class="d-grid">
                                    <button class="btn btn-primary fw-semibold" type="submit"> Connexion </button>
                                </div>
                            </div>
                        </div>
                    </form>

                    @if (Route::has('register'))
                    <div class="text-center text-muted">
                        <p class="mb-0">Pas de compte ?<a class='text-primary ms-2 fw-medium' href="{{ route('register') }}">S'inscrire</a></p>
                    </div>
                    @endif
                    
                </div>
            </div>
        </div> 
    </div>
</div>
@endsection