@extends('admin.layouts.app')
@section('title', 'Détail de la Demande d\'Initiation')
@section('content')
<div class="container-fluid">
    <div class="py-3 d-flex justify-content-between align-items-center">
        <h4 class="fs-18 fw-semibold m-0">Demande de {{ $initiation->first_name }} {{ $initiation->last_name }}</h4>
        <a href="{{ route('admin.initiations.index') }}" class="btn btn-secondary btn-sm"><i class="mdi mdi-arrow-left"></i> Retour</a>
    </div>
    <div class="card">
        <div class="card-body">
            @include('admin.partials.lead-status-form', ['leadType' => 'initiations', 'lead' => $initiation])

            <p><strong>Date :</strong> {{ $initiation->created_at->format('d/m/Y H:i') }}</p>
            <p><strong>Nom :</strong> {{ $initiation->first_name }} {{ $initiation->last_name }}</p>
            <p><strong>Email :</strong> <a href="mailto:{{ $initiation->email }}">{{ $initiation->email }}</a></p>
            <p><strong>Téléphone :</strong> <a href="tel:{{ $initiation->phone }}">{{ $initiation->phone }}</a></p>
            <p><strong>Quête principale :</strong> {{ $initiation->quest }}</p>
            <hr>
            <h5>Message :</h5>
            <div class="p-3 border rounded bg-light">{!! nl2br(e($initiation->message)) !!}</div>
        </div>
    </div>
</div>
@endsection