<?php

namespace App\Support;

use App\Models\Setting;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

/**
 * Notifications envoyées à l'équipe quand un formulaire public est rempli.
 * Destinataire e-mail et webhook Slack se règlent dans Admin > Réglages.
 */
class LeadNotifier
{
    public const DEFAULT_RECIPIENT = 'contact@erabaong.com';

    public static function recipient(): string
    {
        return Setting::get('notification_email', self::DEFAULT_RECIPIENT);
    }

    /**
     * Message Slack (webhook entrant). Sans webhook configuré, ne fait rien. N'échoue jamais.
     */
    public static function slack(string $text, ?string $adminUrl = null): void
    {
        $webhook = Setting::get('slack_webhook_url');

        if (! $webhook || ! str_starts_with($webhook, 'https://hooks.slack.com/')) {
            return;
        }

        try {
            Http::timeout(5)->post($webhook, [
                'text' => $adminUrl ? "{$text}\n<{$adminUrl}|Ouvrir dans l'administration>" : $text,
            ]);
        } catch (\Throwable $e) {
            Log::warning('Notification Slack échouée : ' . $e->getMessage());
        }
    }
}
