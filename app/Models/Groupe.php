<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Groupe extends Model
{
    use HasFactory;

    protected $fillable = [
        'nom',
        'description',
        'chef_id',
        'sujet_id',
        'encadrant_id',
        'statut',
    ];

    /**
     * Le chef du groupe (étudiant créateur).
     */
    public function chef(): BelongsTo
    {
        return $this->belongsTo(User::class, 'chef_id');
    }

    /**
     * L'encadrant affecté au groupe.
     */
    public function encadrant(): BelongsTo
    {
        return $this->belongsTo(User::class, 'encadrant_id');
    }

    /**
     * Les étudiants membres du groupe.
     */
    public function etudiants(): HasMany
    {
        return $this->hasMany(User::class, 'groupe_id');
    }

    /**
     * Le sujet attribué au groupe.
     */
    public function sujet(): BelongsTo
    {
        return $this->belongsTo(Sujet::class, 'sujet_id');
    }

    /**
     * Les livrables soumis par le groupe.
     */
    public function livrables(): HasMany
    {
        return $this->hasMany(Livrable::class, 'groupe_id');
    }
}