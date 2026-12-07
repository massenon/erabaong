<?php

namespace App\Support;

use Stevebauman\Purify\Facades\Purify;

class RichText
{
    /**
     * Nettoie le HTML produit par l'éditeur (Quill) : supprime scripts, handlers, styles dangereux.
     * Le texte brut historique (sans balises) est converti en paragraphes.
     */
    public static function sanitize(?string $html): string
    {
        $html = trim((string) $html);

        if ($html === '') {
            return '';
        }

        if ($html === strip_tags($html)) {
            $html = self::plainTextToHtml($html);
        }

        return trim(Purify::clean($html));
    }

    public static function plainTextToHtml(string $text): string
    {
        $paragraphs = preg_split('/\R{2,}/', trim($text)) ?: [];

        return collect($paragraphs)
            ->map(fn ($p) => '<p>' . nl2br(e(trim($p))) . '</p>')
            ->implode('');
    }

    /**
     * Texte brut d'un contenu riche (extraits, meta description).
     */
    public static function excerpt(?string $html, int $limit = 155): string
    {
        $text = html_entity_decode(strip_tags(str_replace(['</p>', '<br>', '<br/>', '</li>'], ' ', (string) $html)), ENT_QUOTES | ENT_HTML5, 'UTF-8');

        return \Illuminate\Support\Str::limit(trim(preg_replace('/\s+/', ' ', $text)), $limit);
    }
}
