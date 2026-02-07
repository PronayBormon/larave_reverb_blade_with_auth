<?php

namespace App\Models;

use App\Models\ChatUser;
use Illuminate\Database\Eloquent\Model;

class Chat extends Model
{
    protected $fillable = [
        'name',
        'type',
    ];

    // Users or tutors in this chat
   public function users()
{
    return $this->belongsToMany(User::class, 'chat_users', 'chat_id', 'user_id');
}


    // Messages in this chat
    public function messages()
    {
        return $this->hasMany(Message::class);
    }
}
