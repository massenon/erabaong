<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class Media extends Model
{
    use \App\Models\Concerns\LogsAdminChanges;

    protected static string $activityLabel = 'Média';

    protected $table = 'media';

    protected $fillable = [
        'name', 'type', 'path', 'thumb_path', 'mime', 'size', 'original_size',
        'width', 'height', 'alt', 'title', 'uploaded_by',
    ];

    public function uploader()
    {
        return $this->belongsTo(User::class, 'uploaded_by');
    }

    public function url(): string
    {
        return Storage::disk('public')->url($this->path);
    }

    public function thumbUrl(): ?string
    {
        return $this->thumb_path ? Storage::disk('public')->url($this->thumb_path) : null;
    }

    public function isImage(): bool
    {
        return $this->type === 'image';
    }

    public function humanSize(): string
    {
        $bytes = (float) $this->size;

        foreach (['o', 'Ko', 'Mo', 'Go'] as $unit) {
            if ($bytes < 1024 || $unit === 'Go') {
                return round($bytes, $unit === 'o' ? 0 : 1) . ' ' . $unit;
            }
            $bytes /= 1024;
        }

        return '';
    }

    /**
     * Pourcentage d'espace gagné par la compression (images uniquement).
     */
    public function savedPercent(): ?int
    {
        if (! $this->original_size || $this->original_size <= $this->size) {
            return null;
        }

        return (int) round((1 - $this->size / $this->original_size) * 100);
    }

    protected static function booted(): void
    {
        static::deleting(function (self $media) {
            Storage::disk('public')->delete(array_filter([$media->path, $media->thumb_path]));
        });
    }
}
