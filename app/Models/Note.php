<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Note extends Model
{
    protected $fillable = [
        'eleve_id', 'matiere', 'note', 'date_evaluation', 'appreciation'
    ];

    public function eleve()
    {
        return $this->belongsTo(User::class, 'eleve_id');
    }
}