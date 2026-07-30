<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Sujet extends Model
{
    use HasFactory;

    /**
     * Les attributs assignables en masse.
     * Adapté si le champ en base de données s'appelle 'encadrant_id'
     */
    protected $fillable = [
        'titre', 
        'description', 
        'statut', 
        'encadrant_id', 
        'groupe_id'
    ];

    /**
     * Le sujet appartient à un encadrant (dans la table users).
     */
    public function encadrant(): BelongsTo
    {
        return $this->belongsTo(User::class, 'encadrant_id');
    }

    /**
     * Le sujet peut être attribué à un groupe d'étudiants.
     */
    public function groupe(): BelongsTo
    {
        return $this->belongsTo(Groupe::class, 'groupe_id');
    }
}