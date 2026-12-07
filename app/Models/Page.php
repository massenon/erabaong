<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

class Page extends Model
{
    use \App\Models\Concerns\LogsAdminChanges;

    protected static string $activityLabel = 'Page';

    protected $fillable = [
        'title', 'slug', 'content', 'meta_title', 'meta_description', 'image', 'is_published', 'show_in_footer',
    ];

    protected function casts(): array
    {
        return [
            'is_published' => 'boolean',
            'show_in_footer' => 'boolean',
        ];
    }

    public function scopePublished($query)
    {
        return $query->where('is_published', true);
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    public function url(): string
    {
        return route('cms.page', $this->slug);
    }

    /**
     * Pages publiées affichées dans le pied de page (mises en cache).
     */
    public static function footerLinks()
    {
        return Cache::remember('pages.footer', 3600, fn () => static::published()
            ->where('show_in_footer', true)
            ->orderBy('title')
            ->get(['title', 'slug']));
    }

    protected static function booted(): void
    {
        $forget = function () {
            Cache::forget('pages.footer');
            Cache::forget('sitemap.xml');
        };

        static::saved($forget);
        static::deleted($forget);
    }
}
