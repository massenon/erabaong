@extends('admin.layouts.app')

@section('title', 'Médiathèque')

@section('content')
<div class="container-fluid">

    <div class="py-3 d-flex align-items-sm-center flex-sm-row flex-column">
        <div class="flex-grow-1">
            <h2 class="fs-18 fw-semibold m-0">Médiathèque</h2>
            <small class="text-muted">
                {{ $media->total() }} fichier(s) · {{ number_format($totalSize / 1048576, 1, ',', ' ') }} Mo
                @if($savedBytes > 0) · {{ number_format($savedBytes / 1048576, 1, ',', ' ') }} Mo économisés par la compression @endif
            </small>
        </div>
    </div>

    @if(session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif
    @if($errors->any())
        <div class="alert alert-danger"><ul class="mb-0">@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>
    @endif

    <div class="card">
        <div class="card-body">
            <form action="{{ route('admin.media.store') }}" method="POST" enctype="multipart/form-data" class="row g-2 align-items-end">
                @csrf
                <div class="col-md-8">
                    <label for="files" class="form-label">Ajouter des fichiers</label>
                    <input type="file" id="files" name="files[]" class="form-control" multiple accept="image/jpeg,image/png,image/gif,image/webp,application/pdf,video/mp4,video/webm" required>
                    <div class="form-text">Images (compressées et redimensionnées à 2000 px), PDF et vidéos MP4/WebM. 20 fichiers maximum à la fois.</div>
                </div>
                <div class="col-md-4"><button class="btn btn-primary w-100">Envoyer</button></div>
            </form>
        </div>
    </div>

    <form method="GET" class="row g-2 mb-3">
        <div class="col-md-5"><input type="search" name="q" value="{{ request('q') }}" class="form-control form-control-sm" placeholder="Rechercher un nom ou un texte alternatif" aria-label="Rechercher"></div>
        <div class="col-md-3">
            <select name="type" class="form-select form-select-sm" aria-label="Type de fichier">
                <option value="">Tous les types</option>
                <option value="image" @selected(request('type') === 'image')>Images</option>
                <option value="pdf" @selected(request('type') === 'pdf')>PDF</option>
                <option value="video" @selected(request('type') === 'video')>Vidéos</option>
            </select>
        </div>
        <div class="col-md-2"><button class="btn btn-secondary btn-sm w-100">Filtrer</button></div>
    </form>

    <div class="row g-3">
        @forelse($media as $item)
            <div class="col-6 col-md-4 col-xl-3 col-xxl-2">
                <div class="card h-100">
                    <div class="ratio ratio-4x3 bg-light">
                        @if($item->isImage())
                            <img src="{{ $item->thumbUrl() ?? $item->url() }}" alt="{{ $item->alt }}" class="object-fit-cover" loading="lazy">
                        @else
                            <div class="d-flex align-items-center justify-content-center fs-1 text-muted">{{ $item->type === 'pdf' ? 'PDF' : 'VIDÉO' }}</div>
                        @endif
                    </div>
                    <div class="card-body p-2">
                        <div class="text-truncate fw-semibold fs-13" title="{{ $item->name }}">{{ $item->name }}</div>
                        <div class="text-muted fs-12">
                            {{ $item->humanSize() }}
                            @if($item->width) · {{ $item->width }}×{{ $item->height }} @endif
                            @if($item->savedPercent()) · <span class="text-success">−{{ $item->savedPercent() }}%</span> @endif
                        </div>
                        <div class="d-flex gap-1 mt-2">
                            <button type="button" class="btn btn-light btn-sm flex-grow-1 copy-url" data-url="{{ $item->url() }}">Copier l'URL</button>
                            <button type="button" class="btn btn-light btn-sm" data-bs-toggle="modal" data-bs-target="#media-{{ $item->id }}" aria-label="Modifier {{ $item->name }}">✎</button>
                        </div>
                    </div>
                </div>
            </div>

            <div class="modal fade" id="media-{{ $item->id }}" tabindex="-1" aria-hidden="true">
                <div class="modal-dialog">
                    <div class="modal-content">
                        <form action="{{ route('admin.media.update', $item) }}" method="POST">
                            @csrf @method('PUT')
                            <div class="modal-header"><h5 class="modal-title">{{ $item->name }}</h5><button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fermer"></button></div>
                            <div class="modal-body">
                                @if($item->isImage())
                                    <div class="mb-3">
                                        <label class="form-label" for="alt-{{ $item->id }}">Texte alternatif (accessibilité et Google Images)</label>
                                        <input type="text" id="alt-{{ $item->id }}" name="alt" class="form-control" value="{{ $item->alt }}" maxlength="255">
                                    </div>
                                @endif
                                <div class="mb-3">
                                    <label class="form-label" for="title-{{ $item->id }}">Titre (infobulle)</label>
                                    <input type="text" id="title-{{ $item->id }}" name="title" class="form-control" value="{{ $item->title }}" maxlength="255">
                                </div>
                                <p class="text-muted fs-13 mb-0">URL : <code>{{ $item->url() }}</code></p>
                            </div>
                            <div class="modal-footer">
                                <button type="submit" class="btn btn-primary">Enregistrer</button>
                                <button type="submit" form="delete-media-{{ $item->id }}" class="btn btn-danger" onclick="return confirm('Supprimer définitivement ce fichier ? Les pages qui l\'utilisent perdront leur image.');">Supprimer</button>
                            </div>
                        </form>
                        <form id="delete-media-{{ $item->id }}" action="{{ route('admin.media.destroy', $item) }}" method="POST" class="d-none">@csrf @method('DELETE')</form>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12"><p class="text-center text-muted my-5">Aucun fichier pour le moment.</p></div>
        @endforelse
    </div>

    <div class="mt-3">{{ $media->links() }}</div>
</div>
@endsection

@push('scripts')
<script>
    document.querySelectorAll('.copy-url').forEach(function (button) {
        button.addEventListener('click', function () {
            navigator.clipboard.writeText(button.dataset.url).then(function () {
                var label = button.textContent;
                button.textContent = 'Copié !';
                setTimeout(function () { button.textContent = label; }, 1500);
            });
        });
    });
</script>
@endpush
