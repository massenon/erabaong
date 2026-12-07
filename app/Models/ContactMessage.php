<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Models\Concerns\HasLeadStatus;
use Illuminate\Database\Eloquent\Model;

class ContactMessage extends Model
{
    use \App\Models\Concerns\LogsAdminChanges;

    protected static string $activityLabel = 'Message de contact';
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
        'subject',
        'message',
        'source_url',
    ];
}