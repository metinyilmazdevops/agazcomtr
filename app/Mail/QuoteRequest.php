<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Address;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class QuoteRequest extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(public array $data) {}

    public function envelope(): Envelope
    {
        $reply = $this->data['email'] ? [new Address($this->data['email'], $this->data['name'])] : [];

        return new Envelope(
            subject: 'Web sitesinden teklif talebi: '.$this->data['name'],
            replyTo: $reply,
        );
    }

    public function content(): Content
    {
        return new Content(view: 'mail.quote', text: 'mail.quote_text');
    }
}
