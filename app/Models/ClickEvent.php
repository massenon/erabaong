<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Contact direct déclenché depuis le site : clic WhatsApp, téléphone, e-mail ou ouverture d'une conversation de chat.
 */
class ClickEvent extends Model
{
    public const UPDATED_AT = null;

    public const TYPES = [
        'whatsapp' => 'WhatsApp',
        'phone' => 'Téléphone',
        'email' => 'E-mail',
        'chat' => 'Chat en direct',
    ];

    protected $fillable = ['type', 'page', 'visitor_id', 'session_id'];
}
