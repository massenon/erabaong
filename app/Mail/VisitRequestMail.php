<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;
use App\Models\VisitRequest;


class VisitRequestMail extends Mailable
{
    use Queueable, SerializesModels;

    public $visitRequest;

    public function __construct(VisitRequest $visitRequest)
    {
        $this->visitRequest = $visitRequest;
    }

    public function build()
    {
        return $this->subject('Nouvelle Demande de Visite du Sanctuaire')
                    ->view('emails.visit-request');
    }
}