<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Models\Concerns\HasLeadStatus;
use Illuminate\Database\Eloquent\Model;

class GuidanceRequest extends Model
{
    use \App\Models\Concerns\LogsAdminChanges;

    protected static string $activityLabel = 'Demande de guidance';
    protected static $recordEvents = ['updated', 'deleted'];

    protected function activityAttributes(): array
    {
        return ['status', 'handled_at'];
    }

    use HasFactory, HasLeadStatus;

    /**
     * Le nom de la table associée au modèle.
     *
     * @var string
     */
    protected $table = 'guidance_requests';

    /**
     * Les attributs qui peuvent être assignés en masse.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'email',
        'phone',
        'service_type',
        'message',
    ];
}