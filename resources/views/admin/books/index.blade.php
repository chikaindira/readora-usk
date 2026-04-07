@extends('layouts.admin')

@section('title', 'Buku - Admin')

@section('content')
<div class="flex flex-col sm:flex-row sm:items-end sm:justify-between gap-4 mb-8">
    <div>
        <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-blue-50 border border-blue-100 text-blue-600 text-xs font-medium w-fit mb-3">
            <iconify-icon icon="solar:notebook-linear" stroke-width="1.5"></iconify-icon>
            Manajemen Buku
        </div>
        <h1 class="text-3xl sm:text-4xl font-medium text-slate-900 tracking-tight">Data Buku</h1>
        <p class="text-slate-500">Kelola katalog buku yang tampil di landing page dan dashboard user.</p>
    </div>
    <a href="{{ route('admin.books.create') }}" class="inline-flex items-center justify-center px-5 py-3 rounded-full bg-slate-900 text-white text-sm font-medium hover:bg-slate-800 transition-all shadow-sm">
        + Tambah Buku
    </a>
</div>

<form method="GET" class="max-w-xl mb-6">
    <div class="flex gap-3">
        <input type="text" name="search" value="{{ request('search') }}" class="block w-full px-4 py-2.5 bg-white border border-slate-200 rounded-xl text-sm placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 transition-all shadow-sm" placeholder="Cari judul buku">
        <button class="inline-flex items-center justify-center px-5 py-2.5 rounded-xl bg-blue-600 text-white text-sm font-medium hover:bg-blue-700 transition-all shadow-sm">Cari</button>
    </div>
</form>

<div class="rounded-3xl border border-slate-200 bg-white shadow-sm overflow-hidden">
    <div class="overflow-x-auto">
        <table class="min-w-full divide-y divide-slate-100">
            <thead class="bg-slate-50">
                <tr>
                    <th class="px-6 py-4 text-left text-xs font-medium uppercase tracking-widest text-slate-400">Cover</th>
                    <th class="px-6 py-4 text-left text-xs font-medium uppercase tracking-widest text-slate-400">Judul</th>
                    <th class="px-6 py-4 text-left text-xs font-medium uppercase tracking-widest text-slate-400">Kategori</th>
                    <th class="px-6 py-4 text-left text-xs font-medium uppercase tracking-widest text-slate-400">Harga</th>
                    <th class="px-6 py-4 text-left text-xs font-medium uppercase tracking-widest text-slate-400">Stok</th>
                    <th class="px-6 py-4 text-left text-xs font-medium uppercase tracking-widest text-slate-400">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100 bg-white">
                @forelse($books as $book)
                    <tr class="hover:bg-slate-50/70 transition-colors align-top">
                        <td class="px-6 py-4">
                            @if($book->cover_image)
                                <img src="{{ asset('storage/'.$book->cover_image) }}" class="h-16 w-12 rounded-lg object-cover border border-slate-200" alt="{{ $book->title }}">
                            @else
                                <div class="h-16 w-12 rounded-lg border border-dashed border-slate-200 flex items-center justify-center text-[10px] text-slate-400">No cover</div>
                            @endif
                        </td>
                        <td class="px-6 py-4 text-sm font-medium text-slate-900">{{ $book->title }}</td>
                        <td class="px-6 py-4 text-sm text-slate-600">{{ $book->category->name }}</td>
                        <td class="px-6 py-4 text-sm text-slate-600">Rp {{ number_format($book->price, 0, ',', '.') }}</td>
                        <td class="px-6 py-4 text-sm text-slate-600">{{ $book->stock }}</td>
                        <td class="px-6 py-4">
                            <div class="flex flex-wrap gap-2">
                                <a href="{{ route('admin.books.show', $book) }}" class="inline-flex items-center justify-center px-3 py-2 rounded-xl bg-blue-50 text-blue-700 text-xs font-medium hover:bg-blue-100 transition-colors">Detail</a>
                                <a href="{{ route('admin.books.edit', $book) }}" class="inline-flex items-center justify-center px-3 py-2 rounded-xl bg-amber-50 text-amber-700 text-xs font-medium hover:bg-amber-100 transition-colors">Edit</a>
                                <form action="{{ route('admin.books.destroy', $book) }}" method="POST">
                                    @csrf
                                    @method('DELETE')
                                    <button class="inline-flex items-center justify-center px-3 py-2 rounded-xl bg-red-50 text-red-700 text-xs font-medium hover:bg-red-100 transition-colors" onclick="return confirm('Hapus buku ini?')">Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="px-6 py-10 text-center text-sm text-slate-500">Data buku kosong.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="mt-6">{{ $books->links() }}</div>
@endsection
