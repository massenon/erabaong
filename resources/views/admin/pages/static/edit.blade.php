@extends('admin.layouts.app')

@section('title', $config['label'])

@section('content')
<div class="container-fluid">
    <div class="py-3 d-flex align-items-center justify-content-between">
        <div>
            <h2 class="fs-18 fw-semibold m-0">{{ $config['label'] }}</h2>
            <small class="text-muted">Adresse inchangée : <code>{{ parse_url($url, PHP_URL_PATH) }}</code></small>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ $url }}" target="_blank" rel="noopener" class="btn btn-light btn-sm">Voir la page</a>
            <a href="{{ route('admin.static-pages.index') }}" class="btn btn-light btn-sm">Retour</a>
        </div>
    </div>

    @if(session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif
    @if($errors->any())<div class="alert alert-danger"><ul class="mb-0">@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>@endif

    <form action="{{ route('admin.static-pages.update', $key) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="row">
            <div class="{{ $config['body'] ? 'col-lg-8' : 'col-lg-8 offset-lg-2' }}">
                @if($config['body'])
                    <div class="card">
                        <div class="card-body">
                            <div class="form-check form-switch mb-3">
                                <input class="form-check-input" type="checkbox" role="switch" id="use_custom_body" name="use_custom_body" value="1" @checked(old('use_custom_body', $page->use_custom_body))>
                                <label class="form-check-label" for="use_custom_body"><strong>Utiliser ma version du texte</strong> à la place de la mise en page d'origine</label>
                            </div>
                            <p class="text-muted fs-13">Quand cette option est activée, le contenu ci-dessous remplace le corps de la page (carrousels et mises en page spéciales du thème comprises) ; la bannière de titre est conservée. Désactivez-la ou cliquez sur « Rétablir » pour retrouver la page d'origine.</p>

                            <div class="mb-3">
                                <label for="title" class="form-label">Titre de la page (affiché dans la bannière)</label>
                                <input type="text" id="title" name="title" class="form-control" maxlength="255" value="{{ old('title', $page->title) }}" placeholder="{{ $config['label'] }}">
                            </div>

                            <div class="d-flex align-items-center justify-content-between mb-2">
                                <label class="form-label mb-0">Contenu</label>
                                <button type="button" class="btn btn-outline-secondary btn-sm" id="import-current" data-url="{{ route('admin.static-pages.import', $key) }}">Importer le texte actuel de la page</button>
                            </div>
                            <x-admin.rich-editor name="body" :value="old('body', $page->body ?? '')" placeholder="Rédigez le contenu de la page..." :height="420" />
                            <small class="text-muted" id="import-status" role="status"></small>
                        </div>
                    </div>
                @endif

                <div class="card">
                    <div class="card-body">
                        <h6 class="mb-3">Référencement (SEO)</h6>
                        <div class="mb-3">
                            <label for="meta_title" class="form-label">Titre SEO</label>
                            <input type="text" id="meta_title" name="meta_title" class="form-control" maxlength="255" value="{{ old('meta_title', $page->meta_title) }}" placeholder="Laisser vide pour garder le titre d'origine">
                        </div>
                        <div class="mb-3">
                            <label for="meta_description" class="form-label">Meta description</label>
                            <textarea id="meta_description" name="meta_description" class="form-control" rows="3" maxlength="300" placeholder="Laisser vide pour garder la description d'origine (150 à 160 caractères recommandés)">{{ old('meta_description', $page->meta_description) }}</textarea>
                        </div>
                        <div class="mb-0">
                            <label for="og_image" class="form-label">Image de partage (Open Graph)</label>
                            <input type="text" id="og_image" name="og_image" class="form-control" maxlength="255" value="{{ old('og_image', $page->og_image) }}" placeholder="URL d'une image de la médiathèque (1200 × 630 conseillé)">
                        </div>
                    </div>
                </div>

                <button type="submit" class="btn btn-primary">Enregistrer</button>
            </div>
        </div>
    </form>

    @if($page->exists)
        <form action="{{ route('admin.static-pages.destroy', $key) }}" method="POST" class="mt-3" onsubmit="return confirm('Rétablir la page d\'origine ? Vos modifications seront perdues.');">
            @csrf
            @method('DELETE')
            <button type="submit" class="btn btn-outline-danger btn-sm">Rétablir la page d'origine</button>
        </form>
    @endif
</div>
@endsection

@push('scripts')
@if($config['body'])
<script>
    document.addEventListener('DOMContentLoaded', function () {
        var button = document.getElementById('import-current');
        var status = document.getElementById('import-status');

        button.addEventListener('click', function () {
            var editor = window.quillEditors && window.quillEditors.body;
            if (!editor) { return; }
            if (editor.getText().trim().length > 0 && !confirm('Remplacer le contenu actuel de l\'éditeur par le texte de la page ?')) { return; }

            button.disabled = true;
            status.textContent = 'Import en cours...';

            fetch(button.dataset.url, { headers: { 'Accept': 'application/json' } })
                .then(function (r) { if (!r.ok) { throw new Error(); } return r.json(); })
                .then(function (data) {
                    editor.clipboard.dangerouslyPasteHTML(data.html || '');
                    var words = (data.html || '').replace(/<[^>]*>/g, ' ').split(/\s+/).filter(Boolean).length;
                    status.textContent = words < 60
                        ? 'Peu de texte détecté (' + words + ' mots) : cette page est surtout composée de blocs spéciaux du thème. Gardez la version d\'origine ou rédigez le contenu complet avant d\'activer « Utiliser ma version ».'
                        : 'Texte importé (' + words + ' mots) : relisez-le et complétez-le, puis activez « Utiliser ma version » et enregistrez.';
                })
                .catch(function () { status.textContent = 'Import impossible.'; })
                .finally(function () { button.disabled = false; });
        });
    });
</script>
@endif
@endpush
