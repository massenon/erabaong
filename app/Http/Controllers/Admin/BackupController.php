<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Jobs\RunBackup;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Storage;

class BackupController extends Controller
{
    private function disk()
    {
        return Storage::disk(config('backup.backup.destination.disks')[0] ?? 'local');
    }

    private function directory(): string
    {
        return config('backup.backup.name');
    }

    /**
     * @return \Illuminate\Support\Collection<int, array{name: string, size: int, date: \Carbon\Carbon}>
     */
    private function backups()
    {
        $disk = $this->disk();

        return collect($disk->files($this->directory()))
            ->filter(fn ($path) => str_ends_with($path, '.zip'))
            ->map(fn ($path) => [
                'name' => basename($path),
                'size' => $disk->size($path),
                'date' => \Carbon\Carbon::createFromTimestamp($disk->lastModified($path)),
            ])
            ->sortByDesc('date')
            ->values();
    }

    public function index()
    {
        return view('admin.pages.backups.index', [
            'backups' => $this->backups(),
            'lastRun' => Cache::get('backup.last_run'),
            'keepDays' => config('backup.cleanup.default_strategy.keep_all_backups_for_days'),
        ]);
    }

    public function run(Request $request)
    {
        $data = $request->validate(['scope' => ['required', 'in:full,database']]);

        RunBackup::dispatchAfterResponse($data['scope'] === 'database', $request->user()->name);

        return redirect()->route('admin.backups.index')
            ->with('success', 'Sauvegarde lancée. Elle apparaîtra dans la liste dans quelques instants (rechargez la page).');
    }

    public function download(string $file)
    {
        $path = $this->resolve($file);

        return $this->disk()->download($path, $file);
    }

    public function destroy(string $file)
    {
        $this->disk()->delete($this->resolve($file));

        return redirect()->route('admin.backups.index')->with('success', 'Sauvegarde supprimée.');
    }

    /**
     * Ne donne accès qu'aux archives réellement listées dans le dossier des sauvegardes.
     */
    private function resolve(string $file): string
    {
        abort_unless(preg_match('/^[\w\-.]+\.zip$/', $file) === 1, 404);

        $path = $this->directory() . '/' . $file;
        abort_unless($this->disk()->exists($path), 404);

        return $path;
    }
}
