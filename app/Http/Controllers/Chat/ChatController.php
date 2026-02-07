<?php

namespace App\Http\Controllers\Chat;

use App\Models\Chat;
use App\Models\Message;
use App\Events\MessageSent;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use App\Models\User;

class ChatController extends Controller
{
    public function index()
    {
        $authId = Auth::id();

        $users = User::where('id', '!=', $authId)->get();

        $groups = Chat::with([
            'messages' => fn($q) => $q->latest()->limit(1),
            'users'
        ])->get();

        return view('backend.layouts.chat.index', compact('users', 'groups'));
    }


    // View chat messages
    public function chatView($groupId)
    {
        $authId = Auth::id();

        // Load chat excluding the logged-in user
        $group = Chat::with([
            'users' => fn($q) => $q->where('users.id', '!=', $authId)
        ])->findOrFail($groupId);

        // Load messages with attachments
        $messages = Message::where('chat_id', $groupId)
            ->with('attachments')
            ->get();

        // Load all chats for sidebar
        $groups = Chat::with([
            'messages' => fn($q) => $q->latest()->limit(1),
            'users' => fn($q) => $q->where('users.id', '!=', $authId)
        ])
            ->orderByDesc('updated_at')
            ->get();

        $users = [];
        return view('backend.layouts.chat.index', compact('group', 'messages', 'groups', 'users'));
    }

    // Send message
    public function send(Request $request)
    {
        $request->validate([
            'group_id' => 'required|integer|exists:chats,id',
            'message' => 'nullable|string',
            'attachments.*' => 'nullable|file|max:20480',
        ]);

        // try {
        $user = Auth::user();

        $message = Message::create([
            'chat_id' => $request->group_id,
            'sender_id' => $user->id,
            'message' => $request->message,
        ]);

        broadcast(new MessageSent($message))->toOthers();

        if ($request->hasFile('attachments')) {
            foreach ($request->file('attachments') as $file) {
                $path = $file->store('attachments', 'public');
                $mime = $file->getMimeType();
                $type = str_starts_with($mime, 'image/') ? 'image'
                    : (str_starts_with($mime, 'video/') ? 'video' : 'file');

                $message->attachments()->create([
                    'file_path' => $path,
                    'type' => $type,
                ]);
            }
        }

        return response()->json([
            'status' => true,
            'message' => 'Message sent successfully',
            'data' => $message->load('attachments'),
        ]);

        // } catch (\Throwable $e) {
        //     Log::error('Chat Send Error: ' . $e->getMessage());
        //     return response()->json([
        //         'status' => false,
        //         'message' => 'Something went wrong',
        //         'error' => $e->getMessage(),
        //     ], 500);
        // }
    }

    public function chatWithUser($userId)
    {
        $authId = Auth::id();

        // 🔹 Prevent chatting with yourself
        if ($userId == $authId) {
            abort(403, "Cannot chat with yourself");
        }

        // 🔹 Check if a chat already exists between these two users
        $chat = Chat::whereHas('users', function ($q) use ($authId) {
            $q->where('users.id', $authId); // fully qualify column
        })
            ->whereHas('users', function ($q) use ($userId) {
                $q->where('users.id', $userId); // fully qualify column
            })
            ->first();

        // 🔹 If no chat exists, create a new one
        if (!$chat) {
            $chat = Chat::create([
                'name' => null,         // optional: you can use "$user->name"
                'type' => 'single',     // ensure your DB allows 'single' in 'type' column
            ]);

            // Attach both users to the chat
            $chat->users()->attach([$authId, $userId]);
        }

        // 🔹 Redirect to the chat view
        return redirect()->route('chat.view', $chat->id);
    }
}
