<?php

namespace App\Support;

use App\Mail\NewsletterMail;
use App\Models\NewsletterCampaign;
use App\Models\NewsletterSubscriber;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

/**
 * Envoi des campagnes par lots : chaque passage du planificateur traite au plus `batch_size` abonnés,
 * en reprenant après le dernier abonné traité (curseur `last_subscriber_id`).
 */
class NewsletterSender
{
    public function unsubscribeUrl(NewsletterSubscriber $subscriber): string
    {
        return route('newsletter.unsubscribe', $subscriber->token);
    }

    public function start(NewsletterCampaign $campaign): void
    {
        $campaign->update([
            'status' => 'sending',
            'last_subscriber_id' => 0,
            'recipients_total' => NewsletterSubscriber::active()->count(),
            'sent_count' => 0,
            'failed_count' => 0,
            'started_at' => now(),
            'finished_at' => null,
        ]);
    }

    /**
     * Envoie le lot suivant. Retourne le nombre d'e-mails traités.
     */
    public function sendBatch(NewsletterCampaign $campaign, ?int $size = null): int
    {
        if (! $campaign->isSending()) {
            return 0;
        }

        $size ??= config('newsletter.batch_size');

        $subscribers = NewsletterSubscriber::active()
            ->where('id', '>', (int) $campaign->last_subscriber_id)
            ->orderBy('id')
            ->limit($size)
            ->get();

        $sent = $failed = 0;

        foreach ($subscribers as $subscriber) {
            try {
                Mail::to($subscriber->email)->send(new NewsletterMail($campaign, $this->unsubscribeUrl($subscriber)));
                $sent++;
            } catch (\Throwable $e) {
                $failed++;
                Log::warning("Newsletter #{$campaign->id} : échec pour {$subscriber->email} : " . $e->getMessage());
            }
        }

        $campaign->forceFill([
            'last_subscriber_id' => $subscribers->max('id') ?? (int) $campaign->last_subscriber_id,
            'sent_count' => (int) $campaign->sent_count + $sent,
            'failed_count' => (int) $campaign->failed_count + $failed,
        ]);

        // Dernier lot : il n'y a plus d'abonné à servir.
        if ($subscribers->count() < $size) {
            $campaign->status = 'sent';
            $campaign->finished_at = now();
        }

        $campaign->save();

        return $subscribers->count();
    }

    public function sendTest(NewsletterCampaign $campaign, string $email): void
    {
        $subscriber = NewsletterSubscriber::where('email', $email)->first();
        $url = $subscriber ? $this->unsubscribeUrl($subscriber) : url('/');

        Mail::to($email)->send(new NewsletterMail($campaign, $url, isTest: true));
    }
}
