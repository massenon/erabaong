<?php

namespace App\Http\Controllers;

use App\Models\Donation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class DonationController extends Controller
{
    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'amount' => 'required|numeric|min:1',
            'payment_method' => 'required|string',
        ]);

        try {
            $donation = Donation::create($validatedData);

            // -- NOUVELLE LOGIQUE D'ENVOI AVEC PHPMailer --
            $emailBody = view('emails.donation-received', ['donation' => $donation])->render();
            $emailSent = \App\Helpers\sendEmail(
                'contact@erabaong.com',
                'Nouveau Don Reçu sur ERABA',
                $emailBody
            );

            if (!$emailSent) {
                // Si l'envoi échoue, on peut choisir d'afficher un message plus spécifique
                // ou de simplement logguer l'erreur sans alerter l'utilisateur si le don est déjà enregistré.
                // Pour la simplicité, nous ne retournons pas d'erreur ici si le don est bien en DB.
                Log::warning("Donation #{$donation->id} a été enregistrée, mais l'e-mail de notification a échoué.");
            }

        } catch (\Exception $e) {
            Log::error('Donation form error: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Une erreur est survenue lors de l\'enregistrement de votre don. Veuillez réessayer.')->withInput();
        }
        
        return redirect()->back()->with('success', 'Merci pour votre générosité ! Votre don a été enregistré. Vous allez être redirigé vers la plateforme de paiement.');
    }
}