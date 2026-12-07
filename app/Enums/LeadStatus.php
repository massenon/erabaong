<?php

namespace App\Enums;

enum LeadStatus: string
{
    case New = 'new';
    case InProgress = 'in_progress';
    case Done = 'done';
    case Converted = 'converted';

    public function label(): string
    {
        return match ($this) {
            self::New => 'Nouveau',
            self::InProgress => 'En cours',
            self::Done => 'Traité',
            self::Converted => 'Transformé en client',
        };
    }

    public function badge(): string
    {
        return match ($this) {
            self::New => 'bg-danger',
            self::InProgress => 'bg-warning text-dark',
            self::Done => 'bg-success',
            self::Converted => 'bg-primary',
        };
    }

    /**
     * @return array<string, string> valeur => libellé
     */
    public static function options(): array
    {
        return collect(self::cases())->mapWithKeys(fn (self $s) => [$s->value => $s->label()])->all();
    }
}
