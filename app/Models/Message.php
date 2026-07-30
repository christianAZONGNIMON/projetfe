<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Message extends Model
{
    use HasFactory;

    // Nom exact de la table
    protected $table = 'message';

    // Correction : 'contient' au lieu de 'contenu'
    protected $fillable = [
        'sender_id', 
        'groupe_id', 
        'contient', 
        'est_lu'
    ];

    /**
     * Relation avec l'utilisateur qui a envoyé le message
     */
    public function sender()
    {
        return $this->belongsTo(User::class, 'sender_id');
    }

    /**
     * Relation avec le groupe destinataire du message
     */
    public function groupe()
    {
        return $this->belongsTo(Groupe::class, 'groupe_id');
    }
}