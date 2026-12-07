@extends('admin.layouts.app')

@section('title', 'Modifier la page')

@section('content')
<div class="container-fluid">
    <div class="py-3 d-flex align-items-center justify-content-between">
        <h2 class="fs-18 fw-semibold m-0">Modifier : {{ $page->title }}</h2>
        @if($page->is_published)
            <a href="{{ $page->url() }}" target="_blank" rel="noopener" class="btn btn-light btn-sm">Voir la page</a>
        @endif
    </div>
    @if(session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif
    <form action="{{ route('admin.cms-pages.update', $page) }}" method="POST">
        @csrf
        @method('PUT')
        @include('admin.pages.cms._form')
    </form>
</div>
@endsection
