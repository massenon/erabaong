<?php

// Fichier: app/Http/Controllers/Admin/AlbumController.php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Album;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class AlbumController extends Controller
{
    public function index()
    {
        $albums = Album::withCount('photos')->orderBy('title')->get();
        return view('admin.pages.gallery.albums.index', compact('albums'));
    }

    public function create()
    {
        return view('admin.pages.gallery.albums.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate(['title' => 'required|string|max:255|unique:albums']);
        $validated['slug'] = Str::slug($validated['title']);
        Album::create($validated);
        return redirect()->route('admin.albums.index')->with('success', 'Album créé avec succès.');
    }

    public function edit(Album $album)
    {
        return view('admin.pages.gallery.albums.edit', compact('album'));
    }

    /**
     * Met à jour un album.
     */
    public function update(Request $request, Album $album)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255|unique:albums,title,'.$album->id
        ]);
        $validated['slug'] = Str::slug($validated['title']);
        $album->update($validated);
        return redirect()->route('admin.albums.index')->with('success', 'Album mis à jour avec succès.');
    }

    /**
     * Supprime un album et toutes les photos associées.
     */
    public function destroy(Album $album)
    {
        try {
            // Supprimer le dossier de l'album et ses images du stockage
            Storage::disk('public')->deleteDirectory('gallery/' . $album->slug);
            
            // La suppression en cascade s'occupera de supprimer les entrées 'photos' de la DB
            $album->delete();
        } catch (\Exception $e) {
            return redirect()->route('admin.albums.index')->with('error', 'Une erreur est survenue lors de la suppression.');
        }

        return redirect()->route('admin.albums.index')->with('success', 'L\'album et toutes ses photos ont été supprimés.');
    }
}