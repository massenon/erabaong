<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

// Sauvegardes automatiques (nécessite la tâche cron : * * * * * php artisan schedule:run)
Schedule::command('backup:clean')->dailyAt('01:00');
Schedule::command('backup:run')->dailyAt('01:30');

// Battement de cœur : permet à l'écran Système de vérifier que la tâche cron tourne
Schedule::call(fn () => \Illuminate\Support\Facades\Cache::put('scheduler.heartbeat', now(), 600))->everyMinute();

// Purge du journal d'activité (durée de conservation : config/activitylog.php)
Schedule::command('activitylog:clean')->dailyAt('02:00');

// Envoi des campagnes de newsletter par lots (voir config/newsletter.php)
Schedule::command('newsletter:send-pending')->everyMinute()->withoutOverlapping();
