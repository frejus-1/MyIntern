<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use \App\Models\Answer;

class Question extends Model
{
    protected $fillable = [
        'question',
        'niveau',
        'technologie',
        'difficulty'
    ];

    public function answers()
    {
        return $this->hasMany(Answer::class);
    }
}