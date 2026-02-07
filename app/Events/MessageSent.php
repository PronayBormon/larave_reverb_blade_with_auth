<?php

namespace App\Events;

use App\Models\Message;
use Illuminate\Queue\SerializesModels;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Contracts\Broadcasting\ShouldBroadcastNow;

class MessageSent implements ShouldBroadcastNow
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public array $message;
    public int $group_id;

    public function __construct(Message $message)
    {
        $this->group_id = $message->chat_id;

        $this->message = [
            'id'        => $message->id,
            'chat_id'   => $message->chat_id,
            'sender_id' => $message->sender_id,
            'message'   => $message->message,
            'created_at' => $message->created_at->toDateTimeString(),
        ];
    }

    public function broadcastOn()
    {
        return new PrivateChannel('chat.group.' . $this->group_id);
    }

    public function broadcastAs()
    {
        return 'message.sent';
    }
}
