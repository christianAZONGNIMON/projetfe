<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory; // 👈 LA LIGNE QUI MANQUAIT
use Illuminate\Database\Eloquent\Model;

class Calendrier extends Model
{
    use HasFactory;

    // Indique à Laravel d'utiliser la table 'events'
    protected $table = 'events';

    protected $fillable = [
        'titre',
        'date_debut',
        'date_fin',
        'type',
        'description',
    ];
}