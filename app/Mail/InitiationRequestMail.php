<?php

namespace App\Mail;
use App\Models\Initiation;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class InitiationRequestMail extends Mailable
{
    use Queueable, SerializesModels;

    public $initiation;

    /**
     * Create a new message instance.
     *
     * @return void
     */

    public function __construct(Initiation $initiation)
    {
        $this->initiation = $initiation;
    }

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {
        return $this->subject('Nouvelle demande pour devenir Initié')
                    ->view('emails.initiation-request');
    }
}
