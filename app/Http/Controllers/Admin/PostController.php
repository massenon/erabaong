<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Post;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Str; // Pour générer des slugs
use App\Support\RichText;
use Illuminate\Support\Facades\Storage; // N'oubliez pas d'ajouter cet import

class PostController extends Controller
{
    /**
     * Affiche la liste de tous les articles.
     */
    public function index()
    {
        $posts = Post::with('category')->orderBy('created_at', 'desc')->get();
        return view('admin.pages.posts.index', compact('posts'));
    }

    /**
     * Affiche le formulaire pour créer un nouvel article.
     */
    public function create()
    {
        $categories = Category::all();
        return view('admin.pages.posts.create', compact('categories'));
    }

    /**
     * Sauvegarde un nouvel article dans la base de données.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required|string',
            'category_id' => 'required|exists:categories,id',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'meta_title' => 'nullable|string|max:255', // AJOUTER LA VALIDATION
            'meta_description' => 'nullable|string|max:300', // AJOUTER LA VALIDATION
            'published_at' => 'nullable|date',
        ]);

        if ($request->hasFile('image')) {
            $path = $request->file('image')->store('posts', 'public');
            $validated['image'] = $path;
        }

        $validated['content'] = RichText::sanitize($validated['content']);
        $validated['slug'] = $this->uniqueSlug($validated['title']);
        $validated['published_at'] = $validated['published_at'] ?? now();

        // Si les champs SEO ne sont pas remplis, on utilise les valeurs par défaut
        if (empty($validated['meta_title'])) {
            $validated['meta_title'] = $validated['title'];
        }
        if (empty($validated['meta_description'])) {
            $validated['meta_description'] = RichText::excerpt($validated['content']);
        }

        Post::create($validated);

        return redirect()->route('admin.posts.index')->with('success', 'Article créé avec succès.');
    }

    public function destroy(Post $post)
    {
        try {
            // Si l'article a une image, on la supprime aussi du stockage
            if ($post->image) {
                Storage::disk('public')->delete($post->image);
            }
            
            $post->delete();

        } catch (\Exception $e) {
            return redirect()->route('admin.posts.index')->with('error', 'Une erreur est survenue lors de la suppression.');
        }

        return redirect()->route('admin.posts.index')->with('success', 'L\'article a été supprimé avec succès.');
    }


    public function edit(Post $post)
    {
        $categories = Category::all();
        return view('admin.pages.posts.edit', compact('post', 'categories'));
    }

    public function show(Post $post)
    {
        // Grâce au Route Model Binding, Laravel nous fournit déjà le bon article.
        // On charge explicitement le nombre de vues pour être sûr.
        $post->loadCount('visits');

        return view('admin.pages.posts.show', compact('post'));
    }

    /**
     * Met à jour un article dans la base de données.
     */
    public function update(Request $request, Post $post)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required|string',
            'category_id' => 'required|exists:categories,id',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'meta_title' => 'nullable|string|max:255',
            'meta_description' => 'nullable|string|max:300',
            'published_at' => 'nullable|date',
        ]);

        if ($request->hasFile('image')) {
            // Supprimer l'ancienne image si elle existe
            if ($post->image) {
                Storage::disk('public')->delete($post->image);
            }
            // Uploader la nouvelle image
            $path = $request->file('image')->store('posts', 'public');
            $validated['image'] = $path;
        }

        // Le slug n'est volontairement pas régénéré : modifier l'URL casserait les liens et le référencement.
        $validated['content'] = RichText::sanitize($validated['content']);
        $validated['published_at'] = $validated['published_at'] ?? $post->published_at ?? now();

        // Remplissage des champs SEO par défaut (comme dans 'store')
        if (empty($validated['meta_title'])) {
            $validated['meta_title'] = $validated['title'];
        }
        if (empty($validated['meta_description'])) {
            $validated['meta_description'] = RichText::excerpt($validated['content']);
        }

        $post->update($validated);

        return redirect()->route('admin.posts.index')->with('success', 'Article mis à jour avec succès.');
    }

    private function uniqueSlug(string $title): string
    {
        $base = Str::slug($title) ?: 'article';
        $slug = $base;
        $i = 2;

        while (Post::where('slug', $slug)->exists()) {
            $slug = $base . '-' . $i++;
        }

        return $slug;
    }
}
