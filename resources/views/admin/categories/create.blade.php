@extends('layouts.admin')

@section('title', 'Tambah Kategori - Admin')

@section('content')
<div class="max-w-xl mx-auto">
    <div class="mb-8">
        <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-blue-50 border border-blue-100 text-blue-600 text-xs font-medium w-fit mb-3">
            <iconify-icon icon="solar:add-square-linear" stroke-width="1.5"></iconify-icon>
            Form Kategori Baru
        </div>
        <h1 class="text-3xl sm:text-4xl font-medium text-slate-900 tracking-tight">Tambah Kategori</h1>
    </div>

    <div class="rounded-3xl border border-slate-200 bg-white shadow-sm p-6 sm:p-8">
        <form action="{{ route('admin.categories.store') }}" method="POST" class="space-y-4">
            @csrf
            @if(!empty($returnTo))
                <input type="hidden" name="return_to" value="{{ $returnTo }}">
            @endif
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1.5">Nama Kategori</label>
                <input type="text" name="name" value="{{ old('name') }}" class="block w-full px-4 py-2.5 bg-white border border-slate-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 transition-all shadow-sm" required>
                @error('name')<p class="text-xs text-red-500 mt-1">{{ $message }}</p>@enderror
            </div>
            @if(!empty($returnTo))
                <p class="text-xs text-blue-600">Setelah simpan kategori, kamu akan kembali ke form tambah buku.</p>
            @endif
            <div class="flex items-center justify-end gap-3 pt-2">
                <a href="{{ route('admin.categories.index') }}" class="inline-flex items-center justify-center px-5 py-3 rounded-full border border-slate-200 bg-white text-sm font-medium text-slate-700 hover:bg-slate-50 transition-all shadow-sm">Batal</a>
                <button class="inline-flex items-center justify-center px-5 py-3 rounded-full bg-slate-900 text-white text-sm font-medium hover:bg-slate-800 transition-all shadow-sm">Simpan</button>
            </div>
        </form>
    </div>
</div>
@endsection
