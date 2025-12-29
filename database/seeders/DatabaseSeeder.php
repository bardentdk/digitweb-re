<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Project;
use App\Models\Ticket;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Création de l'Administrateur (TOI)
        User::factory()->create([
            'name' => 'Digitweb Admin',
            'email' => 'admin@digitweb.re',
            'password' => Hash::make('password'), // Mot de passe par défaut
            'is_admin' => true,
        ]);

        // 2. Création d'un Client de Test
        $client = User::factory()->create([
            'name' => 'Jean Dupont',
            'email' => 'client@test.com',
            'password' => Hash::make('password'),
            'is_admin' => false,
        ]);

        // 3. Ajout d'un projet factice pour ce client (pour voir le Dashboard rempli)
        $project = Project::create([
            'user_id' => $client->id,
            'name' => 'Dupont Logistics',
            'domain_url' => 'https://dupont-logistics.re',
            'status' => 'in_progress',
            'description' => 'Plateforme de suivi de colis.',
            'tech_stack' => ['Laravel', 'Vue', 'Google Maps API'],
            'start_date' => now()->subDays(10),
        ]);

        // 4. Ajout d'un ticket factice
        Ticket::create([
            'user_id' => $client->id,
            'project_id' => $project->id,
            'subject' => 'Problème affichage mobile',
            'content' => 'Le menu burger ne s\'ouvre pas sur iPhone 14.',
            'status' => 'open',
            'priority' => 'high'
        ]);
    }
}