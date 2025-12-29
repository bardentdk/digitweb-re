<?php

namespace App\Mail;

use App\Models\Quote;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Attachment;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class ClientQuoteSignedConfirmation extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(public Quote $quote) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Votre devis signé Digitweb (Réf: ' . $this->quote->reference_number . ')',
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.client_signed',
        );
    }

    public function attachments(): array
    {
        return [
            Attachment::fromStorageDisk('public', 'devis/' . $this->quote->reference_number . '_SIGNE.pdf')
                ->as('Devis-Signe-' . $this->quote->reference_number . '.pdf')
                ->withMime('application/pdf'),
        ];
    }
}