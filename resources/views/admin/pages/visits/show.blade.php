@extends('admin.layouts.app')

@section('title', 'Détail de la Demande de Visite')

@section('content')
<div class="container-fluid">

    <div class="py-3 d-flex align-items-sm-center flex-sm-row flex-column">
        <div class="flex-grow-1">
            <h2 class="fs-18 fw-semibold m-0">Détail de la Demande de Visite</h2>
        </div>
        <div class="flex-shrink-0">
            <a href="{{ route('admin.visits.index') }}" class="btn btn-secondary btn-sm">
                <i class="mdi mdi-arrow-left"></i> Retour à la liste
            </a>
        </div>
    </div>

    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-body">
            @include('admin.partials.lead-status-form', ['leadType' => 'visits', 'lead' => $request])

                    <div class="row">
                        <div class="col-lg-8">
                            <h3 class="card-title mb-4 fs-16">Demande de : {{ $request->name }}</h3>
                            
                            <div class="mb-4">
                                <p class="mb-1"><strong>Type de visite souhaitée :</strong></p>
                                <h4><span class="badge bg-info">{{ $request->visit_type }}</span></h4>
                            </div>

                            <div class="mb-4">
                                <p class="mb-1"><strong>Date(s) souhaitée(s) :</strong></p>
                                <p>{{ $request->visit_date }}</p>
                            </div>
                            
                            @if($request->message)
                            <div class="mb-4">
                                <p class="mb-1"><strong>Message complémentaire :</strong></p>
                                <div class="p-3 border rounded bg-light">
                                    {!! nl2br(e($request->message)) !!}
                                </div>
                            </div>
                            @endif

                        </div> <!-- end col -->

                        <div class="col-lg-4">
                             <h3 class="card-title mb-4 fs-16">Informations</h3>
                             <div class="d-flex mb-3">
                                <i data-feather="user" class="me-2 text-muted"></i>
                                <div>
                                    <h6 class="m-0">Nom du contact</h6>
                                    <p class="m-0">{{ $request->name }}</p>
                                </div>
                             </div>
                             <div class="d-flex mb-3">
                                <i data-feather="users" class="me-2 text-muted"></i>
                                <div>
                                    <h6 class="m-0">Nombre de personnes</h6>
                                    <p class="m-0">{{ $request->person_count }}</p>
                                </div>
                             </div>
                             <div class="d-flex mb-3">
                                <i data-feather="mail" class="me-2 text-muted"></i>
                                <div>
                                    <h6 class="m-0">Email</h6>
                                    <p class="m-0"><a href="mailto:{{ $request->email }}">{{ $request->email }}</a></p>
                                </div>
                             </div>
                             @if($request->phone)
                             <div class="d-flex mb-3">
                                <i data-feather="phone" class="me-2 text-muted"></i>
                                <div>
                                    <h6 class="m-0">Téléphone</h6>
                                    <p class="m-0"><a href="tel:{{ $request->phone }}">{{ $request->phone }}</a></p>
                                </div>
                             </div>
                             @endif
                             <div class="d-flex mb-3">
                                <i data-feather="calendar" class="me-2 text-muted"></i>
                                <div>
                                    <h6 class="m-0">Date de la demande</h6>
                                    <p class="m-0">{{ $request->created_at->format('d/m/Y à H:i') }}</p>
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