<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Order extends Model
{
    use \App\Models\Concerns\LogsAdminChanges;

    protected static string $activityLabel = 'Commande';
    protected static $recordEvents = ['updated', 'deleted'];

    protected function activityAttributes(): array
    {
        return ['status'];
    }

    use HasFactory;
    protected $guarded = []; // Autorise tous les champs pour la simplicité ici

    public function items()
    {
        return $this->hasMany(OrderItem::class);
    }
}
