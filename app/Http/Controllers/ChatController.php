<?php

namespace App\Http\Controllers;

use App\Models\ChatMessage;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class ChatController extends Controller
{
    public function userIndex(): View
    {
        ChatMessage::where('user_id', Auth::id())
            ->where('sender_role', 'admin')
            ->where('is_read', false)
            ->update(['is_read' => true]);

        $messages = ChatMessage::with('user')
            ->where('user_id', Auth::id())
            ->orderBy('created_at')
            ->get();

        return view('user.chat', compact('messages'));
    }

    public function userStore(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'message' => ['required', 'string', 'min:1', 'max:1000'],
        ]);

        ChatMessage::create([
            'user_id' => Auth::id(),
            'sender_role' => 'user',
            'message' => $validated['message'],
            'is_read' => false,
        ]);

        return back()->with('success', 'Pesan berhasil dikirim ke admin.');
    }

    public function adminIndex(Request $request): View
    {
        $threads = User::query()
            ->whereHas('chatMessages')
            ->with('latestChatMessage')
            ->withCount([
                'chatMessages as unread_chat_messages_count' => fn ($query) => $query->where('sender_role', 'user')->where('is_read', false),
            ])
            ->where('role', 'user')
            ->get()
            ->sortByDesc(fn (User $user) => $user->latestChatMessage?->created_at)
            ->values();

        $selectedUserId = $request->integer('user_id') ?: $threads->first()?->id;
        $selectedUser = $selectedUserId ? User::where('role', 'user')->find($selectedUserId) : null;

        $messages = collect();
        if ($selectedUser) {
            $messages = ChatMessage::with('user')
                ->where('user_id', $selectedUser->id)
                ->orderBy('created_at')
                ->get();

            ChatMessage::where('user_id', $selectedUser->id)
                ->where('sender_role', 'user')
                ->where('is_read', false)
                ->update(['is_read' => true]);
        }

        return view('admin.chat.index', compact('threads', 'selectedUser', 'messages'));
    }

    public function adminStore(Request $request, User $user): RedirectResponse
    {
        abort_unless($user->role === 'user', 404);

        $validated = $request->validate([
            'message' => ['required', 'string', 'min:1', 'max:1000'],
        ]);

        ChatMessage::create([
            'user_id' => $user->id,
            'sender_role' => 'admin',
            'message' => $validated['message'],
            'is_read' => false,
        ]);

        return redirect()->route('admin.chat.index', ['user_id' => $user->id])->with('success', 'Balasan berhasil dikirim.');
    }
}
