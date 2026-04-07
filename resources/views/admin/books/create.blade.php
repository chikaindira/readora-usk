@extends('layouts.admin')

@section('title', 'Tambah Buku - Admin')

@section('content')
@php
    $selectedCategoryId = old('category_id', request('category_id'));
@endphp
<div class="max-w-4xl mx-auto">
    <div class="mb-8">
        <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-blue-50 border border-blue-100 text-blue-600 text-xs font-medium w-fit mb-3">
            <iconify-icon icon="solar:add-book-linear" stroke-width="1.5"></iconify-icon>
            Form Buku Baru
        </div>
        <h1 class="text-3xl sm:text-4xl font-medium text-slate-900 tracking-tight">Tambah Buku</h1>
        <p class="text-slate-500">Masukkan data buku agar langsung tampil di katalog utama.</p>
    </div>

    <div class="rounded-3xl border border-slate-200 bg-white shadow-sm p-6 sm:p-8">
        <form action="{{ route('admin.books.store') }}" method="POST" enctype="multipart/form-data" class="grid gap-4 sm:grid-cols-2">
            @csrf
            <div class="sm:col-span-2">
                <label class="block text-sm font-medium text-slate-700 mb-1.5">Kategori</label>
                <select name="category_id" id="category-select" data-add-category-url="{{ route('admin.categories.create', ['return_to' => route('admin.books.create')]) }}" class="block w-full px-4 py-2.5 bg-white border border-slate-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 transition-all shadow-sm" required>
                    <option value="">Pilih kategori</option>
                    @foreach($categories as $category)
                        <option value="{{ $category->id }}" @selected((string) $selectedCategoryId === (string) $category->id)>{{ $category->name }}</option>
                    @endforeach
                    <option value="__add_new_category__">+ Tambahkan kategori baru</option>
                </select>
                <p class="text-xs text-slate-500 mt-1.5">Jika kategori belum ada, pilih opsi "+ Tambahkan kategori baru".</p>
            </div>
            <div class="sm:col-span-2">
                <label class="block text-sm font-medium text-slate-700 mb-1.5">Judul</label>
                <input type="text" name="title" value="{{ old('title') }}" class="block w-full px-4 py-2.5 bg-white border border-slate-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 transition-all shadow-sm" required>
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1.5">Harga</label>
                <input type="number" name="price" min="0" value="{{ old('price') }}" class="block w-full px-4 py-2.5 bg-white border border-slate-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 transition-all shadow-sm" required>
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1.5">Stok</label>
                <input type="number" name="stock" min="0" value="{{ old('stock') }}" class="block w-full px-4 py-2.5 bg-white border border-slate-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 transition-all shadow-sm" required>
            </div>
            <div class="sm:col-span-2">
                <label class="block text-sm font-medium text-slate-700 mb-1.5">Cover</label>
                <input type="file" name="cover_image" class="block w-full text-sm text-slate-500 file:mr-4 file:rounded-full file:border-0 file:bg-slate-900 file:px-4 file:py-2 file:text-sm file:font-medium file:text-white hover:file:bg-slate-800">
            </div>
            <div class="sm:col-span-2">
                <label class="block text-sm font-medium text-slate-700 mb-1.5">Deskripsi</label>
                <textarea name="description" rows="5" class="block w-full px-4 py-2.5 bg-white border border-slate-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 transition-all shadow-sm">{{ old('description') }}</textarea>
            </div>
            <div class="sm:col-span-2 flex items-center justify-end gap-3 pt-2">
                <a href="{{ route('admin.books.index') }}" class="inline-flex items-center justify-center px-5 py-3 rounded-full border border-slate-200 bg-white text-sm font-medium text-slate-700 hover:bg-slate-50 transition-all shadow-sm">Batal</a>
                <button class="inline-flex items-center justify-center px-5 py-3 rounded-full bg-slate-900 text-white text-sm font-medium hover:bg-slate-800 transition-all shadow-sm">Simpan</button>
            </div>
        </form>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const categorySelect = document.getElementById('category-select');

    if (!categorySelect) {
        return;
    }

    categorySelect.addEventListener('change', function () {
        if (categorySelect.value !== '__add_new_category__') {
            return;
        }

        const addCategoryUrl = categorySelect.dataset.addCategoryUrl;

        if (addCategoryUrl) {
            window.location.href = addCategoryUrl;
        }
    });
});
</script>
@endsection
