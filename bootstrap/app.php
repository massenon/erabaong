<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Support\Facades\Route;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
        // 'then' permet de charger des fichiers de routes additionnels.
        then: function () {
            // On déclare ici notre groupe de routes pour l'administration.
            Route::middleware(['web', 'auth'])
                ->prefix('admin')
                ->name('admin.')
                ->group(__DIR__.'/../routes/admin.php');
        }
    )
    ->withMiddleware(function (Middleware $middleware) {
        // Logique de redirection pour les utilisateurs non authentifiés.
        $middleware->redirectGuestsTo(function ($request) {
            if ($request->is('admin/*') || $request->is('admin')) {
                return route('login');
            }
            return route('login');
        });

        $middleware->alias([
            'track_visit' => \App\Http\Middleware\LogVisit::class,
            'role' => \App\Http\Middleware\EnsureRole::class,
            'honeypot' => \App\Http\Middleware\Honeypot::class,
            'static_override' => \App\Http\Middleware\ApplyStaticPageOverride::class,
        ]);

        $middleware->web(append: [
            \App\Http\Middleware\SecurityHeaders::class,
        ]);

    })
    ->withExceptions(function (Exceptions $exceptions) {
        //
    })
    ->withEvents()->create();