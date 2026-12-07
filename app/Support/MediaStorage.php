<?php

namespace App\Support;

use App\Models\Media;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Intervention\Image\Drivers\Gd\Driver;
use Intervention\Image\ImageManager;

/**
 * Enregistre un fichier dans la médiathèque. Les images sont réorientées, redimensionnées et
 * recompressées ; une miniature est générée pour la grille d'administration.
 */
class MediaStorage
{
    public const MAX_IMAGE_DIMENSION = 2000;
    public const THUMB_DIMENSION = 400;

    public const IMAGE_MIMES = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];

    /**
     * Types acceptés : mime => [type, taille max en Ko].
     */
    public const ALLOWED = [
        'image/jpeg' => ['image', 20480],
        'image/png' => ['image', 20480],
        'image/gif' => ['image', 20480],
        'image/webp' => ['image', 20480],
        'application/pdf' => ['pdf', 20480],
        'video/mp4' => ['video', 102400],
        'video/webm' => ['video', 102400],
    ];

    private ImageManager $images;

    public function __construct()
    {
        $this->images = new ImageManager(new Driver());
    }

    public static function allowedMimes(): string
    {
        return implode(',', array_keys(self::ALLOWED));
    }

    public function store(UploadedFile $file, ?User $user = null): Media
    {
        $mime = $file->getMimeType();
        [$type, $maxKb] = self::ALLOWED[$mime] ?? abort(422, 'Type de fichier non autorisé.');

        abort_if($file->getSize() > $maxKb * 1024, 422, "Fichier trop volumineux (maximum {$maxKb} Ko).");

        $original = $file->getClientOriginalName();
        $base = Str::slug(pathinfo($original, PATHINFO_FILENAME)) ?: 'fichier';
        $directory = 'media/' . now()->format('Y/m');
        $disk = Storage::disk('public');

        $attributes = [
            'name' => Str::limit($original, 250, ''),
            'type' => $type,
            'mime' => $mime,
            'uploaded_by' => $user?->id,
            'alt' => $type === 'image' ? str_replace('-', ' ', $base) : null,
        ];

        if ($type !== 'image' || $mime === 'image/gif') {
            // PDF, vidéos et GIF animés : conservés tels quels.
            $extension = $mime === 'application/pdf' ? 'pdf' : ($mime === 'video/webm' ? 'webm' : ($mime === 'image/gif' ? 'gif' : 'mp4'));
            $path = $directory . '/' . $base . '-' . Str::random(8) . '.' . $extension;
            $disk->putFileAs($directory, $file, basename($path));

            if ($mime === 'image/gif') {
                [$width, $height] = getimagesize($file->getRealPath()) ?: [null, null];
                $attributes += ['width' => $width, 'height' => $height];
            }

            return Media::create($attributes + [
                'path' => $path,
                'size' => $file->getSize(),
                'original_size' => $file->getSize(),
            ]);
        }

        return $this->storeImage($file, $mime, $base, $directory, $attributes);
    }

    private function storeImage(UploadedFile $file, string $mime, string $base, string $directory, array $attributes): Media
    {
        $disk = Storage::disk('public');
        $image = $this->images->decodePath($file->getRealPath())->orient();
        $image->scaleDown(self::MAX_IMAGE_DIMENSION, self::MAX_IMAGE_DIMENSION);

        $extension = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp'][$mime];
        $encoded = $image->encodeUsingMediaType($mime, quality: 82);
        $binary = $encoded->toString();

        // On ne garde la version recompressée que si elle est réellement plus légère.
        $originalSize = $file->getSize();
        if (strlen($binary) >= $originalSize && $image->width() <= self::MAX_IMAGE_DIMENSION && $image->height() <= self::MAX_IMAGE_DIMENSION) {
            $binary = file_get_contents($file->getRealPath());
        }

        $name = $base . '-' . Str::random(8);
        $path = "{$directory}/{$name}.{$extension}";
        $disk->put($path, $binary);

        $thumb = $this->images->decodeBinary($binary)->scaleDown(self::THUMB_DIMENSION, self::THUMB_DIMENSION);
        $thumbPath = "{$directory}/{$name}-thumb.{$extension}";
        $disk->put($thumbPath, $thumb->encodeUsingMediaType($mime, quality: 75)->toString());

        return Media::create($attributes + [
            'path' => $path,
            'thumb_path' => $thumbPath,
            'size' => strlen($binary),
            'original_size' => $originalSize,
            'width' => $image->width(),
            'height' => $image->height(),
        ]);
    }
}
