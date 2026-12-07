<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

class Setting extends Model
{
    use HasFactory;

    protected $table = 'settings';

    protected $fillable = [
        'key',
        'value',
    ];

    private const CACHE_KEY = 'settings.all';

    /**
     * Tous les réglages sous forme clé => valeur (mis en cache).
     */
    /** Copie en mémoire pour la durée de la requête : évite une lecture du cache (donc de la base) par appel à get(). */
    private static ?array $memo = null;

    public static function allCached(): array
    {
        return self::$memo ??= Cache::rememberForever(self::CACHE_KEY, fn () => static::pluck('value', 'key')->all());
    }

    public static function get(string $key, mixed $default = null): mixed
    {
        $value = static::allCached()[$key] ?? null;

        return filled($value) ? $value : $default;
    }

    public static function flushCache(): void
    {
        self::$memo = null;
        Cache::forget(self::CACHE_KEY);
    }

    protected static function booted(): void
    {
        static::saved(fn () => static::flushCache());
        static::deleted(fn () => static::flushCache());
    }
}
