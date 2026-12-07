<?php

namespace App\Models;

use App\Models\Concerns\LogsAdminChanges;
use Illuminate\Database\Eloquent\Model;

class NewsletterCampaign extends Model
{
    use LogsAdminChanges;

    protected static string $activityLabel = 'Campagne newsletter';

    public const STATUS_LABELS = [
        'draft' => ['Brouillon', 'bg-secondary'],
        'sending' => ['Envoi en cours', 'bg-info'],
        'sent' => ['Envoyée', 'bg-success'],
        'cancelled' => ['Annulée', 'bg-warning text-dark'],
    ];

    protected $fillable = [
        'subject', 'preheader', 'content', 'status', 'last_subscriber_id', 'recipients_total',
        'sent_count', 'failed_count', 'started_at', 'finished_at', 'created_by',
    ];

    protected function casts(): array
    {
        return [
            'started_at' => 'datetime',
            'finished_at' => 'datetime',
        ];
    }

    protected function activityAttributes(): array
    {
        return ['subject', 'status', 'recipients_total', 'sent_count', 'failed_count'];
    }

    public function author()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function isDraft(): bool
    {
        return $this->status === 'draft';
    }

    public function isSending(): bool
    {
        return $this->status === 'sending';
    }

    public function progressPercent(): int
    {
        if (! $this->recipients_total) {
            return $this->status === 'sent' ? 100 : 0;
        }

        return (int) min(100, round(($this->sent_count + $this->failed_count) / $this->recipients_total * 100));
    }
}
