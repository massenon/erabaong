<?php
namespace App\Listeners;

use Illuminate\Auth\Events\Failed; // Événement pour les échecs
use App\Models\LoginLog;
use Illuminate\Http\Request;

#[\Illuminate\Events\Attributes\Listener]
class LogFailedLogin
{
    protected $request;
    public function __construct(Request $request) { $this->request = $request; }
    
    public function handle(Failed $event): void
    {
        // L'événement Failed n'a pas toujours un objet 'user', mais a les 'credentials'
        if (!empty($event->credentials['email'])) {
            LoginLog::create([
                'user_id' => $event->user->id ?? null, // L'utilisateur peut être null
                'email' => $event->credentials['email'],
                'ip_address' => $this->request->ip(),
                'user_agent' => $this->request->userAgent(),
                'successful' => false,
                'login_at' => now(),
            ]);
        }
    }
}