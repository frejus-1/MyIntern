<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Stagiaire extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'nom',
        'prenom',
        'number_phone',
        'email',
        'niveau',
        'statut',
        'user_id',
        'avatar'
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id')->withTrashed();
    }

    public function restoreUser($id)
    {
        User::onlyTrashed()->findOrFail($id)->restore();

        return back()->with('success', 'Stagiaire restauré');
    }

    public function forceDeleteUser($id)
    {
        User::onlyTrashed()->findOrFail($id)->forceDelete();

        return back()->with('success', 'Supprimé définitivement');
    }
    
}
