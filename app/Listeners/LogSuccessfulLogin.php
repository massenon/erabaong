<?php

namespace App\Listeners;

use Illuminate\Auth\Events\Login;
use App\Models\LoginLog;
use Illuminate\Http\Request;
use Illuminate\Contracts\Queue\ShouldQueue; // Utile pour la performance
use Illuminate\Queue\InteractsWithQueue;

// === NOUVEL ATTRIBUT CI-DESSOUS ===
#[\Illuminate\Events\Attributes\Listener]
class LogSuccessfulLogin
{
    protected $request;
    
    /**
     * Create the event listener.
     */
    public function __construct(Request $request)
    {
        $this->request = $request;
    }

    /**
     * Handle the event.
     */
    public function handle(Login $event): void
    {
        // Vérifier si un utilisateur existe avant d'essayer d'accéder à ses propriétés
        if ($event->user) {
            LoginLog::create([
                'user_id' => $event->user->id,
                'email' => $event->user->email,
                'ip_address' => $this->request->ip(),
                'user_agent' => $this->request->userAgent(),
                'successful' => true,
                'login_at' => now(),
            ]);
        }
    }
}