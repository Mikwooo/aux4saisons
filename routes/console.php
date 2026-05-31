<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

/*
|--------------------------------------------------------------------------
| Tâches planifiées (Scheduler)
|--------------------------------------------------------------------------
| Ces commandes sont exécutées automatiquement par Laravel quand on lance
| "php artisan schedule:work" en local, ou via une tâche cron en production.
*/

// Auto-annulation des réservations non confirmées (toutes les heures)
Schedule::command('reservations:auto-cancel')
    ->everyMinute()
    ->withoutOverlapping()  // évite que 2 instances tournent en même temps
    ->onSuccess(function () {
        \Log::info('Scheduler : annulation des réservations expirées exécutée.');
    });
