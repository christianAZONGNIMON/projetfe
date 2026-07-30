<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Notification extends Model
{
    // Indique explicitement le nom de la table
    protected $table = 'notifications';

    // Les champs autorisés à l'insertion
    protected $fillable = [
        'titre',
        'description',
        'message',
        'type',
        'date_debut',
        'date_fin',
        'is_read',
        'user_id'
    ];

    /**
     * La notification peut être destinée à un utilisateur précis.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}