<?php

namespace App\Jobs;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Cache;

/**
 * Lance une sauvegarde (base de données + fichiers téléversés) à la demande depuis l'administration.
 * Exécutée après l'envoi de la réponse HTTP : aucun worker de file n'est nécessaire.
 */
class RunBackup implements ShouldQueue
{
    use Dispatchable, Queueable;

    public int $timeout = 900;

    public function __construct(public bool $onlyDatabase = false, public ?string $requestedBy = null) {}

    public function handle(): void
    {
        @set_time_limit(0);

        Cache::put('backup.last_run', ['status' => 'running', 'at' => now()->toIso8601String(), 'by' => $this->requestedBy], 86400);

        try {
            $exitCode = Artisan::call('backup:run', array_filter(['--only-db' => $this->onlyDatabase]));
            $output = trim(Artisan::output());

            Cache::put('backup.last_run', [
                'status' => $exitCode === 0 ? 'success' : 'failed',
                'at' => now()->toIso8601String(),
                'by' => $this->requestedBy,
                'message' => $exitCode === 0 ? null : \Illuminate\Support\Str::limit($output, 500),
            ], 86400 * 30);
        } catch (\Throwable $e) {
            Cache::put('backup.last_run', [
                'status' => 'failed',
                'at' => now()->toIso8601String(),
                'by' => $this->requestedBy,
                'message' => \Illuminate\Support\Str::limit($e->getMessage(), 500),
            ], 86400 * 30);
        }
    }
}
