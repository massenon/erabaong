<?php

namespace App\Models\Concerns;

use App\Enums\LeadStatus;

/**
 * Statut de traitement d'une demande (contact, initiation, guidance, visite).
 * Les colonnes `status` et `handled_at` sont ajoutées par la migration add_status_to_lead_tables.
 */
trait HasLeadStatus
{
    public function initializeHasLeadStatus(): void
    {
        $this->mergeCasts([
            'status' => LeadStatus::class,
            'handled_at' => 'datetime',
        ]);

        $this->mergeFillable(['status', 'handled_at']);
    }

    public function scopeWithStatus($query, ?string $status)
    {
        return $query->when(
            $status && LeadStatus::tryFrom($status),
            fn ($q) => $q->where('status', $status)
        );
    }

    public function scopeNeedingAttention($query)
    {
        return $query->whereIn('status', [LeadStatus::New->value, LeadStatus::InProgress->value]);
    }

    public function changeStatus(LeadStatus $status): void
    {
        $this->status = $status;
        $this->handled_at = $status === LeadStatus::New ? null : ($this->handled_at ?? now());
        $this->save();
    }
}
