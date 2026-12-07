<?php

namespace App\Http\Controllers;

use App\Models\VisitRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class VisitController extends Controller
{
    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'nullable|string|max:20',
            'person_count' => 'required|integer|min:1',
            'visit_type' => 'required|string',
            'visit_date' => 'required|string',
            'message' => 'nullable|string',
        ]);

        try {
            $visitRequest = VisitRequest::create($validatedData);
            \App\Support\LeadNotifier::slack("Nouvelle demande de visite de {$visitRequest->name} ({$visitRequest->person_count} pers.)", route('admin.visits.show', $visitRequest->id));

            // -- NOUVELLE LOGIQUE D'ENVOI AVEC PHPMailer --
            $emailBody = view('emails.visit-request', ['visitRequest' => $visitRequest])->render();
            $emailSent = \App\Helpers\sendEmail(
                \App\Support\LeadNotifier::recipient(),
                'Nouvelle Demande de Visite du Sanctuaire',
                $emailBody
            );

            if (!$emailSent) {
                Log::warning("Demande de visite #{$visitRequest->id} a été enregistrée, mais l'e-mail de notification a échoué.");
            }

        } catch (\Exception $e) {
            Log::error('Visit form error: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Une erreur est survenue. Veuillez réessayer.')->withInput();
        }

        return redirect()->back()->with('success', 'Votre demande de visite a bien été envoyée. Nous vous recontacterons bientôt pour confirmer les détails.');
    }
}