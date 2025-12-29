<?php

namespace App\Http\Controllers;

use App\Models\Quote;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Illuminate\Support\Facades\Storage;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Str;
use App\Mail\AdminQuoteSignedNotification;
use App\Mail\ClientQuoteSignedConfirmation;

class QuoteSignatureController extends Controller
{
    // Affiche la page de signature (Accessible via lien public sécurisé si besoin, ici simple ID)
    public function show(Quote $quote)
    {
        // Sécurité : Si déjà signé, on bloque ou on redirige
        if ($quote->signed_at) {
            return redirect('/')->with('success', 'Ce devis est déjà signé.');
        }

        return Inertia::render('Quote/Sign', [
            'quote' => $quote
        ]);
    }

    // Traite la signature
    public function store(Request $request, Quote $quote)
    {
        $request->validate(['signature' => 'required']);

        // 1. Sauvegarder l'image de la signature
        $image = $request->input('signature'); // Base64
        $image = str_replace('data:image/png;base64,', '', $image);
        $image = str_replace(' ', '+', $image);
        $imageName = 'signatures/sig_' . $quote->reference_number . '.png';
        
        Storage::disk('public')->put($imageName, base64_decode($image));

        // 2. Mettre à jour le devis
        $quote->update([
            'signature_path' => $imageName,
            'signed_at' => now(),
            'status' => 'accepted' // On passe en statut Accepté/Signé
        ]);

        // 3. RE-GÉNÉRER le PDF (Cette fois il aura la signature grâce au Blade conditionnel)
        $pdf = Pdf::loadView('pdf.quote', ['quote' => $quote]);
        $pdfPath = 'devis/' . $quote->reference_number . '_SIGNE.pdf';
        Storage::disk('public')->put($pdfPath, $pdf->output());

        // 1. Notif Client
        Mail::to($quote->configuration_data['contact']['email'])
            ->send(new ClientQuoteSignedConfirmation($quote));

        // 2. Notif Admin
        Mail::to(config('mail.admin_address'))
            ->send(new AdminQuoteSignedNotification($quote));

        // 3. REDIRECTION VERS SUCCÈS
        return redirect()->route('quote.success');

        return redirect('/')->with('success', 'Devis signé avec succès ! Vous allez recevoir le PDF par email.');
    }
}