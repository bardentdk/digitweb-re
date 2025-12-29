<?php

namespace App\Jobs;

use App\Models\Quote;
use App\Services\AbbyService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;

class SyncAbbyQuotes implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public function handle(AbbyService $abbyService): void
    {
        // 1. On cherche les devis en attente qui ont un ID externe
        $quotes = Quote::where('status', 'sent')
            ->whereNotNull('abby_quote_id')
            ->get();

        Log::info("SyncAbbyQuotes : Vérification de {$quotes->count()} devis...");

        foreach ($quotes as $quote) {
            // 2. Appel API
            $remoteStatus = $abbyService->getQuoteStatus($quote->abby_quote_id);

            // 3. Mapping des statuts (Standardisation)
            // Adapte les clés de gauche selon ce que renvoie vraiment Abby
            $newStatus = match (strtolower($remoteStatus ?? '')) {
                'accepted', 'signed', 'paid', 'invoice' => 'accepted',
                'rejected', 'refused', 'canceled' => 'rejected',
                'expired' => 'expired',
                default => null // Pas de changement
            };

            // 4. Mise à jour si nécessaire
            if ($newStatus && $newStatus !== $quote->status->value) {
                $quote->update(['status' => $newStatus]);
                Log::info("Devis {$quote->reference_number} passé à : {$newStatus}");
            }
        }
    }
}