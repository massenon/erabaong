@extends('admin.layouts.app')

@section('title', 'Nouvelle page')

@section('content')
<div class="container-fluid">
    <div class="py-3"><h4 class="fs-18 fw-semibold m-0">Nouvelle page</h4></div>
    <form action="{{ route('admin.cms-pages.store') }}" method="POST">
        @csrf
        @include('admin.pages.cms._form')
    </form>
</div>
@endsection
