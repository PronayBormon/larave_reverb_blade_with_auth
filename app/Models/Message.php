<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

class Message extends Model
{
     protected $fillable = [
        'chat_id',
        'sender_id',
        'message'
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'sender_id');
    }
    public function chat()
    {
        return $this->belongsTo(Chat::class);
    }

    public function attachments()
    {
        return $this->hasMany(MessageAttachment::class);
    }
    protected $appends = ['created_ago'];

    public function getCreatedAgoAttribute()
    {
        return Carbon::parse($this->created_at)->diffForHumans();
    }

}
