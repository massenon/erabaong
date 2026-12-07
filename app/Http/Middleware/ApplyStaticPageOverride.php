<?php

namespace App\Http\Middleware;

use App\Models\StaticPage;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\View;
use Symfony\Component\HttpFoundation\Response;

/**
 * Met à disposition des vues (partial SEO) la personnalisation de la page demandée, si elle existe.
 */
class ApplyStaticPageOverride
{
    public function handle(Request $request, Closure $next): Response
    {
        $name = $request->route()?->getName();

        if ($name && isset(StaticPage::pages()[$name]) && $request->isMethod('GET')) {
            View::share('seoOverride', StaticPage::forRoute($name));
        }

        return $next($request);
    }
}
