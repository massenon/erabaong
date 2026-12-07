<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\View;
use Illuminate\Support\Str;
use Symfony\Component\HttpFoundation\Response;

class SecurityHeaders
{
    /**
     * Ajoute les en-têtes de sécurité HTTP.
     *
     * La politique de contenu (CSP) du site public est en mode « Report-Only » : elle signale les violations dans la
     * console du navigateur sans rien bloquer. Les scripts en ligne portent un « nonce » généré à chaque requête
     * (variable $cspNonce des vues) ; « strict-dynamic » autorise les outils tiers chargés par tracking.js après
     * consentement. Une fois la console propre en production, remplacer par l'en-tête « Content-Security-Policy ».
     * L'administration (éditeur Quill chargé depuis un CDN) n'est pas concernée par la CSP.
     */
    public function handle(Request $request, Closure $next): Response
    {
        $isAdminArea = $request->is('admin', 'admin/*', 'login', 'register', 'forgot-password', 'reset-password/*', 'profile', 'dashboard');

        $nonce = base64_encode(Str::random(16));
        View::share('cspNonce', $nonce);

        $response = $next($request);

        $response->headers->set('X-Content-Type-Options', 'nosniff');
        $response->headers->set('X-Frame-Options', 'SAMEORIGIN');
        $response->headers->set('Referrer-Policy', 'strict-origin-when-cross-origin');
        $response->headers->set('Permissions-Policy', 'camera=(), microphone=(), geolocation=()');
        // Pas de Cross-Origin-Opener-Policy : avec « same-origin », Lighthouse/PageSpeed ne parvient plus à enregistrer
        // la trace du chargement (erreur NO_NAVSTART) et n'affiche aucun score de performance.

        if ($request->isSecure()) {
            $response->headers->set('Strict-Transport-Security', 'max-age=31536000; includeSubDomains');
        }

        if ($isAdminArea) {
            // Les pages d'administration ne doivent pas être indexées.
            $response->headers->set('X-Robots-Tag', 'noindex, nofollow');
        } else {
            $response->headers->set('Content-Security-Policy-Report-Only', implode('; ', [
                "default-src 'self'",
                "script-src 'nonce-{$nonce}' 'strict-dynamic' 'self'",
                "style-src 'self' 'unsafe-inline'",
                "img-src 'self' data: https:",
                "font-src 'self' data:",
                "connect-src 'self' https://www.google-analytics.com https://*.google-analytics.com https://*.tawk.to wss://*.tawk.to",
                "frame-src 'self' https://www.youtube.com https://*.tawk.to",
                "object-src 'none'",
                "base-uri 'self'",
                "form-action 'self'",
                "frame-ancestors 'self'",
            ]));
        }

        return $response;
    }
}
