@extends('layouts.app')
@section('title', 'Commande Réussie')
@section('robots', 'noindex,nofollow')

@section('content')
    <section class="pt-120 pb-120">
      <div class="container">
        <div class="row">
          <div class="col-sm-12 col-md-12 col-lg-8 offset-lg-2">
            <div class="text-center">
                <i class="fas fa-check-circle fa-5x text-success mb-4"></i>
                <h2 class="mb-3">Merci ! Votre commande a été reçue.</h2>
                <p class="mb-4">Votre numéro de commande est le <strong>{{ $order->order_number }}</strong>. Un e-mail de confirmation vous a été envoyé.</p>

                {{-- Si l'utilisateur a choisi le paiement manuel, on affiche les instructions --}}
                @if($order->payment_method == 'manual' && !empty($manualInstructions))
                <div class="alert alert-info">
                    <h3 class="hs-5">Instructions pour le paiement manuel :</h3>
                    <p class="mb-0">{!! nl2br(e($manualInstructions)) !!}</p>
                </div>
                @endif
                
                <a href="{{ route('boutique') }}" class="btn btn-primary mt-4">Retourner à la boutique</a>
            </div>
          </div>
        </div>
      </div>
    </section>
@endsection