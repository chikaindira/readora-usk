@extends('layouts.user')

@section('title', 'Dashboard User - BookStore')

@section('content')
<div class="flex flex-col sm:flex-row sm:items-end sm:justify-between gap-4 mb-8">
    <div class="flex flex-col gap-2">
        <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-blue-50 border border-blue-100 text-blue-600 text-xs font-medium w-fit">
            <iconify-icon icon="solar:book-2-linear" stroke-width="1.5"></iconify-icon>
            Katalog Untukmu
        </div>
        <h1 class="text-3xl sm:text-4xl font-medium text-slate-900 tracking-tight">Katalog Buku</h1>
        <p class="text-slate-500">Cari dan tambahkan buku favoritmu langsung ke keranjang.</p>
    </div>

    <a href="{{ route('user.chat.index') }}" class="inline-flex items-center justify-center px-5 py-3 rounded-full bg-slate-900 text-white text-sm font-medium hover:bg-slate-800 transition-all shadow-sm w-fit">
        <iconify-icon icon="solar:chat-round-dots-linear" class="mr-2 text-base"></iconify-icon>
        Chat Admin
    </a>
</div>

<form method="GET" class="grid gap-3 sm:grid-cols-[1fr_240px_140px] mb-8">
    <input type="text" name="search" value="{{ request('search') }}" class="block w-full px-4 py-2.5 bg-white border border-slate-200 rounded-xl text-sm placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 transition-all shadow-sm" placeholder="Cari judul atau kategori...">
    <select name="category" class="block w-full px-4 py-2.5 bg-white border border-slate-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 transition-all shadow-sm">
        <option value="">Semua Kategori</option>
        @foreach($categories as $category)
            <option value="{{ $category->id }}" @selected(request('category') == $category->id)>{{ $category->name }}</option>
        @endforeach
    </select>
    <button class="inline-flex items-center justify-center px-5 py-2.5 rounded-xl bg-blue-600 text-white text-sm font-medium hover:bg-blue-700 transition-all shadow-sm">Search</button>
</form>

<div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
    @forelse($books as $book)
        @php
            $cover = $book->cover_image
                ? (\Illuminate\Support\Str::startsWith($book->cover_image, ['http://', 'https://'])
                    ? $book->cover_image
                    : asset('storage/' . $book->cover_image))
                : 'https://images.unsplash.com/photo-1544947950-fa07a98d237f?ixlib=rb-4.0.3&auto=format&fit=crop&w=400&q=80';
        @endphp
        <div class="group relative flex flex-col bg-white rounded-2xl border border-slate-100 shadow-sm hover:shadow-xl hover:shadow-slate-200/50 hover:-translate-y-1 transition-all duration-300 overflow-hidden">
            <div class="relative aspect-[3/4] bg-slate-100 overflow-hidden">
                @if($book->stock <= 5)
                    <span class="absolute top-3 left-3 bg-amber-500 text-white text-xs font-medium px-2.5 py-1 rounded-full z-10 shadow-sm tracking-wide">Stok Terbatas</span>
                @endif
                <img src="{{ $cover }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500" alt="{{ $book->title }}">
            </div>
            <div class="p-5 flex flex-col flex-1">
                <h3 class="text-base font-medium text-slate-900 leading-tight mb-1 line-clamp-2">{{ $book->title }}</h3>
                <p class="text-xs text-slate-500 mb-1">{{ $book->category->name }}</p>
                <p class="text-xs text-slate-400 mb-3">Stok: {{ $book->stock }}</p>
                <div class="mt-auto">
                    <p class="text-lg font-medium text-slate-900 mb-3">Rp {{ number_format($book->price, 0, ',', '.') }}</p>
                    <form class="space-y-2" action="{{ route('user.cart.store') }}" method="POST">
                        @csrf
                        <input type="hidden" name="book_id" value="{{ $book->id }}">
                        <input type="number" min="1" max="{{ $book->stock }}" name="quantity" value="1" class="block w-full px-3 py-2 border border-slate-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500" @disabled($book->stock < 1)>
                        <button class="w-full py-2.5 px-3 text-xs font-medium bg-slate-900 text-white rounded-xl hover:bg-slate-800 transition-colors shadow-sm disabled:opacity-60 disabled:cursor-not-allowed" type="submit" @disabled($book->stock < 1)>Add to Cart</button>
                    </form>
                </div>
            </div>
        </div>
    @empty
        <div class="col-span-full rounded-2xl border border-slate-200 bg-white p-8 text-center text-slate-500 shadow-sm">Buku tidak ditemukan.</div>
    @endforelse
</div>

<div class="mt-6">{{ $books->links() }}</div>
@endsection
