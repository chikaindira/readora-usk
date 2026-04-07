@extends('layouts.admin')

@section('title', 'Chat User - Admin')

@section('content')
<div class="flex flex-col gap-2 mb-8">
    <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-blue-50 border border-blue-100 text-blue-600 text-xs font-medium w-fit">
        <iconify-icon icon="solar:chat-round-dots-linear" stroke-width="1.5"></iconify-icon>
        Chat User
    </div>
    <h1 class="text-3xl sm:text-4xl font-medium text-slate-900 tracking-tight">Percakapan User</h1>
    <p class="text-slate-500">Pilih user di kiri, baca isi chat, lalu balas dari panel kanan.</p>
</div>

<div class="grid gap-6 lg:grid-cols-[320px_1fr]">
    <div class="rounded-3xl border border-slate-200 bg-white shadow-sm p-4 sm:p-5">
        <h2 class="text-lg font-medium text-slate-900 mb-4">Daftar Chat</h2>
        <div class="space-y-3 max-h-[70vh] overflow-y-auto pr-1">
            @forelse($threads as $thread)
                @php
                    $isActive = $selectedUser && $selectedUser->id === $thread->id;
                    $unreadCount = $thread->unread_chat_messages_count ?? 0;
                @endphp
                <a href="{{ route('admin.chat.index', ['user_id' => $thread->id]) }}" class="block rounded-2xl border p-4 transition-all {{ $isActive ? 'border-blue-200 bg-blue-50' : 'border-slate-200 bg-slate-50 hover:bg-slate-100' }}">
                    <div class="flex items-start justify-between gap-3">
                        <div>
                            <p class="text-sm font-medium text-slate-900">{{ $thread->name }}</p>
                            <p class="text-xs text-slate-500">{{ $thread->email }}</p>
                        </div>
                        @if($unreadCount > 0)
                            <span class="inline-flex items-center rounded-full bg-amber-50 px-2.5 py-1 text-[11px] font-medium text-amber-700">{{ $unreadCount }} baru</span>
                        @endif
                    </div>
                    <p class="mt-3 text-xs text-slate-500 line-clamp-2">{{ $thread->latestChatMessage?->message ?? '-' }}</p>
                </a>
            @empty
                <div class="rounded-2xl border border-dashed border-slate-200 p-6 text-center text-sm text-slate-500">Belum ada chat user.</div>
            @endforelse
        </div>
    </div>

    <div class="rounded-3xl border border-slate-200 bg-white shadow-sm p-4 sm:p-6">
        @if($selectedUser)
            <div class="flex items-center justify-between gap-4 mb-5">
                <div>
                    <h2 class="text-xl font-medium text-slate-900">{{ $selectedUser->name }}</h2>
                    <p class="text-sm text-slate-500">{{ $selectedUser->email }}</p>
                </div>
                <span class="text-xs text-slate-400">User #{{ $selectedUser->id }}</span>
            </div>

            <div id="admin-chat-scroll" class="h-[52vh] overflow-y-auto space-y-3 pr-1 border-t border-b border-slate-100 py-4">
                @forelse($messages as $message)
                    <div class="flex {{ $message->sender_role === 'admin' ? 'justify-end' : 'justify-start' }}">
                        <div class="max-w-[80%] rounded-2xl px-4 py-3 {{ $message->sender_role === 'admin' ? 'bg-slate-900 text-white' : 'bg-slate-100 text-slate-700' }}">
                            <p class="text-sm leading-relaxed">{{ $message->message }}</p>
                            <p class="mt-2 text-[11px] {{ $message->sender_role === 'admin' ? 'text-slate-300' : 'text-slate-400' }}">{{ $message->created_at->format('d M Y H:i') }}</p>
                        </div>
                    </div>
                @empty
                    <div class="h-full flex items-center justify-center text-sm text-slate-500">Belum ada isi chat.</div>
                @endforelse
            </div>

            <form action="{{ route('admin.chat.store', $selectedUser) }}" method="POST" class="mt-4 space-y-3">
                @csrf
                <textarea name="message" rows="4" class="block w-full px-4 py-3 bg-white border border-slate-200 rounded-xl text-sm placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 transition-all shadow-sm" placeholder="Balas chat user..." required>{{ old('message') }}</textarea>
                @error('message')<p class="text-xs text-red-500 mt-1">{{ $message }}</p>@enderror
                <button class="inline-flex items-center justify-center px-5 py-3 rounded-full bg-slate-900 text-white text-sm font-medium hover:bg-slate-800 transition-all shadow-sm" type="submit">Kirim Balasan</button>
            </form>
        @else
            <div class="h-full min-h-[60vh] flex items-center justify-center rounded-2xl border border-dashed border-slate-200 text-sm text-slate-500">
                Belum ada percakapan yang dipilih.
            </div>
        @endif
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const chatScroll = document.getElementById('admin-chat-scroll');

    if (chatScroll) {
        chatScroll.scrollTop = chatScroll.scrollHeight;
    }
});
</script>
@endsection
