<?php


public function boot()
{
    $this->configureRateLimiting();

    $this->routes(function () {
        Route::middleware('api')
            ->prefix('api')
            ->group(base_path('routes/api.php'));

        Route::middleware('web')
            ->group(base_path('routes/web.php'));
            
        // AJOUTER CE BLOC
        Route::middleware('web')
            ->prefix('admin')
            ->name('admin.') // Pour nommer les routes (ex: admin.dashboard)
            ->namespace('App\Http\Controllers\Admin') // Pour que Laravel cherche les contrôleurs dans le bon dossier
            ->group(base_path('routes/admin.php'));
    });
}