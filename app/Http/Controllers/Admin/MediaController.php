<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Media;
use App\Support\MediaStorage;
use Illuminate\Http\Request;

class MediaController extends Controller
{
    public function index(Request $request)
    {
        $media = Media::query()
            ->when(in_array($request->query('type'), ['image', 'pdf', 'video'], true), fn ($q) => $q->where('type', $request->query('type')))
            ->when($request->filled('q'), fn ($q) => $q->where(function ($q) use ($request) {
                $q->where('name', 'like', '%' . $request->query('q') . '%')
                  ->orWhere('alt', 'like', '%' . $request->query('q') . '%');
            }))
            ->latest()
            ->paginate(24)
            ->withQueryString();

        return view('admin.pages.media.index', [
            'media' => $media,
            'totalSize' => (int) Media::sum('size'),
            'savedBytes' => (int) Media::whereNotNull('original_size')->selectRaw('SUM(original_size - size) as saved')->value('saved'),
        ]);
    }

    /**
     * Envoi d'un ou plusieurs fichiers (formulaire classique ou appel AJAX de l'éditeur).
     */
    public function store(Request $request, MediaStorage $storage)
    {
        $request->validate([
            'files' => ['required_without:file', 'array', 'max:20'],
            'files.*' => ['file', 'mimetypes:' . MediaStorage::allowedMimes()],
            'file' => ['required_without:files', 'file', 'mimetypes:' . MediaStorage::allowedMimes()],
        ], [
            'files.*.mimetypes' => 'Formats acceptés : JPEG, PNG, GIF, WebP, PDF, MP4, WebM.',
            'file.mimetypes' => 'Formats acceptés : JPEG, PNG, GIF, WebP, PDF, MP4, WebM.',
        ]);

        $files = $request->hasFile('files') ? $request->file('files') : [$request->file('file')];

        $created = collect($files)->map(fn ($file) => $storage->store($file, $request->user()));

        if ($request->expectsJson()) {
            return response()->json($created->map(fn (Media $m) => [
                'id' => $m->id,
                'url' => $m->url(),
                'name' => $m->name,
                'alt' => $m->alt,
                'type' => $m->type,
            ])->values(), 201);
        }

        return redirect()->route('admin.media.index')->with('success', $created->count() . ' fichier(s) ajouté(s) à la médiathèque.');
    }

    public function update(Request $request, Media $media)
    {
        $data = $request->validate([
            'alt' => ['nullable', 'string', 'max:255'],
            'title' => ['nullable', 'string', 'max:255'],
        ]);

        $media->update($data);

        return back()->with('success', 'Informations du média enregistrées.');
    }

    public function destroy(Media $media)
    {
        $media->delete();

        return back()->with('success', 'Fichier supprimé.');
    }
}
