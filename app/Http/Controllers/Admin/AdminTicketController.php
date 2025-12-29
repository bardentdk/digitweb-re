<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Ticket;
use Illuminate\Http\Request;
use Inertia\Inertia;

class AdminTicketController extends Controller
{
    public function index()
    {
        // Liste des tickets avec infos vitales
        $tickets = Ticket::with(['user:id,name,email', 'project:id,name'])
            ->latest() // Les plus récents d'abord
            ->paginate(20);

        return Inertia::render('Admin/Tickets/Index', [
            'tickets' => $tickets
        ]);
    }

    public function show(Ticket $ticket)
    {
        // Chargement du ticket pour la réponse (Feature à venir: TicketMessages)
        return Inertia::render('Admin/Tickets/Show', [
            'ticket' => $ticket->load(['user', 'project']),
        ]);
    }
    
    // Action pour fermer/changer statut
    public function update(Request $request, Ticket $ticket)
    {
        $ticket->update($request->validate([
            'status' => 'required|in:open,pending,resolved,closed'
        ]));
        
        return back();
    }
}