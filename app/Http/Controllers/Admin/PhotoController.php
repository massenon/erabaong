<?php

// Fichier: app/Http/Controllers/Admin/PhotoController.php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Album;
use App\Models\Photo;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PhotoController extends Controller
{
    // Affiche la page de gestion des photos pour un album spécifique
    public function index(Album $album)
    {
        $album->load('photos');
        return view('admin.pages.gallery.photos.index', compact('album'));
    }

    // Gère l'upload de nouvelles photos
    public function store(Request $request, Album $album)
    {
        $request->validate([
            'photos' => 'required',
            'photos.*' => 'image|mimes:jpeg,png,jpg,gif|max:2048'
        ]);

        if($request->hasfile('photos'))
        {
            foreach($request->file('photos') as $file)
            {
                $path = $file->store('gallery/'.$album->slug, 'public');
                Photo::create([
                    'album_id' => $album->id,
                    'path' => $path,
                ]);
            }
        }
        return back()->with('success', 'Photos ajoutées avec succès.');
    }

    // Supprime une photo
    public function destroy(Photo $photo)
    {
        Storage::disk('public')->delete($photo->path);
        $photo->delete();
        return back()->with('success', 'Photo supprimée.');
    }
}