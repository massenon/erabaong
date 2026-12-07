<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Product extends Model
{
    use \App\Models\Concerns\LogsAdminChanges;

    protected static string $activityLabel = 'Produit';

    use HasFactory;
    protected $fillable = [
        'product_category_id',
        'name',
        'slug',
        'description',
        'price',
        'image',
        'is_visible'
    ];

    protected static function booted(): void
    {
        $forget = fn () => \Illuminate\Support\Facades\Cache::forget('sitemap.xml');
        static::saved($forget);
        static::deleted($forget);
    }

    public function category()
    {
        return $this->belongsTo(ProductCategory::class, 'product_category_id');
    }

    public function visits()
    {
        return $this->morphMany(Visit::class, 'visitable');
    }
}