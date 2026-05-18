<?php

namespace App\Models;

use Illuminate\Contracts\Auth\MustVerifyEmail; // 1. On décommente cette ligne
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\HasMany;

// 2. On ajoute "implements MustVerifyEmail" ici
class User extends Authenticatable implements MustVerifyEmail
{
    use HasFactory, Notifiable;
    use SoftDeletes;

    protected $fillable = [
        'name',
        'email',
        'password',
        'number_phone',
        'role',
        'verification_code',
        'email_verified_at'
    ];

    protected $hidden = [
        'password',
        'remember_token'
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed'
        ];
    }

    // ... (le reste de vos relations ne change pas)
    public function stagiaire(): HasOne
    {
        return $this->hasOne(Stagiaire::class, 'user_id')->withTrashed();
    }

    public function presences(): HasMany
    {
        return $this->hasMany(Presence::class);
    }

    public function rapports(): HasMany
    {
        return $this->hasMany(Rapport::class);
    }

    public function results(): HasMany
    {
        return $this->hasMany(Result::class);
    }
    public function dossier()
    {
        return $this->hasOne(Dossier::class, 'user_id');
    }
}
