<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Inertia\Inertia;

class ClientAreaController extends Controller
{
    public function index()
    {
        /** @var \App\Models\User $user */
        $user = auth()->user();
        
        // 1. Charger les projets avec tickets récents
        $projects = $user->projects()
            ->with(['tickets' => fn($q) => $q->latest()->limit(3)])
            ->latest()
            ->get();

        // 2. Charger les VRAIS devis depuis la BDD
        $quotes = $user->quotes()
            ->latest()
            ->get()
            ->map(function ($quote) {
                return [
                    'id' => $quote->id,
                    'reference' => $quote->reference_number,
                    'date' => $quote->created_at->format('d/m/Y'),
                    'amount' => number_format($quote->total_amount, 2, ',', ' ') . ' €',
                    'status' => $quote->status->value, // On récupère la string de l'Enum
                    // Lien factice vers PDF Abby (à adapter si l'API te donne l'URL réelle)
                    'download_url' => $quote->abby_quote_id ? "#pdf-{$quote->abby_quote_id}" : null,
                ];
            });

        return Inertia::render('Dashboard/Index', [
            'projects' => $projects,
            'quotes' => $quotes, // <--- On envoie les devis ici
            'stats' => [
                'active_projects' => $projects->whereIn('status', ['in_progress', 'review'])->count(),
                'open_tickets' => $user->tickets()->where('status', 'open')->count(),
                // Prochaine échéance basée sur le dernier devis non payé (exemple simple)
                'next_invoice' => $quotes->where('status', 'sent')->first()['date'] ?? '--'
            ]
        ]);
    }
}