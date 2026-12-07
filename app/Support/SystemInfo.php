<?php

namespace App\Support;

use Illuminate\Foundation\Application;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Storage;

/**
 * Informations et contrôles de santé affichés dans Administration > Système.
 */
class SystemInfo
{
    /**
     * Paquets mis en avant dans l'écran des versions.
     */
    private const KEY_PACKAGES = [
        'laravel/framework' => 'Laravel',
        'spatie/laravel-backup' => 'Sauvegardes',
        'spatie/laravel-activitylog' => "Journal d'activité",
        'spatie/laravel-sitemap' => 'Sitemap',
        'intervention/image' => 'Traitement des images',
        'stevebauman/purify' => 'Nettoyage du HTML',
        'darryldecode/cart' => 'Panier',
        'fedapay/fedapay-php' => 'Paiement FedaPay',
        'kkiapay/kkiapay-php' => 'Paiement KkiaPay',
        'phpmailer/phpmailer' => 'E-mails (PHPMailer)',
    ];

    /**
     * @return array<int, array{name: string, label: string|null, version: string}>
     */
    public static function packages(): array
    {
        $file = base_path('vendor/composer/installed.json');

        if (! is_file($file)) {
            return [];
        }

        $installed = json_decode((string) file_get_contents($file), true);
        $packages = $installed['packages'] ?? $installed ?? [];

        return collect($packages)
            ->map(fn ($p) => [
                'name' => $p['name'],
                'label' => self::KEY_PACKAGES[$p['name']] ?? null,
                'version' => ltrim($p['version'] ?? '?', 'v'),
            ])
            ->sortBy([['label', 'desc'], ['name', 'asc']])
            ->values()
            ->all();
    }

    /**
     * @return array<string, string>
     */
    public static function environment(): array
    {
        $free = @disk_free_space(base_path());

        return [
            'Application' => config('app.name') . ' (' . config('app.env') . ')',
            'URL' => config('app.url'),
            'PHP' => PHP_VERSION,
            'Laravel' => Application::VERSION,
            'Base de données' => config('database.default'),
            'Cache / sessions / file' => config('cache.default') . ' / ' . config('session.driver') . ' / ' . config('queue.default'),
            'Fuseau horaire' => config('app.timezone'),
            'Espace disque libre' => $free === false ? 'inconnu' : number_format($free / 1073741824, 1, ',', ' ') . ' Go',
        ];
    }

    /**
     * Contrôles de santé : [niveau (ok|warning|danger), libellé, conseil].
     *
     * @return array<int, array{level: string, label: string, hint: string|null}>
     */
    public static function checks(): array
    {
        $checks = [];
        $production = config('app.env') === 'production';

        $checks[] = config('app.debug')
            ? ['level' => $production ? 'danger' : 'warning', 'label' => 'Mode debug activé', 'hint' => 'Mettez APP_DEBUG=false dans .env : le mode debug affiche des informations sensibles en cas d\'erreur.']
            : ['level' => 'ok', 'label' => 'Mode debug désactivé', 'hint' => null];

        $checks[] = $production
            ? ['level' => 'ok', 'label' => 'Environnement : production', 'hint' => null]
            : ['level' => 'warning', 'label' => 'Environnement : ' . config('app.env'), 'hint' => 'Sur le serveur public, APP_ENV doit valoir "production".'];

        $checks[] = str_starts_with((string) config('app.url'), 'https://')
            ? ['level' => 'ok', 'label' => 'Site servi en HTTPS', 'hint' => null]
            : ['level' => 'warning', 'label' => 'APP_URL n\'est pas en HTTPS', 'hint' => 'Utilisez une adresse https:// (certificat SSL) pour la sécurité et le référencement.'];

        $checks[] = version_compare(PHP_VERSION, '8.2.0', '>=')
            ? ['level' => 'ok', 'label' => 'Version de PHP supportée (' . PHP_VERSION . ')', 'hint' => null]
            : ['level' => 'danger', 'label' => 'Version de PHP trop ancienne (' . PHP_VERSION . ')', 'hint' => 'PHP 8.2 minimum est requis.'];

        $checks[] = is_link(public_path('storage')) || is_dir(public_path('storage'))
            ? ['level' => 'ok', 'label' => 'Lien public des fichiers téléversés présent', 'hint' => null]
            : ['level' => 'danger', 'label' => 'Lien public/storage manquant', 'hint' => 'Exécutez : php artisan storage:link'];

        $heartbeat = Cache::get('scheduler.heartbeat');
        $checks[] = $heartbeat && now()->diffInMinutes($heartbeat) < 5
            ? ['level' => 'ok', 'label' => 'Planificateur actif (dernier passage ' . $heartbeat->format('H:i') . ')', 'hint' => null]
            : ['level' => 'warning', 'label' => 'Planificateur de tâches inactif', 'hint' => 'Ajoutez la tâche cron « * * * * * php artisan schedule:run » : sans elle, aucune sauvegarde automatique n\'est faite.'];

        $latest = self::latestBackupAt();
        $checks[] = match (true) {
            $latest === null => ['level' => 'warning', 'label' => 'Aucune sauvegarde trouvée', 'hint' => 'Lancez une sauvegarde depuis Administration > Sauvegardes.'],
            $latest->diffInDays(now()) > 2 => ['level' => 'danger', 'label' => 'Dernière sauvegarde il y a ' . (int) $latest->diffInDays(now()) . ' jours', 'hint' => 'Vérifiez la tâche planifiée et que mysqldump est accessible (DB_DUMP_PATH).'],
            default => ['level' => 'ok', 'label' => 'Dernière sauvegarde : ' . $latest->format('d/m/Y H:i'), 'hint' => null],
        };

        $free = @disk_free_space(base_path());
        if ($free !== false) {
            $checks[] = $free < 1073741824
                ? ['level' => 'danger', 'label' => 'Espace disque faible (' . number_format($free / 1048576, 0, ',', ' ') . ' Mo)', 'hint' => 'Libérez de l\'espace ou supprimez d\'anciennes sauvegardes.']
                : ['level' => 'ok', 'label' => 'Espace disque suffisant', 'hint' => null];
        }

        return $checks;
    }

    public static function latestBackupAt(): ?\Carbon\Carbon
    {
        $disk = Storage::disk(config('backup.backup.destination.disks')[0] ?? 'local');

        $timestamps = collect($disk->files(config('backup.backup.name')))
            ->filter(fn ($path) => str_ends_with($path, '.zip'))
            ->map(fn ($path) => $disk->lastModified($path));

        return $timestamps->isEmpty() ? null : \Carbon\Carbon::createFromTimestamp($timestamps->max());
    }
}
