<?php

namespace App\Jobs;

use App\Models\Quote;
use App\Services\AbbyService;
use App\Mail\AdminNewQuoteNotification; // Import
use App\Mail\ClientQuoteProposal;       // Import
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Mail; // Import
use Illuminate\Support\Facades\Log;

class ProcessAbbyQuote implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public function __construct(public Quote $quote) {}

    public function handle(AbbyService $abbyService): void
    {
        Log::info("Traitement du devis {$this->quote->reference_number}...");

        try {
            // 1. Génération PDF & Sync Abby (Ton code actuel)
            $abbyData = $abbyService->createQuoteProcess($this->quote);

            $this->quote->update([
                'abby_quote_id' => $abbyData['external_id'],
                'status' => 'sent',
            ]);

            // 2. ENVOI DES NOTIFICATIONS (Nouveau)
            
            // A. Au client
            Mail::to($this->quote->configuration_data['contact']['email'])
                ->send(new ClientQuoteProposal($this->quote));

            // B. À l'admin
            Mail::to(config('mail.admin_address', 'ton@email.com')) // Fallback si .env vide
                ->send(new AdminNewQuoteNotification($this->quote));

            Log::info("Devis {$this->quote->reference_number} traité et envoyé par mail.");

        } catch (\Exception $e) {
            Log::error("Erreur Job Devis : " . $e->getMessage());
            $this->fail($e);
        }
    }
}