<?php

namespace App\Support;

use DOMDocument;
use DOMElement;
use DOMNode;
use DOMXPath;

/**
 * Extrait le texte éditorial d'une page d'origine (titres, paragraphes, listes, images)
 * pour pré-remplir l'éditeur : l'administrateur part du contenu actuel au lieu d'une page blanche.
 */
class StaticPageImporter
{
    /** Zones décoratives ou interactives ignorées. */
    private const SKIP_XPATH = [
        './/section[contains(@class,"page-title")]',
        './/form', './/script', './/style', './/nav', './/button', './/noscript', './/header', './/footer',
        './/*[contains(@class,"breadcrumb")]', './/*[contains(@class,"social")]', './/*[contains(@class,"bg-img")]',
        './/*[contains(@class,"widget")]', './/*[contains(@class,"sidebar")]',
    ];

    public static function fromView(string $view): string
    {
        $html = view($view, ['errors' => new \Illuminate\Support\ViewErrorBag()])->render();

        $dom = new DOMDocument();
        libxml_use_internal_errors(true);
        $dom->loadHTML('<?xml encoding="UTF-8">' . $html);
        libxml_clear_errors();

        $xpath = new DOMXPath($dom);
        $main = $xpath->query('//main')->item(0);

        if (! $main) {
            return '';
        }

        foreach (self::SKIP_XPATH as $query) {
            foreach (iterator_to_array($xpath->query($query, $main)) as $node) {
                $node->parentNode?->removeChild($node);
            }
        }

        $blocks = [];

        foreach ($xpath->query('.//h1|.//h2|.//h3|.//h4|.//h5|.//p|.//ul|.//ol|.//blockquote|.//img', $main) as $node) {
            if (self::hasBlockAncestor($node, $main)) {
                continue;
            }

            $block = self::convert($dom, $node);

            if ($block !== null && ($blocks === [] || end($blocks) !== $block)) {
                $blocks[] = $block;
            }
        }

        return RichText::sanitize(implode("\n", $blocks));
    }

    /**
     * Un titre, paragraphe, liste ou image déjà contenu dans un autre bloc est traité avec son parent.
     */
    private static function hasBlockAncestor(DOMNode $node, DOMNode $stop): bool
    {
        for ($parent = $node->parentNode; $parent && $parent !== $stop; $parent = $parent->parentNode) {
            if ($parent instanceof DOMElement && in_array($parent->tagName, ['p', 'ul', 'ol', 'li', 'blockquote', 'h1', 'h2', 'h3', 'h4', 'h5'], true)) {
                return true;
            }
        }

        return false;
    }

    private static function convert(DOMDocument $dom, DOMElement $node): ?string
    {
        $tag = $node->tagName;

        if ($tag === 'img') {
            $src = $node->getAttribute('src');

            return $src ? '<p><img src="' . e($src) . '" alt="' . e($node->getAttribute('alt')) . '"></p>' : null;
        }

        // Paragraphes qui ne sont qu'un bouton ou un lien d'appel à l'action : ignorés.
        if ($tag === 'p' && self::onlyButtons($node)) {
            return null;
        }

        $text = self::normalize(trim($node->textContent));

        if ($text === '') {
            return $tag === 'p' && $node->getElementsByTagName('img')->length ? self::inner($dom, $node, 'p') : null;
        }

        return match (true) {
            in_array($tag, ['h1', 'h2'], true) => '<h2>' . e($text) . '</h2>',
            in_array($tag, ['h3', 'h4', 'h5'], true) => '<h3>' . e($text) . '</h3>',
            $tag === 'p' => self::inner($dom, $node, 'p'),
            $tag === 'blockquote' => self::inner($dom, $node, 'blockquote'),
            default => self::list($dom, $node),
        };
    }

    private static function onlyButtons(DOMElement $node): bool
    {
        $links = $node->getElementsByTagName('a');

        return $links->length > 0 && strpos((string) $links->item(0)->getAttribute('class'), 'btn') !== false && self::normalize($node->textContent) === self::normalize($links->item(0)->textContent);
    }

    private static function inner(DOMDocument $dom, DOMElement $node, string $wrapper): string
    {
        $html = '';

        foreach ($node->childNodes as $child) {
            $html .= $dom->saveHTML($child);
        }

        return "<{$wrapper}>" . self::markdown(self::normalize($html)) . "</{$wrapper}>";
    }

    private static function list(DOMDocument $dom, DOMElement $list): ?string
    {
        $items = [];

        foreach ($list->getElementsByTagName('li') as $li) {
            // Éléments de menu / boutons : ignorés.
            if (strpos((string) $li->getAttribute('class'), 'nav') !== false || self::normalize($li->textContent) === '') {
                continue;
            }

            $html = '';
            foreach ($li->childNodes as $child) {
                $html .= $dom->saveHTML($child);
            }
            $items[] = '<li>' . self::markdown(self::normalize($html)) . '</li>';
        }

        return $items ? '<' . $list->tagName . '>' . implode('', $items) . '</' . $list->tagName . '>' : null;
    }

    private static function normalize(string $text): string
    {
        return trim(preg_replace('/\s+/u', ' ', str_replace("\xC2\xA0", ' ', $text)));
    }

    /**
     * Le texte d'origine contient des **mots en gras** à la façon Markdown : on les convertit en vrai gras.
     */
    private static function markdown(string $html): string
    {
        return preg_replace('/\*\*(.+?)\*\*/u', '<strong>$1</strong>', $html);
    }
}
