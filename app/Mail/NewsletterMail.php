<?php

namespace App\Mail;

use App\Models\NewsletterCampaign;
use App\Support\RichText;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Mail\Mailables\Headers;

class NewsletterMail extends Mailable
{
    public function __construct(
        public NewsletterCampaign $campaign,
        public string $unsubscribeUrl,
        public bool $isTest = false,
    ) {}

    public function envelope(): Envelope
    {
        return new Envelope(subject: ($this->isTest ? '[TEST] ' : '') . $this->campaign->subject);
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.newsletter',
            with: ['body' => RichText::sanitize($this->campaign->content)],
        );
    }

    /**
     * En-tête List-Unsubscribe : les messageries affichent un bouton « Se désabonner » (meilleure délivrabilité).
     */
    public function headers(): Headers
    {
        return new Headers(text: [
            'List-Unsubscribe' => '<' . $this->unsubscribeUrl . '>',
        ]);
    }
}
