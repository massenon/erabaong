@if($errors->any())
    <div class="alert alert-danger"><ul class="mb-0">@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>
@endif

<div class="row">
    <div class="col-lg-8">
        <div class="mb-3">
            <label for="title" class="form-label">Titre de la page</label>
            <input type="text" id="title" name="title" class="form-control" value="{{ old('title', $page->title) }}" required maxlength="255">
        </div>
        <div class="mb-3">
            <label class="form-label">Contenu</label>
            <x-admin.rich-editor name="content" :value="old('content', $page->content ?? '')" placeholder="Rédigez le contenu de la page..." />
        </div>
    </div>
    <div class="col-lg-4">
        <div class="card">
            <div class="card-body">
                <h3 class="h6 mb-3">Publication</h3>
                <div class="form-check form-switch mb-2">
                    <input class="form-check-input" type="checkbox" role="switch" id="is_published" name="is_published" value="1" @checked(old('is_published', $page->is_published))>
                    <label class="form-check-label" for="is_published">Page publiée</label>
                </div>
                <div class="form-check form-switch mb-3">
                    <input class="form-check-input" type="checkbox" role="switch" id="show_in_footer" name="show_in_footer" value="1" @checked(old('show_in_footer', $page->show_in_footer))>
                    <label class="form-check-label" for="show_in_footer">Lien dans le pied de page</label>
                </div>
                <div class="mb-0">
                    <label for="slug" class="form-label">Adresse (URL)</label>
                    <div class="input-group input-group-sm">
                        <span class="input-group-text">/page/</span>
                        <input type="text" id="slug" name="slug" class="form-control" value="{{ old('slug', $page->slug) }}" placeholder="généré depuis le titre" pattern="[a-z0-9]+(-[a-z0-9]+)*">
                    </div>
                    <div class="form-text">Minuscules, chiffres et tirets. Changer l'adresse d'une page publiée casse les anciens liens.</div>
                </div>
            </div>
        </div>
        <div class="card">
            <div class="card-body">
                <h3 class="h6 mb-3">Référencement (SEO)</h3>
                <div class="mb-3">
                    <label for="meta_title" class="form-label">Titre SEO</label>
                    <input type="text" id="meta_title" name="meta_title" class="form-control" value="{{ old('meta_title', $page->meta_title) }}" maxlength="255" placeholder="Par défaut : titre de la page">
                </div>
                <div class="mb-3">
                    <label for="meta_description" class="form-label">Meta description</label>
                    <textarea id="meta_description" name="meta_description" class="form-control" rows="3" maxlength="300" placeholder="Par défaut : début du contenu">{{ old('meta_description', $page->meta_description) }}</textarea>
                </div>
                <div class="mb-0">
                    <label for="image" class="form-label">Image de partage (Open Graph)</label>
                    <input type="text" id="image" name="image" class="form-control" value="{{ old('image', $page->image) }}" placeholder="URL d'une image de la médiathèque">
                </div>
            </div>
        </div>
    </div>
</div>

<div class="mt-2">
    <button type="submit" class="btn btn-primary">Enregistrer</button>
    <a href="{{ route('admin.cms-pages.index') }}" class="btn btn-light">Retour</a>
</div>
