<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreQuoteRequest; // À générer
use App\Models\Quote;
use App\Jobs\ProcessAbbyQuote;
use Illuminate\Support\Str;
use Inertia\Inertia;
use Illuminate\Http\Request;

class SimulatorController extends Controller
{
    public function show()
    {
        return Inertia::render('Simulator/Index');
    }

    public function store(Request $request)
    {
        // 1. Validation stricte
        $validated = $request->validate([
            'project_type' => 'required|string',
            'design_level' => 'required|string',
            'features' => 'array',
            'contact.name' => 'required|string|min:2',
            'contact.email' => 'required|email',
            'contact.company' => 'nullable|string',
            'contact.message' => 'nullable|string',
            'estimated_total' => 'required|numeric'
        ]);

        // 2. Génération référence unique (Ex: DEVIS-2025-ABCD)
        $reference = 'D-' . date('Y') . '-' . strtoupper(Str::random(5));

        // 3. Création du devis en base (Statut: Draft)
        $quote = Quote::create([
            'user_id' => auth()->id(), // Null si visiteur
            'guest_email' => $validated['contact']['email'],
            'reference_number' => $reference,
            'total_amount' => $validated['estimated_total'],
            'status' => 'draft',
            'configuration_data' => [
                'project_type' => $validated['project_type'],
                'design_level' => $validated['design_level'],
                'features' => $validated['features'],
                'contact' => $validated['contact']
            ],
            'valid_until' => now()->addDays(30),
        ]);

        // 4. Dispatch du Job asynchrone (Queue)
        ProcessAbbyQuote::dispatch($quote);

        // 5. Redirection avec message de succès
        return to_route('simulator.success')->with('success', [
            'title' => 'Devis en cours de génération !',
            'message' => "Merci {$validated['contact']['name']}, votre estimation a été enregistrée. Vous recevrez votre devis officiel PDF par email d'ici quelques minutes.",
            'reference' => $reference
        ]);
    }
}