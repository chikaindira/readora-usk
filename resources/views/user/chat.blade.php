@extends('layouts.user')

@section('title', 'Chat - BookStore')

@section('content')
<div class="flex flex-col gap-2 mb-8">
    <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-blue-50 border border-blue-100 text-blue-600 text-xs font-medium w-fit">
        <iconify-icon icon="solar:chat-round-dots-linear" stroke-width="1.5"></iconify-icon>
        Live Chat
    </div>
    <h1 class="text-3xl sm:text-4xl font-medium text-slate-900 tracking-tight">Chat ke Admin</h1>
    <p class="text-slate-500">Kirim pesan ke admin dan lihat balasannya di sini.</p>
    @if($messages->isNotEmpty())
        <p class="text-xs text-slate-400">Pesan terakhir: {{ $messages->last()->created_at->format('d M Y H:i') }}</p>
    @endif
</div>

<div class="grid gap-6 lg:grid-cols-[1.2fr_0.8fr]">
    <div class="rounded-3xl border border-slate-200 bg-white shadow-sm p-4 sm:p-6">
        <div id="user-chat-scroll" class="h-[60vh] overflow-y-auto space-y-3 pr-1">
            @forelse($messages as $message)
                <div class="flex {{ $message->sender_role === 'user' ? 'justify-end' : 'justify-start' }}">
                    <div class="max-w-[80%] rounded-2xl px-4 py-3 {{ $message->sender_role === 'user' ? 'bg-slate-900 text-white' : 'bg-slate-100 text-slate-700' }}">
                        <p class="text-sm leading-relaxed">{{ $message->message }}</p>
                        <p class="mt-2 text-[11px] {{ $message->sender_role === 'user' ? 'text-slate-300' : 'text-slate-400' }}">{{ $message->created_at->format('d M Y H:i') }}</p>
                    </div>
                </div>
            @empty
                <div class="h-full flex items-center justify-center text-sm text-slate-500">Belum ada pesan. Mulai chat dengan admin.</div>
            @endforelse
        </div>
    </div>

    <div class="rounded-3xl border border-slate-200 bg-white shadow-sm p-4 sm:p-6 h-fit">
        <h2 class="text-xl font-medium text-slate-900 mb-4">Kirim Pesan</h2>
        <form action="{{ route('user.chat.store') }}" method="POST" class="space-y-4">
            @csrf
            <textarea name="message" rows="6" class="block w-full px-4 py-3 bg-white border border-slate-200 rounded-xl text-sm placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 transition-all shadow-sm" placeholder="Tulis pesan kamu ke admin..." required>{{ old('message') }}</textarea>
            @error('message')<p class="text-xs text-red-500 mt-1">{{ $message }}</p>@enderror
            <button class="inline-flex items-center justify-center px-5 py-3 rounded-full bg-slate-900 text-white text-sm font-medium hover:bg-slate-800 transition-all shadow-sm" type="submit">Kirim</button>
        </form>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const chatScroll = document.getElementById('user-chat-scroll');

    if (chatScroll) {
        chatScroll.scrollTop = chatScroll.scrollHeight;
    }
});
</script>
@endsection
