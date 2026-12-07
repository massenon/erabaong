<?php

namespace App\Models;

use App\Models\Concerns\LogsAdminChanges;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

/**
 * Personnalisation d'une page d'origine du site (identifiée par le nom de sa route) :
 * référencement toujours, corps de page si `use_custom_body` est activé.
 */
class StaticPage extends Model
{
    use LogsAdminChanges;

    protected static string $activityLabel = 'Page d\'origine';

    protected $fillable = ['route_name', 'title', 'meta_title', 'meta_description', 'og_image', 'body', 'use_custom_body'];

    protected function casts(): array
    {
        return ['use_custom_body' => 'boolean'];
    }

    protected function activityAttributes(): array
    {
        return ['route_name', 'title', 'meta_title', 'meta_description', 'og_image', 'use_custom_body'];
    }

    /**
     * Pages d'origine personnalisables (nom de route => réglages). Accès par tableau : les noms de route
     * contiennent des points, que config('...') interpréterait comme des niveaux imbriqués.
     *
     * @return array<string, array{label: string, view: string, body: bool}>
     */
    public static function pages(): array
    {
        return config('static_pages.pages', []);
    }

    public static function forRoute(string $route): ?self
    {
        $page = Cache::remember('static_page.' . $route, 3600, fn () => static::where('route_name', $route)->first() ?? false);

        return $page ?: null;
    }

    protected static function booted(): void
    {
        $forget = fn (self $page) => Cache::forget('static_page.' . $page->route_name);

        static::saved($forget);
        static::deleted($forget);
    }
}
