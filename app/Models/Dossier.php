<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Dossier extends Model
{
    protected $fillable = [
        'user_id',
        'ecole',
        'piece_identite',
        'cv',
        'portfolio',
        'lettre_motivation',
        'statut',
        'motif_rejet'
    ];

    // Relation avec User
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Helpers de statut
    public function estEnAttente(): bool
    {
        return $this->statut === 'en_attente';
    }

    public function estAccepte(): bool
    {
        return $this->statut === 'accepte';
    }

    public function estRejete(): bool
    {
        return $this->statut === 'rejete';
    }
}
