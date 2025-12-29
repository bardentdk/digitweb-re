<?php

namespace App\Notifications;

use App\Models\Quote;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class QuoteReadyNotification extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct(
        public Quote $quote,
        public string $pdfUrl
    ) {}

    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject('Votre devis Digitweb #' . $this->quote->reference_number)
            ->greeting('Bonjour ' . $this->quote->configuration_data['contact']['name'] . ',')
            ->line('Merci pour votre intérêt pour Digitweb.')
            ->line('Nous avons bien reçu votre configuration de projet.')
            ->line('Vous trouverez ci-joint votre estimation détaillée générée automatiquement.')
            ->action('Télécharger mon Devis (PDF)', $this->pdfUrl)
            ->line('Cette offre est valable jusqu\'au ' . $this->quote->valid_until->format('d/m/Y') . '.')
            ->line('Pour valider ce projet, répondez simplement à cet email ou connectez-vous à votre espace client.');
    }
}