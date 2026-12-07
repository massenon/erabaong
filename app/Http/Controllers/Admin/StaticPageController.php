<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\StaticPage;
use App\Support\RichText;
use App\Support\StaticPageImporter;
use Illuminate\Http\Request;

class StaticPageController extends Controller
{
    public function index()
    {
        return view('admin.pages.static.index', [
            'pages' => StaticPage::pages(),
            'overrides' => StaticPage::all()->keyBy('route_name'),
        ]);
    }

    public function edit(string $key)
    {
        $config = $this->config($key);

        return view('admin.pages.static.edit', [
            'key' => $key,
            'config' => $config,
            'page' => StaticPage::where('route_name', $key)->first() ?? new StaticPage(['route_name' => $key]),
            'url' => route($key),
        ]);
    }

    public function update(Request $request, string $key)
    {
        $config = $this->config($key);

        $data = $request->validate([
            'title' => ['nullable', 'string', 'max:255'],
            'meta_title' => ['nullable', 'string', 'max:255'],
            'meta_description' => ['nullable', 'string', 'max:300'],
            'og_image' => ['nullable', 'string', 'max:255'],
            'body' => ['nullable', 'string'],
            'use_custom_body' => ['sometimes', 'boolean'],
        ]);

        $useBody = $config['body'] && $request->boolean('use_custom_body');
        $body = $config['body'] ? RichText::sanitize($data['body'] ?? '') : null;

        if ($useBody && $body === '') {
            return back()->withInput()->withErrors(['body' => 'Le contenu ne peut pas être vide quand « Utiliser ma version » est activé.']);
        }

        StaticPage::updateOrCreate(['route_name' => $key], [
            'title' => $data['title'] ?? null,
            'meta_title' => $data['meta_title'] ?? null,
            'meta_description' => $data['meta_description'] ?? null,
            'og_image' => $data['og_image'] ?? null,
            'body' => $body,
            'use_custom_body' => $useBody,
        ]);

        return redirect()->route('admin.static-pages.edit', $key)->with('success', 'Page enregistrée.');
    }

    /**
     * Texte actuel de la page d'origine, pour pré-remplir l'éditeur.
     */
    public function import(string $key)
    {
        $config = $this->config($key);
        abort_unless($config['body'], 404);

        return response()->json(['html' => StaticPageImporter::fromView($config['view'])]);
    }

    /**
     * Revient à la page d'origine (supprime la personnalisation).
     */
    public function destroy(string $key)
    {
        $this->config($key);

        StaticPage::where('route_name', $key)->get()->each->delete();

        return redirect()->route('admin.static-pages.index')->with('success', 'Page d\'origine rétablie.');
    }

    private function config(string $key): array
    {
        return StaticPage::pages()[$key] ?? abort(404);
    }
}
