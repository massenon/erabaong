<?php

namespace App\Http\Controllers;

use App\Models\NewsletterSubscriber;
use App\Support\LeadNotifier;
use Illuminate\Http\Request;

class NewsletterController extends Controller
{
    public function subscribe(Request $request)
    {
        $data = $request->validate([
            'newsletter_email' => ['required', 'email:rfc', 'max:255'],
        ], [
            'newsletter_email.required' => 'Veuillez saisir votre adresse e-mail.',
            'newsletter_email.email' => 'Cette adresse e-mail n\'est pas valide.',
        ]);

        $email = mb_strtolower(trim($data['newsletter_email']));
        $subscriber = NewsletterSubscriber::firstOrNew(['email' => $email]);
        $isNew = ! $subscriber->exists;

        if ($isNew || ! $subscriber->isActive()) {
            $subscriber->unsubscribed_at = null;
            $subscriber->subscribed_at = now();
            $subscriber->source_url = str(url()->previous())->after(url('/'))->limit(250, '')->value() ?: '/';
            $subscriber->save();

            LeadNotifier::slack("Nouvelle inscription à la newsletter : {$email}");
        }

        // Même réponse dans tous les cas : on ne révèle pas si l'adresse était déjà inscrite.
        return redirect()->back()->with('newsletter_success', 'Merci ! Votre inscription à la newsletter est enregistrée.');
    }

    public function unsubscribe(string $token)
    {
        $subscriber = NewsletterSubscriber::where('token', $token)->firstOrFail();

        if ($subscriber->isActive()) {
            $subscriber->update(['unsubscribed_at' => now()]);
        }

        return view('pages.newsletter-unsubscribe');
    }
}
