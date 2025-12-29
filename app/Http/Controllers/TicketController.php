<?php

namespace App\Http\Controllers;

use App\Models\Project;
use App\Models\Ticket;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TicketController extends Controller
{
    public function store(Request $request)
    {
        $validated = $request->validate([
            'project_id' => 'required|exists:projects,id',
            'subject' => 'required|string|max:255',
            'content' => 'required|string',
            'priority' => 'required|in:low,medium,high,critical'
        ]);

        // Vérification que le projet appartient bien à l'user (Sécurité)
        $project = Project::where('id', $validated['project_id'])
            ->where('user_id', Auth::id())
            ->firstOrFail();

        Ticket::create([
            'user_id' => Auth::id(),
            'project_id' => $project->id,
            'subject' => $validated['subject'],
            'content' => $validated['content'],
            'priority' => $validated['priority'],
            'status' => 'open'
        ]);

        return back()->with('success', 'Ticket créé avec succès. Un expert va vous répondre.');
    }
}