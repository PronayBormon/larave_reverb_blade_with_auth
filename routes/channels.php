<?php

use App\Models\Chat;
use Illuminate\Support\Facades\Broadcast;

// Broadcast::channel('App.Models.User.{id}', function ($user, $id) {
//     return (int) $user->id === (int) $id;
// });


Broadcast::channel('chat.group.{groupId}', function ($user, $groupId) {
    return Chat::where('id', $groupId)
        ->whereHas('users', fn ($q) => $q->where('users.id', $user->id))
        ->exists();
});