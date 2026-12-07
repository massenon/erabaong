<?php

namespace App\Console\Commands;

use App\Models\NewsletterCampaign;
use App\Support\NewsletterSender;
use Illuminate\Console\Command;

class SendNewsletterBatches extends Command
{
    protected $signature = 'newsletter:send-pending';

    protected $description = 'Envoie le prochain lot de chaque campagne de newsletter en cours';

    public function handle(NewsletterSender $sender): int
    {
        $total = 0;

        NewsletterCampaign::where('status', 'sending')->each(function (NewsletterCampaign $campaign) use ($sender, &$total) {
            $total += $sender->sendBatch($campaign);
        });

        $this->info("{$total} e-mail(s) traité(s).");

        return self::SUCCESS;
    }
}
