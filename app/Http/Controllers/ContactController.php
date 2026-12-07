<?php

namespace App\Http\Controllers;

use App\Models\ContactMessage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class ContactController extends Controller
{
    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'nullable|string|max:30',
            'subject' => 'required|string|max:255',
            'message' => 'required|string|max:5000',
        ]);

        try {
            $contactMessage = ContactMessage::create($validatedData + ['source_url' => str(url()->previous())->after(url('/'))->limit(250, '')->value() ?: '/']);
            \App\Support\LeadNotifier::slack("Nouveau message de contact de {$contactMessage->name} ({$contactMessage->email}) : {$contactMessage->subject}", route('admin.contacts.show', $contactMessage->id));

            // -- NOUVELLE LOGIQUE D'ENVOI AVEC PHPMailer --

            // 1. On prépare le contenu de l'email en utilisant la vue Blade
            $emailBody = view('emails.contact-form', ['contactMessage' => $contactMessage])->render();

            // 2. On appelle notre nouvelle fonction helper
            $success = \App\Helpers\sendEmail(
                \App\Support\LeadNotifier::recipient(), // Destinataire
                'Nouveau Message depuis le formulaire de contact ERABA', // Sujet
                $emailBody // Contenu
            );

            // 3. On vérifie si l'envoi a échoué
            if (!$success) {
                 // L'erreur est déjà loggée par le helper, on affiche juste un message générique
                return redirect()->back()->with('error', 'Une erreur est survenue lors de l\'envoi de l\'e-mail. Veuillez réessayer.')->withInput();
            }

        } catch (\Exception $e) {
            Log::error('Contact form error: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Une erreur est survenue lors de l\'enregistrement de votre message. Veuillez réessayer.')->withInput();
        }

        return redirect()->route('contact')->with('success', 'Votre message a bien été envoyé. Nous vous répondrons dans les plus brefs délais.');
    }
}