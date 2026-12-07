@extends('layouts.app')

@section('title', 'Désinscription de la newsletter')
@section('robots', 'noindex,nofollow')

@section('content')
    <section class="pt-120 pb-120">
        <div class="container text-center">
            <h1 class="mb-3">Vous êtes désinscrit</h1>
            <p class="mb-4">Votre adresse ne recevra plus la newsletter d'ERABA. Vous pouvez vous réinscrire à tout moment depuis le bas de n'importe quelle page du site.</p>
            <a href="{{ route('home') }}" class="btn btn-primary"><span>Retour à l'accueil</span></a>
        </div>
    </section>
@endsection
