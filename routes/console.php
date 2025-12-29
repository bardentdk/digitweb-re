<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;
use App\Jobs\SyncAbbyQuotes;

// Exemple de commande simple
// Artisan::command('inspire', function () { ... });

// Planification du Job Abby
// ->hourly() = Toutes les heures
// ->everyFifteenMinutes() = Plus réactif
Schedule::job(new SyncAbbyQuotes)->hourly();

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');
