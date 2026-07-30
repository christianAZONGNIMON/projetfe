<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Livrable extends Model
{
    use HasFactory;

    // Force l'utilisation exacte de la table 'livrables' avec s
    protected $table = 'livrables';

    protected $fillable = [
        'titre', 
        'description', 
        'fichier_path', 
        'statut', 
        'commentaire_encadrant', 
        'groupe_id', 
        'etudiant_id'
    ];

    public function groupe()
    {
        return $this->belongsTo(Groupe::class);
    }

    public function etudiant()
    {
        return $this->belongsTo(User::class, 'etudiant_id');
    }
}