@extends('layouts.admin')

@section('title', 'Kategori - Admin')

@section('content')
<div class="flex flex-col sm:flex-row sm:items-end sm:justify-between gap-4 mb-8">
    <div>
        <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-blue-50 border border-blue-100 text-blue-600 text-xs font-medium w-fit mb-3">
            <iconify-icon icon="solar:layers-linear" stroke-width="1.5"></iconify-icon>
            Manajemen Kategori
        </div>
        <h1 class="text-3xl sm:text-4xl font-medium text-slate-900 tracking-tight">Data Kategori</h1>
        <p class="text-slate-500">Kelola kategori yang dipakai untuk filter katalog buku.</p>
    </div>
    <a href="{{ route('admin.categories.create') }}" class="inline-flex items-center justify-center px-5 py-3 rounded-full bg-slate-900 text-white text-sm font-medium hover:bg-slate-800 transition-all shadow-sm">
        + Tambah Kategori
    </a>
</div>

<form method="GET" class="max-w-xl mb-6">
    <div class="flex gap-3">
        <input type="text" name="search" value="{{ request('search') }}" class="block w-full px-4 py-2.5 bg-white border border-slate-200 rounded-xl text-sm placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 transition-all shadow-sm" placeholder="Cari kategori">
        <button class="inline-flex items-center justify-center px-5 py-2.5 rounded-xl bg-blue-600 text-white text-sm font-medium hover:bg-blue-700 transition-all shadow-sm">Cari</button>
    </div>
</form>

<div class="rounded-3xl border border-slate-200 bg-white shadow-sm overflow-hidden">
    <div class="overflow-x-auto">
        <table class="min-w-full divide-y divide-slate-100">
            <thead class="bg-slate-50">
                <tr>
                    <th class="px-6 py-4 text-left text-xs font-medium uppercase tracking-widest text-slate-400">Nama</th>
                    <th class="px-6 py-4 text-left text-xs font-medium uppercase tracking-widest text-slate-400">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100 bg-white">
                @forelse($categories as $category)
                    <tr class="hover:bg-slate-50/70 transition-colors">
                        <td class="px-6 py-4 text-sm font-medium text-slate-900">{{ $category->name }}</td>
                        <td class="px-6 py-4">
                            <div class="flex gap-2">
                                <a href="{{ route('admin.categories.edit', $category) }}" class="inline-flex items-center justify-center px-3 py-2 rounded-xl bg-amber-50 text-amber-700 text-xs font-medium hover:bg-amber-100 transition-colors">Edit</a>
                                <form action="{{ route('admin.categories.destroy', $category) }}" method="POST">
                                    @csrf
                                    @method('DELETE')
                                    <button class="inline-flex items-center justify-center px-3 py-2 rounded-xl bg-red-50 text-red-700 text-xs font-medium hover:bg-red-100 transition-colors" onclick="return confirm('Hapus kategori ini?')">Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="2" class="px-6 py-10 text-center text-sm text-slate-500">Data kosong.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="mt-6">{{ $categories->links() }}</div>
@endsection
