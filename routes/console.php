<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

// Tâches quotidiennes (cahier §8.2). Nécessite le planificateur sur l'hébergement (Q-02) :
// php artisan schedule:run toutes les minutes.
Schedule::command('kds:marquer-a-relancer')->dailyAt('00:20');
Schedule::command('kds:cloturer-commandes')->dailyAt('00:25');
Schedule::command('kds:anonymiser-commandes')->dailyAt('00:30');
Schedule::command('kds:purger-fichiers')->dailyAt('00:35');
Schedule::command('kds:sauvegarder')->dailyAt('01:00');
