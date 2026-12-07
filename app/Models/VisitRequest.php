<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Models\Concerns\HasLeadStatus;
use Illuminate\Database\Eloquent\Model;

class VisitRequest extends Model
{
    use \App\Models\Concerns\LogsAdminChanges;

    protected static string $activityLabel = 'Demande de visite';
    protected static $recordEvents = ['updated', 'deleted'];

    protected function activityAttributes(): array
    {
        return ['status', 'handled_at'];
    }

    use HasFactory, HasLeadStatus;

    protected $fillable = [
        'name',
        'email',
        'phone',
        'person_count',
        'visit_type',
        'visit_date',
        'message',
    ];
}