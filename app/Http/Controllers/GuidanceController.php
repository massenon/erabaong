<?php

namespace App\Http\Controllers;

use App\Models\GuidanceRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class GuidanceController extends Controller
{
    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'nullable|string|max:20',
            'service_type' => 'required|string',
            'message' => 'required|string',
        ]);

        try {
            $guidanceRequest = GuidanceRequest::create($validatedData);
            \App\Support\LeadNotifier::slack("Nouvelle demande de guidance de {$guidanceRequest->name} ({$guidanceRequest->service_type})", route('admin.guidance.show', $guidanceRequest->id));

            // -- NOUVELLE LOGIQUE D'ENVOI AVEC PHPMailer --
            $emailBody = view('emails.guidance-request', ['guidanceRequest' => $guidanceRequest])->render();
            $emailSent = \App\Helpers\sendEmail(
                \App\Support\LeadNotifier::recipient(),
                'Nouvelle Demande de Guidance Spirituelle',
                $emailBody
            );

            if (!$emailSent) {
                Log::warning("Demande de guidance #{$guidanceRequest->id} a été enregistrée, mais l'e-mail de notification a échoué.");
            }

        } catch (\Exception $e) {
            Log::error('Guidance form error: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Une erreur est survenue. Veuillez réessayer.')->withInput();
        }

        return redirect()->back()->with('success', 'Votre demande a été envoyée avec succès ! Nous vous contacterons bientôt.');
    }
}