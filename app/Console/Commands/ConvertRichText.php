<?php

namespace App\Console\Commands;

use App\Models\Post;
use App\Models\Product;
use App\Support\RichText;
use Illuminate\Console\Command;

class ConvertRichText extends Command
{
    protected $signature = 'content:convert-rich-text {--dry-run : Affiche le nombre de lignes concernées sans écrire}';

    protected $description = 'Convertit le contenu historique (texte brut ou HTML Summernote) en HTML nettoyé pour Quill';

    public function handle(): int
    {
        $changed = 0;

        foreach ([[Post::class, 'content'], [Product::class, 'description']] as [$model, $column]) {
            $model::query()->each(function ($row) use ($column, &$changed) {
                $clean = RichText::sanitize($row->{$column});

                if ($clean !== (string) $row->{$column}) {
                    $changed++;

                    if (! $this->option('dry-run')) {
                        $row->forceFill([$column => $clean])->saveQuietly();
                    }
                }
            });
        }

        $this->info(($this->option('dry-run') ? '[simulation] ' : '') . "{$changed} enregistrement(s) converti(s).");

        return self::SUCCESS;
    }
}
