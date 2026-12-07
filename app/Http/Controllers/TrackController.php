<?php

namespace App\Http\Controllers;

use App\Models\ClickEvent;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class TrackController extends Controller
{
    /**
     * Enregistre un contact direct (clic WhatsApp / téléphone / e-mail, ouverture du chat).
     * Appelé en arrière-plan par public/assets/js/tracking.js (navigator.sendBeacon).
     */
    public function click(Request $request)
    {
        $data = $request->validate([
            'type' => ['required', 'in:' . implode(',', array_keys(ClickEvent::TYPES))],
            'page' => ['nullable', 'string', 'max:250'],
        ]);

        // Pas de comptage pour l'équipe connectée ni pour les robots.
        if ($request->user() || preg_match('/bot|crawl|spider|headless|lighthouse/i', (string) $request->userAgent())) {
            return response()->noContent();
        }

        $visitorId = $request->cookie('eraba_vid');

        ClickEvent::create([
            'type' => $data['type'],
            'page' => isset($data['page']) ? '/' . ltrim(parse_url($data['page'], PHP_URL_PATH) ?: '', '/') : null,
            'visitor_id' => is_string($visitorId) && Str::isUuid($visitorId) ? $visitorId : null,
            'session_id' => $request->session()->getId(),
        ]);

        return response()->noContent();
    }
}
