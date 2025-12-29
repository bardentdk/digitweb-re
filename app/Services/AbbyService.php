<?php

namespace App\Services;

use App\Models\Quote;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Barryvdh\DomPDF\Facade\Pdf; // Import du PDF
use Illuminate\Support\Facades\Storage;

class AbbyService
{
    private string $baseUrl = 'https://api.app-abby.com';
    private string|null $apiKey;

    public function __construct()
    {
        $this->apiKey = config('services.abby.key');
    }

    public function createQuoteProcess(Quote $quote): array
    {
        // 1. On essaie d'envoyer le contact à Abby (CRM)
        // On met ça dans un try/catch silencieux pour ne pas bloquer le devis si Abby plante
        $abbyContactId = null;
        try {
            if (!app()->environment('local')) {
                $abbyContactId = $this->createContact($quote);
            }
        } catch (\Exception $e) {
            Log::warning("Abby CRM Sync échoué: " . $e->getMessage());
        }

        // 2. On génère le PDF NOUS-MÊMES (Fiable à 100%)
        $pdfUrl = $this->generateLocalPdf($quote);

        return [
            'external_id' => $abbyContactId, // On stocke l'ID client Abby si on l'a
            'pdf_url' => $pdfUrl
        ];
    }

    private function createContact(Quote $quote): ?string
    {
        // (Garde ton code createContact qui fonctionnait ici)
        // ... C'est le même que celui de ta dernière réussite ...
        $contact = $quote->configuration_data['contact'];
        $parts = explode(' ', $contact['name'], 2);
        
        $response = Http::withToken($this->apiKey)->asJson()->post($this->baseUrl . '/contact', [
            'firstname' => $parts[0],
            'lastname'  => $parts[1] ?? '-',
            'emails'    => [$contact['email']],
            'billingAddress' => [
                'address' => '14 Rue de la Technopole',
                'city'    => 'Saint-Denis',
                'zipCode' => '97490',
                'country' => 'RE'
            ]
        ]);

        return $response->successful() ? $response->json()['id'] : null;
    }

    private function generateLocalPdf(Quote $quote): string
    {
        Log::info("Génération PDF local pour le devis " . $quote->reference_number);

        // Génération via DomPDF
        $pdf = Pdf::loadView('pdf.quote', ['quote' => $quote]);
        
        // Nom du fichier
        $filename = 'devis/' . $quote->reference_number . '.pdf';
        
        // Sauvegarde sur le disque 'public' (storage/app/public/devis/...)
        Storage::disk('public')->put($filename, $pdf->output());

        // Retourne l'URL publique (ex: http://digitweb.test/storage/devis/D-2025-XXXX.pdf)
        return Storage::url($filename);
    }
}