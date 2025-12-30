<?php

namespace App\Http\Controllers;

use App\Models\Quote;
use Inertia\Inertia;
use Illuminate\Support\Facades\Storage;

class AdminController extends Controller
{
    public function index()
    {
        // Récupère les devis du plus récent au plus ancien
        $quotes = Quote::latest()->get()->map(function ($quote) {
            return [
                'id' => $quote->id,
                'reference_number' => $quote->reference_number,
                'client_name' => $quote->configuration_data['contact']['name'] ?? 'Inconnu',
                'client_email' => $quote->configuration_data['contact']['email'] ?? '-',
                'total_amount' => number_format($quote->total_amount, 2, ',', ' ') . ' €',
                'status' => $quote->status, // 'draft', 'sent', 'accepted'
                'created_at' => $quote->created_at->format('d/m/Y'),
                'signed_at' => $quote->signed_at ? $quote->signed_at->format('d/m/Y H:i') : null,
                // Lien vers le PDF (Signé ou Original)
                'pdf_url' => Storage::url('devis/' . $quote->reference_number . ($quote->signed_at ? '_SIGNE.pdf' : '.pdf')),
            ];
        });

        return Inertia::render('Admin/Dashboard', [
            'quotes' => $quotes
        ]);
    }
}