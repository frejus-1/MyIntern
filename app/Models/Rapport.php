<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Rapport extends Model
{

    use SoftDeletes;

    protected $fillable = [
        'user_id',
        'date',
        'contenu',
        'fichier',
        'statut',
        'feedback'
    ];

    public function user()
    {
        // On ajoute withTrashed() pour que le nom s'affiche même si l'user est supprimé
        return $this->belongsTo(User::class, 'user_id')->withTrashed();
    }

    public function restoreRapport($id)
    {
        Rapport::onlyTrashed()->findOrFail($id)->restore();
        return back()->with('success', 'Rapport restauré');
    }

    public function forceDeleteRapport($id)
    {
        Rapport::onlyTrashed()->findOrFail($id)->forceDelete();
        return back()->with('success', 'Rapport supprimé définitivement');
    }
}
