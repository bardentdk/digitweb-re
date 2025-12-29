<?php

namespace App\Mail;

use App\Models\Quote;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Attachment;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class AdminQuoteSignedNotification extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(public Quote $quote) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: '✅ DEVIS SIGNÉ : #' . $this->quote->reference_number . ' - ' . $this->quote->configuration_data['contact']['name'],
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.admin_signed',
        );
    }

    public function attachments(): array
    {
        // On récupère le fichier _SIGNE.pdf généré par le contrôleur
        return [
            Attachment::fromStorageDisk('public', 'devis/' . $this->quote->reference_number . '_SIGNE.pdf')
                ->as('Devis-' . $this->quote->reference_number . '-SIGNE.pdf')
                ->withMime('application/pdf'),
        ];
    }
}