<?php

namespace App\Support;

use Illuminate\Http\Request;

/**
 * Classe l'origine d'une visite : direct, organic (moteurs), social, paid (publicité),
 * referral (autre site) ou internal (navigation entre pages du site).
 */
class TrafficSource
{
    public const LABELS = [
        'organic' => 'Recherche organique',
        'social' => 'Réseaux sociaux',
        'direct' => 'Accès direct',
        'paid' => 'Campagnes payantes',
        'referral' => 'Sites référents',
    ];

    private const SEARCH_ENGINES = ['google.', 'bing.', 'duckduckgo.', 'yahoo.', 'ecosia.', 'qwant.', 'yandex.', 'baidu.', 'startpage.'];

    private const SOCIAL_NETWORKS = [
        'facebook.', 'fb.com', 'm.me', 'instagram.', 't.co', 'twitter.', 'x.com', 'linkedin.', 'lnkd.in',
        'youtube.', 'youtu.be', 'tiktok.', 'pinterest.', 'whatsapp.', 'wa.me', 't.me', 'telegram.', 'reddit.',
    ];

    private const PAID_MEDIUMS = ['cpc', 'ppc', 'paid', 'paidsearch', 'paid_social', 'display', 'ads', 'banner'];

    public static function classify(Request $request): string
    {
        $medium = strtolower((string) $request->query('utm_medium'));

        if ($request->query('gclid') || in_array($medium, self::PAID_MEDIUMS, true)) {
            return 'paid';
        }

        $utmSource = strtolower((string) $request->query('utm_source'));

        if ($medium === 'social' || $request->query('fbclid') || self::matches($utmSource . '.', self::SOCIAL_NETWORKS)) {
            return 'social';
        }

        if ($medium === 'organic' || self::matches($utmSource . '.', self::SEARCH_ENGINES)) {
            return 'organic';
        }

        $referer = (string) $request->headers->get('referer');
        $host = strtolower((string) parse_url($referer, PHP_URL_HOST));

        if ($host === '') {
            return 'direct';
        }

        if ($host === $request->getHost() || str_ends_with($host, '.' . $request->getHost())) {
            return 'internal';
        }

        return match (true) {
            self::matches($host, self::SEARCH_ENGINES) => 'organic',
            self::matches($host, self::SOCIAL_NETWORKS) => 'social',
            default => 'referral',
        };
    }

    private static function matches(string $haystack, array $needles): bool
    {
        if ($haystack === '' || $haystack === '.') {
            return false;
        }

        foreach ($needles as $needle) {
            if (str_contains($haystack, $needle)) {
                return true;
            }
        }

        return false;
    }
}
