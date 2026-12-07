<?php

namespace App\Http\Controllers;

use App\Models\Initiation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class InitiationController extends Controller
{
    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'first_name' => 'required|string|max:255',
            'last_name' => 'nullable|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'required|string|max:20',
            'quest' => 'required|string',
            'message' => 'nullable|string',
        ]);

        try {
            $initiation = Initiation::create($validatedData);
            \App\Support\LeadNotifier::slack("Nouvelle demande d'initiation de {$initiation->first_name} {$initiation->last_name} ({$initiation->email})", route('admin.initiations.show', $initiation->id));

            // -- NOUVELLE LOGIQUE D'ENVOI AVEC PHPMailer --
            $emailBody = view('emails.initiation-request', ['initiation' => $initiation])->render();
            $emailSent = \App\Helpers\sendEmail(
                \App\Support\LeadNotifier::recipient(),
                'Nouvelle demande pour devenir Initié',
                $emailBody
            );

            if (!$emailSent) {
                Log::warning("Demande d'initiation #{$initiation->id} a été enregistrée, mais l'e-mail de notification a échoué.");
            }

        } catch (\Exception $e) {
            Log::error('Initiation form error: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Une erreur est survenue. Veuillez réessayer.')->withInput();
        }

        return redirect()->back()->with('success', 'Votre demande a été envoyée avec succès ! Un guide vous contactera bientôt.');
    }
}