<?php

namespace App\Support;

use App\Models\Setting;
use Illuminate\Support\Str;

class Seo
{
    public const DEFAULT_DESCRIPTION = "ERABA est une ONG culturelle et spirituelle dédiée à la révélation des vérités ancestrales et au cheminement vers l'abondance.";

    public const DEFAULT_IMAGE = 'assets/images/sliders/1.jpg';

    public static function siteName(): string
    {
        return Setting::get('seo_site_title', 'ERABA');
    }

    public static function description(?string $description): string
    {
        $description = trim(preg_replace('/\s+/', ' ', html_entity_decode(strip_tags((string) $description), ENT_QUOTES | ENT_HTML5, 'UTF-8')));

        return Str::limit($description ?: Setting::get('seo_default_description', self::DEFAULT_DESCRIPTION), 160);
    }

    /**
     * URL absolue d'une image (chemin public, chemin du disque "public" ou URL complète).
     */
    public static function imageUrl(?string $image): string
    {
        $image = $image ?: Setting::get('seo_default_image', self::DEFAULT_IMAGE);

        if (Str::startsWith($image, ['http://', 'https://'])) {
            return $image;
        }

        return asset(Str::startsWith($image, ['assets/', 'storage/']) ? $image : 'storage/' . $image);
    }

    public static function canonical(): string
    {
        $url = url()->current();
        $page = (int) request()->query('page', 1);

        return $page > 1 ? $url . '?page=' . $page : $url;
    }

    /**
     * Fil d'Ariane déduit de la route courante. Le dernier élément est le titre de la page.
     *
     * @return array<int, array{name: string, url: string}>
     */
    public static function breadcrumbs(string $currentTitle): array
    {
        $route = request()->route()?->getName();

        if (! $route || $route === 'home') {
            return [];
        }

        $parent = match (true) {
            str_starts_with($route, 'a-propos.') => ['À propos', route('a-propos.mission')],
            str_starts_with($route, 'enseignements.') => ['Nos enseignements', route('enseignements.guidance')],
            str_starts_with($route, 'soutenir.') => ['Nous soutenir', route('soutenir.don')],
            $route === 'posts.show' => ['Actualités', route('actualites')],
            $route === 'products.show', str_starts_with($route, 'cart.'), str_starts_with($route, 'checkout.') => ['Boutique', route('boutique')],
            default => null,
        };

        $items = [['name' => 'Accueil', 'url' => route('home')]];

        if ($parent && $parent[1] !== url()->current()) {
            $items[] = ['name' => $parent[0], 'url' => $parent[1]];
        }

        $items[] = ['name' => $currentTitle ?: self::siteName(), 'url' => url()->current()];

        return $items;
    }

    public static function breadcrumbSchema(array $items): ?array
    {
        if (count($items) < 2) {
            return null;
        }

        return [
            '@type' => 'BreadcrumbList',
            'itemListElement' => collect($items)->values()->map(fn ($item, $i) => [
                '@type' => 'ListItem',
                'position' => $i + 1,
                'name' => $item['name'],
                'item' => $item['url'],
            ])->all(),
        ];
    }

    public static function organizationSchema(): array
    {
        $sameAs = array_values(array_filter([
            Setting::get('social_facebook'),
            Setting::get('social_twitter'),
            Setting::get('social_youtube'),
        ]));

        return array_filter([
            '@type' => 'NGO',
            '@id' => url('/') . '#organization',
            'name' => Setting::get('app_name', 'ERABA'),
            'alternateName' => "Royaume d'Amour, de Bonheur et d'Abondance",
            'url' => url('/'),
            'logo' => asset('assets/images/logo/eraba-logo.png'),
            'email' => Setting::get('contact_email', 'contact@erabaong.com'),
            'telephone' => Setting::get('contact_phone', '+229 01 96 72 08 74'),
            'address' => [
                '@type' => 'PostalAddress',
                'streetAddress' => Setting::get('contact_address', 'Doudoua, Zone Nago'),
                'addressCountry' => 'BJ',
            ],
            'sameAs' => $sameAs ?: null,
        ]);
    }

    public static function websiteSchema(): array
    {
        return [
            '@type' => 'WebSite',
            '@id' => url('/') . '#website',
            'url' => url('/'),
            'name' => self::siteName(),
            'inLanguage' => 'fr',
            'publisher' => ['@id' => url('/') . '#organization'],
        ];
    }

    /**
     * Schéma FAQPage construit à partir des accordéons de la page (question = bouton .accordion-title,
     * réponse = .accordion-body du même élément). Retourne null s'il n'y a aucune paire question/réponse.
     */
    public static function faqSchema(string $html): ?array
    {
        if (! str_contains($html, 'accordion-item')) {
            return null;
        }

        $dom = new \DOMDocument();
        @$dom->loadHTML('<?xml encoding="utf-8" ?><div>' . $html . '</div>');
        $xpath = new \DOMXPath($dom);
        $entities = [];

        foreach ($xpath->query("//*[contains(concat(' ', normalize-space(@class), ' '), ' accordion-item ')]") as $item) {
            $q = $xpath->query(".//*[contains(concat(' ', normalize-space(@class), ' '), ' accordion-title ')]", $item)->item(0);
            $a = $xpath->query(".//*[contains(concat(' ', normalize-space(@class), ' '), ' accordion-body ')]", $item)->item(0);
            $question = $q ? trim(preg_replace('/\s+/u', ' ', $q->textContent)) : '';
            $answer = $a ? trim(preg_replace('/\s+/u', ' ', $a->textContent)) : '';
            if ($question !== '' && $answer !== '') {
                $entities[] = [
                    '@type' => 'Question',
                    'name' => $question,
                    'acceptedAnswer' => ['@type' => 'Answer', 'text' => $answer],
                ];
            }
        }

        return $entities ? ['@type' => 'FAQPage', 'mainEntity' => $entities] : null;
    }

    /**
     * Sérialise un graphe JSON-LD prêt à être inséré dans <script type="application/ld+json">.
     */
    public static function jsonLd(array $nodes): string
    {
        return json_encode(
            ['@context' => 'https://schema.org', '@graph' => array_values(array_filter($nodes))],
            JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG | JSON_HEX_AMP
        );
    }
}
