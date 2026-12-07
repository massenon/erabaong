@extends('admin.layouts.app')

@section('title', 'Textes et SEO des pages')

@section('content')
<div class="container-fluid">
    <div class="py-3">
        <h2 class="fs-18 fw-semibold m-0">Textes et SEO des pages d'origine</h2>
        <small class="text-muted">Modifiez le référencement de toutes les pages, et le texte des pages éditoriales, sans changer leur adresse. Vous pouvez revenir à la version d'origine à tout moment.</small>
    </div>

    @if(session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif

    <div class="card">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-centered table-hover mb-0">
                    <thead class="text-muted table-light">
                        <tr><th>Page</th><th>Adresse</th><th>État</th><th style="width: 120px;">Action</th></tr>
                    </thead>
                    <tbody>
                        @foreach($pages as $key => $config)
                            @php($override = $overrides->get($key))
                            <tr>
                                <td>{{ $config['label'] }}</td>
                                <td><a href="{{ route($key) }}" target="_blank" rel="noopener"><code>{{ parse_url(route($key), PHP_URL_PATH) ?: '/' }}</code></a></td>
                                <td>
                                    @if($override?->use_custom_body)<span class="badge bg-primary">Texte personnalisé</span>@endif
                                    @if($override && ($override->meta_title || $override->meta_description || $override->og_image))<span class="badge bg-info">SEO personnalisé</span>@endif
                                    @if(!$override || (!$override->use_custom_body && !$override->meta_title && !$override->meta_description && !$override->og_image))<span class="badge bg-secondary">Version d'origine</span>@endif
                                    @unless($config['body'])<small class="text-muted d-block">SEO uniquement (formulaire ou liste)</small>@endunless
                                </td>
                                <td><a href="{{ route('admin.static-pages.edit', $key) }}" class="btn btn-primary btn-sm">Modifier</a></td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
