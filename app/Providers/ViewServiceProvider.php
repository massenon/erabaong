<?php

namespace App\Providers;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;
use App\Models\ContactMessage;
use App\Models\Donation;
use App\Models\GuidanceRequest;
use App\Models\Initiation;
use App\Models\VisitRequest;
use App\Models\Order; // Ajoutons aussi les commandes

class ViewServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        // Ce code s'exécute chaque fois qu'une vue du dossier 'admin.partials' est rendue.
        View::composer('admin.partials.*', function ($view) {
            
            // Ne calculer que si un utilisateur est connecté pour éviter les erreurs
            if (auth()->check()) {
                
                // Les compteurs sont mis en cache 60 s : ce composer s'exécute à chaque partial admin rendu.
                $data = Cache::remember('admin.notifications', 60, function () {
                    $since = now()->subDay();

                    $notifications = ContactMessage::orderBy('created_at', 'desc')->take(5)->get()
                        ->concat(Initiation::orderBy('created_at', 'desc')->take(5)->get())
                        ->sortByDesc('created_at')
                        ->take(5)
                        ->values();

                    $count = ContactMessage::where('created_at', '>=', $since)->count()
                        + Initiation::where('created_at', '>=', $since)->count()
                        + GuidanceRequest::where('created_at', '>=', $since)->count()
                        + VisitRequest::where('created_at', '>=', $since)->count()
                        + Order::where('created_at', '>=', $since)->count();

                    return ['notificationCount' => $count, 'notifications' => $notifications];
                });

                // Envoi des variables à la vue
                $view->with($data);
            }
        });
    }
}