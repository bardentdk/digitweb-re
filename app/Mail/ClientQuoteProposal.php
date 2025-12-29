<?php

namespace App\Mail;

use App\Models\Quote;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Attachment;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class ClientQuoteProposal extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(public Quote $quote) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Votre estimation de projet Web (Réf: ' . $this->quote->reference_number . ')',
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.client_proposal',
        );
    }

    public function attachments(): array
    {
        return [
            Attachment::fromStorageDisk('public', 'devis/' . $this->quote->reference_number . '.pdf')
                ->as('Proposition-Digitweb.pdf')
                ->withMime('application/pdf'),
        ];
    }
}