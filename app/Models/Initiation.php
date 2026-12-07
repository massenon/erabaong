<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Models\Concerns\HasLeadStatus;
use Illuminate\Database\Eloquent\Model;

class Initiation extends Model
{
    use \App\Models\Concerns\LogsAdminChanges;

    protected static string $activityLabel = 'Demande d\'initiation';
    protected static $recordEvents = ['updated', 'deleted'];

    protected function activityAttributes(): array
    {
        return ['status', 'handled_at'];
    }

    use HasFactory, HasLeadStatus;

    protected $fillable = [
        'first_name',
        'last_name',
        'email',
        'phone',
        'quest',
        'message',
    ];
}