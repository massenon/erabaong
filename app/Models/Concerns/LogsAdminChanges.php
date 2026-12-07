<?php

namespace App\Models\Concerns;

use Illuminate\Support\Str;
use Spatie\Activitylog\LogOptions;
use Spatie\Activitylog\Traits\LogsActivity;

/**
 * Journalise les modifications faites depuis l'administration (qui, quoi, quand, avant/après).
 *
 * Par défaut tous les champs modifiables sont suivis, sauf les secrets et les textes volumineux ou
 * personnels. Un modèle peut surcharger activityAttributes() pour restreindre la liste, et déclarer
 * `protected static $recordEvents = ['updated', 'deleted'];` pour ignorer certains événements.
 */
trait LogsAdminChanges
{
    use LogsActivity;

    private const NEVER_LOGGED = ['password', 'remember_token', 'content', 'message', 'description', 'quest'];

    public function getActivitylogOptions(): LogOptions
    {
        $attributes = method_exists($this, 'activityAttributes')
            ? $this->activityAttributes()
            : array_values(array_diff($this->getFillable(), self::NEVER_LOGGED));

        return LogOptions::defaults()
            ->useLogName(Str::snake(class_basename($this)))
            ->logOnly($attributes)
            ->logOnlyDirty()
            ->dontSubmitEmptyLogs();
    }

    /**
     * Libellé lisible du type d'objet pour l'écran du journal.
     */
    public static function activityLabel(): string
    {
        return static::$activityLabel ?? class_basename(static::class);
    }
}
