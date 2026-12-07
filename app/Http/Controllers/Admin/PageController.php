<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Page;
use App\Support\RichText;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class PageController extends Controller
{
    /**
     * Segments réservés : une page ne peut pas masquer une route existante.
     */
    private const RESERVED_SLUGS = ['admin', 'login', 'sitemap', 'storage', 'api'];

    public function index()
    {
        return view('admin.pages.cms.index', ['pages' => Page::orderBy('title')->get()]);
    }

    public function create()
    {
        return view('admin.pages.cms.create', ['page' => new Page(['is_published' => true])]);
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);
        $data['slug'] = $this->uniqueSlug($data['slug'] ?? $data['title']);

        $page = Page::create($data);

        return redirect()->route('admin.cms-pages.edit', $page)->with('success', 'Page créée.');
    }

    public function edit(Page $cms_page)
    {
        return view('admin.pages.cms.edit', ['page' => $cms_page]);
    }

    public function update(Request $request, Page $cms_page)
    {
        $data = $this->validated($request);
        // Le slug n'est modifiable que volontairement (champ explicite), jamais déduit du titre.
        $data['slug'] = filled($request->input('slug')) ? $this->uniqueSlug($data['slug'], $cms_page->id) : $cms_page->slug;

        $cms_page->update($data);

        return redirect()->route('admin.cms-pages.edit', $cms_page)->with('success', 'Page enregistrée.');
    }

    public function destroy(Page $cms_page)
    {
        $cms_page->delete();

        return redirect()->route('admin.cms-pages.index')->with('success', 'Page supprimée.');
    }

    private function validated(Request $request): array
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'slug' => ['nullable', 'string', 'max:120', 'regex:/^[a-z0-9]+(?:-[a-z0-9]+)*$/'],
            'content' => ['required', 'string'],
            'meta_title' => ['nullable', 'string', 'max:255'],
            'meta_description' => ['nullable', 'string', 'max:300'],
            'image' => ['nullable', 'string', 'max:255'],
            'is_published' => ['sometimes', 'boolean'],
            'show_in_footer' => ['sometimes', 'boolean'],
        ]);

        $data['content'] = RichText::sanitize($data['content']);
        $data['is_published'] = $request->boolean('is_published');
        $data['show_in_footer'] = $request->boolean('show_in_footer');
        $data['meta_description'] = $data['meta_description'] ?? null ?: RichText::excerpt($data['content']);

        return $data;
    }

    private function uniqueSlug(string $source, ?int $ignoreId = null): string
    {
        $base = Str::slug($source) ?: 'page';

        if (in_array($base, self::RESERVED_SLUGS, true)) {
            $base .= '-page';
        }

        $slug = $base;
        $i = 2;

        while (Page::where('slug', $slug)->when($ignoreId, fn ($q) => $q->where('id', '!=', $ignoreId))->exists()) {
            $slug = $base . '-' . $i++;
        }

        return $slug;
    }
}
