{{-- Fichier: resources/views/admin/pages/contacts/show.blade.php --}}
@extends('admin.layouts.app')

@section('title', 'Détail du Message de Contact')

@section('content')
<div class="container-fluid">

    <div class="py-3 d-flex align-items-sm-center flex-sm-row flex-column">
        <div class="flex-grow-1">
            <h2 class="fs-18 fw-semibold m-0">Détail du Message</h2>
        </div>
        <div class="flex-shrink-0">
            <a href="{{ route('admin.contacts.index') }}" class="btn btn-secondary btn-sm">
                <i class="mdi mdi-arrow-left"></i> Retour à la liste
            </a>
        </div>
    </div>

    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-body">
            @include('admin.partials.lead-status-form', ['leadType' => 'contacts', 'lead' => $message])

                    <div class="row">
                        <div class="col-lg-8">
                            <h3 class="card-title mb-4 fs-16">Message de : {{ $message->name }}</h3>
                            
                            <div class="mb-4">
                                <p class="mb-1"><strong>Sujet :</strong></p>
                                <p>{{ $message->subject }}</p>
                            </div>
                            
                            <div class="mb-4">
                                <p class="mb-1"><strong>Message complet :</strong></p>
                                <div class="p-3 border rounded bg-light">
                                    {{-- nl2br() est une fonction PHP qui transforme les retours à la ligne en balises <br> --}}
                                    {!! nl2br(e($message->message)) !!}
                                </div>
                            </div>

                        </div> <!-- end col -->

                        <div class="col-lg-4">
                             <h3 class="card-title mb-4 fs-16">Informations du contact</h3>
                             <div class="d-flex mb-3">
                                <i data-feather="user" class="me-2 text-muted"></i>
                                <div>
                                    <h6 class="m-0">Nom Complet</h6>
                                    <p class="m-0">{{ $message->name }}</p>
                                </div>
                             </div>
                             <div class="d-flex mb-3">
                                <i data-feather="mail" class="me-2 text-muted"></i>
                                <div>
                                    <h6 class="m-0">Email</h6>
                                    <p class="m-0"><a href="mailto:{{ $message->email }}">{{ $message->email }}</a></p>
                                </div>
                             </div>
                             @if($message->phone)
                             <div class="d-flex mb-3">
                                <i data-feather="phone" class="me-2 text-muted"></i>
                                <div>
                                    <h6 class="m-0">Téléphone</h6>
                                    <p class="m-0"><a href="tel:{{ $message->phone }}">{{ $message->phone }}</a></p>
                                </div>
                             </div>
                             @endif
                             <div class="d-flex mb-3">
                                <i data-feather="calendar" class="me-2 text-muted"></i>
                                <div>
                                    <h6 class="m-0">Date de Réception</h6>
                                    <p class="m-0">{{ $message->created_at->format('d/m/Y à H:i') }}</p>
                                </div>
                             </div>
                        </div> <!-- end col -->
                    </div> <!-- end row -->
                </div>
            </div>
        </div>
    </div>
</div>
@endsection