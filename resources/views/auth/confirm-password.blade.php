@extends('admin.layouts.auth')

@section('title', 'Confirmer le Mot de Passe')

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
                    <h3 class="text-dark fw-semibold mb-3">Zone Sécurisée</h3>
                    <p class="text-muted fs-14 mb-0">Ceci est une zone sécurisée de l'application. Veuillez confirmer votre mot de passe avant de continuer.</p>
                </div>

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

                <div class="pt-0">
                    <form method="POST" action="{{ route('password.confirm') }}" class="my-4">
                        @csrf

                        <!-- Password -->
                        <div class="form-group mb-3">
                            <label for="password" class="form-label">Mot de passe</label>
                            <input class="form-control" type="password" name="password" required id="password" placeholder="Entrez votre mot de passe" autofocus>
                        </div>
                        
                        <div class="form-group mb-0 row">
                            <div class="col-12">
                                <div class="d-grid">
                                    <button class="btn btn-primary fw-semibold" type="submit"> Confirmer </button>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div> 
    </div>
</div>
@endsection