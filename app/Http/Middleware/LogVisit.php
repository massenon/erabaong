<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use App\Models\Visit;

class LogVisit
{
    public function handle(Request $request, Closure $next)
    {
        // On ne traque pas les visites des admins connectés pour ne pas fausser les stats
        if (auth()->check()) {
            return $next($request);
        }

        // On ne traque pas les requêtes de formulaire (POST, PUT, etc.)
        if (!$request->isMethod('GET')) {
            return $next($request);
        }

        // Ni les robots d'indexation, ni les préchargements : ils fausseraient les statistiques.
        if ($this->isBot($request->userAgent()) || $request->headers->get('Purpose') === 'prefetch') {
            return $next($request);
        }

        $visitable = null;
        $route = $request->route();

        // On vérifie si la route a un paramètre 'post' ou 'product'
        if ($route->hasParameter('post')) {
            $visitable = $route->parameter('post');
        } elseif ($route->hasParameter('product')) {
            $visitable = $route->parameter('product');
        }

        // Identifiant anonyme du navigateur (cookie propriétaire, 13 mois) : compte les visiteurs uniques plus fidèlement que l'IP.
        $visitorId = $request->cookie('eraba_vid');
        if (! is_string($visitorId) || ! \Illuminate\Support\Str::isUuid($visitorId)) {
            $visitorId = (string) \Illuminate\Support\Str::uuid();
        }
        cookie()->queue(cookie('eraba_vid', $visitorId, 60 * 24 * 395, '/', null, $request->isSecure(), true, false, 'lax'));

        $visitData = [
            'visitor_id' => $visitorId,
            'session_id' => $request->session()->getId(),
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent(),
            'url' => $request->path(),
            'referer' => str((string) $request->headers->get('referer'))->limit(500, '')->value() ?: null,
            'source' => \App\Support\TrafficSource::classify($request),
            'utm_source' => str((string) $request->query('utm_source'))->limit(250, '')->value() ?: null,
            'utm_medium' => str((string) $request->query('utm_medium'))->limit(250, '')->value() ?: null,
            'utm_campaign' => str((string) $request->query('utm_campaign'))->limit(250, '')->value() ?: null,
        ];

        // Si on a trouvé un modèle (Post ou Product), on l'associe
        if ($visitable) {
            $visitData['visitable_id'] = $visitable->id;
            $visitData['visitable_type'] = get_class($visitable);
        }
        
        Visit::create($visitData);

        return $next($request);
    }

    private function isBot(?string $userAgent): bool
    {
        if ($userAgent === null || $userAgent === '') {
            return true;
        }

        return (bool) preg_match('/bot|crawl|spider|slurp|facebookexternalhit|whatsapp|preview|headless|lighthouse|pingdom|uptime|curl|wget|python-requests/i', $userAgent);
    }
}
