@extends('layouts.admin')

@section('title', 'Detail Buku - Admin')

@section('content')
<div class="flex items-center justify-between gap-4 mb-8">
    <div>
        <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-blue-50 border border-blue-100 text-blue-600 text-xs font-medium w-fit mb-3">
            <iconify-icon icon="solar:book-2-linear" stroke-width="1.5"></iconify-icon>
            Detail Buku
        </div>
        <h1 class="text-3xl sm:text-4xl font-medium text-slate-900 tracking-tight">{{ $book->title }}</h1>
    </div>
    <a href="{{ route('admin.books.index') }}" class="inline-flex items-center justify-center px-5 py-3 rounded-full border border-slate-200 bg-white text-sm font-medium text-slate-700 hover:bg-slate-50 transition-all shadow-sm">Kembali</a>
</div>

<div class="grid gap-6 lg:grid-cols-[320px_1fr] rounded-3xl border border-slate-200 bg-white shadow-sm p-6 sm:p-8">
    <div>
        @if($book->cover_image)
            <img src="{{ asset('storage/'.$book->cover_image) }}" class="w-full aspect-[3/4] rounded-2xl object-cover border border-slate-200" alt="{{ $book->title }}">
        @else
            <div class="w-full aspect-[3/4] rounded-2xl border border-dashed border-slate-200 flex items-center justify-center text-sm text-slate-400 bg-slate-50">Tidak ada cover</div>
        @endif
    </div>
    <div class="flex flex-col gap-4">
        <div>
            <p class="text-xs uppercase tracking-widest text-slate-400 mb-2">Kategori</p>
            <p class="text-base font-medium text-slate-900">{{ $book->category->name ?? '-' }}</p>
        </div>
        <div class="grid gap-4 sm:grid-cols-2">
            <div class="rounded-2xl border border-slate-200 bg-slate-50 p-4">
                <p class="text-xs uppercase tracking-widest text-slate-400 mb-1">Harga</p>
                <p class="text-lg font-medium text-slate-900">Rp {{ number_format($book->price, 0, ',', '.') }}</p>
            </div>
            <div class="rounded-2xl border border-slate-200 bg-slate-50 p-4">
                <p class="text-xs uppercase tracking-widest text-slate-400 mb-1">Stok</p>
                <p class="text-lg font-medium text-slate-900">{{ $book->stock }}</p>
            </div>
        </div>
        <div class="rounded-2xl border border-slate-200 bg-slate-50 p-5">
            <p class="text-xs uppercase tracking-widest text-slate-400 mb-2">Deskripsi</p>
            <p class="text-sm leading-relaxed text-slate-600">{{ $book->description ?: 'Tidak ada deskripsi.' }}</p>
        </div>
    </div>
</div>
@endsection
