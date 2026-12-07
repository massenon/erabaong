<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Post extends Model
{
    use \App\Models\Concerns\LogsAdminChanges;

    protected static string $activityLabel = 'Article';

    use HasFactory;
    // Fichier: app/Models/Post.php

    protected function casts(): array
    {
        return ['published_at' => 'datetime'];
    }

    /**
     * Articles visibles publiquement : publiés, ou sans date (contenu historique).
     */
    public function scopePublished($query)
    {
        return $query->where(function ($q) {
            $q->whereNull('published_at')->orWhere('published_at', '<=', now());
        });
    }

    protected $fillable = [
        'category_id', 
        'title', 
        'slug', 
        'meta_title', // AJOUTER
        'meta_description', // AJOUTER
        'content', 
        'image', 
        'published_at'
    ];
        
    // Définit la relation : un Post appartient à une Category
    protected static function booted(): void
    {
        $forget = fn () => \Illuminate\Support\Facades\Cache::forget('sitemap.xml');
        static::saved($forget);
        static::deleted($forget);
    }

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function visits()
    {
        return $this->morphMany(Visit::class, 'visitable');
    }
}
