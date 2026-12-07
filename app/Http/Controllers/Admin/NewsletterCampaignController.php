<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\NewsletterCampaign;
use App\Models\NewsletterSubscriber;
use App\Support\NewsletterSender;
use App\Support\RichText;
use Illuminate\Http\Request;

class NewsletterCampaignController extends Controller
{
    public function index()
    {
        return view('admin.pages.newsletter.campaigns.index', [
            'campaigns' => NewsletterCampaign::latest()->paginate(15),
            'activeCount' => NewsletterSubscriber::active()->count(),
            'batchSize' => config('newsletter.batch_size'),
        ]);
    }

    public function create()
    {
        return view('admin.pages.newsletter.campaigns.form', ['campaign' => new NewsletterCampaign(), 'activeCount' => NewsletterSubscriber::active()->count()]);
    }

    public function store(Request $request)
    {
        $campaign = NewsletterCampaign::create($this->validated($request) + ['created_by' => $request->user()->id]);

        return redirect()->route('admin.campaigns.edit', $campaign)->with('success', 'Brouillon enregistré.');
    }

    public function edit(NewsletterCampaign $campaign)
    {
        return view('admin.pages.newsletter.campaigns.form', ['campaign' => $campaign, 'activeCount' => NewsletterSubscriber::active()->count()]);
    }

    public function update(Request $request, NewsletterCampaign $campaign)
    {
        abort_unless($campaign->isDraft(), 403, 'Seul un brouillon peut être modifié.');

        $campaign->update($this->validated($request));

        return redirect()->route('admin.campaigns.edit', $campaign)->with('success', 'Brouillon enregistré.');
    }

    public function test(Request $request, NewsletterCampaign $campaign, NewsletterSender $sender)
    {
        $data = $request->validate(['email' => ['required', 'email']]);

        try {
            $sender->sendTest($campaign, $data['email']);
        } catch (\Throwable $e) {
            return back()->with('error', 'Envoi du test impossible : ' . $e->getMessage());
        }

        return back()->with('success', "E-mail de test envoyé à {$data['email']}.");
    }

    public function send(NewsletterCampaign $campaign, NewsletterSender $sender)
    {
        abort_unless($campaign->isDraft(), 403, 'Cette campagne a déjà été lancée.');

        if (NewsletterSubscriber::active()->count() === 0) {
            return back()->with('error', 'Aucun abonné actif : rien à envoyer.');
        }

        $sender->start($campaign);

        return redirect()->route('admin.campaigns.index')
            ->with('success', "Envoi lancé : {$campaign->recipients_total} destinataire(s), par lots de " . config('newsletter.batch_size') . ' par minute.');
    }

    public function cancel(NewsletterCampaign $campaign)
    {
        abort_unless($campaign->isSending(), 403);

        $campaign->update(['status' => 'cancelled', 'finished_at' => now()]);

        return back()->with('success', 'Envoi interrompu.');
    }

    public function destroy(NewsletterCampaign $campaign)
    {
        abort_if($campaign->isSending(), 403, 'Interrompez d\'abord l\'envoi.');

        $campaign->delete();

        return redirect()->route('admin.campaigns.index')->with('success', 'Campagne supprimée.');
    }

    private function validated(Request $request): array
    {
        $data = $request->validate([
            'subject' => ['required', 'string', 'max:150'],
            'preheader' => ['nullable', 'string', 'max:200'],
            'content' => ['required', 'string'],
        ]);

        $data['content'] = RichText::sanitize($data['content']);

        return $data;
    }
}
