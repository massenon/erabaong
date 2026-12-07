<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LoginLog extends Model
{
    use HasFactory;

    /**
     * Le nom de la table associée au modèle.
     *
     * @var string
     */
    protected $table = 'login_logs';

    /**
     * Indique si le modèle doit être horodaté.
     * Laravel ne cherchera pas les colonnes created_at et updated_at.
     *
     * @var bool
     */
    public $timestamps = false;

    /**
     * Les attributs qui peuvent être assignés en masse.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'user_id',
        'email',
        'ip_address',
        'user_agent',
        'successful',
        'login_at',
    ];

    /**
     * Les attributs qui doivent être convertis en types natifs.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'login_at' => 'datetime',
        'successful' => 'boolean',
    ];

    /**
     * Obtenir l'utilisateur associé au log de connexion.
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}