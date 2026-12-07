<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class Honeypot
{
    public const FIELD = 'website_url';

    /**
     * Les robots remplissent le champ caché : on simule un succès sans rien traiter.
     */
    public function handle(Request $request, Closure $next): Response
    {
        if ($request->isMethod('POST') && filled($request->input(self::FIELD))) {
            return redirect()->back()->with('success', 'Merci, votre demande a bien été envoyée.');
        }

        return $next($request);
    }
}
