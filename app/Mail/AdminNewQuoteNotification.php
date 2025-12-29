<?php

namespace App\Mail;

use App\Models\Quote;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Attachment;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class AdminNewQuoteNotification extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(public Quote $quote) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: '🔔 Nouveau Lead : Devis #' . $this->quote->reference_number,
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.admin_new_quote', // On créera la vue après
        );
    }

    public function attachments(): array
    {
        // On attache le PDF généré
        return [
            Attachment::fromStorageDisk('public', 'devis/' . $this->quote->reference_number . '.pdf')
                ->as('Devis-' . $this->quote->reference_number . '.pdf')
                ->withMime('application/pdf'),
        ];
    }
}