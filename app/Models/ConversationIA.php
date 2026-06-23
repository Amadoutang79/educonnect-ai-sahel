<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ConversationIA extends Model
{
    protected $table = 'conversations_i_a_s';
    
    protected $fillable = [
        'user_id', 'question', 'reponse'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}