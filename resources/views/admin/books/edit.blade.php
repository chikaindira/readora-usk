@extends('layouts.admin')

@section('title', 'Edit Buku - Admin')

@section('content')
<div class="max-w-4xl mx-auto">
    <div class="mb-8">
        <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-blue-50 border border-blue-100 text-blue-600 text-xs font-medium w-fit mb-3">
            <iconify-icon icon="solar:pen-new-square-linear" stroke-width="1.5"></iconify-icon>
            Perbarui Buku
        </div>
        <h1 class="text-3xl sm:text-4xl font-medium text-slate-900 tracking-tight">Edit Buku</h1>
        <p class="text-slate-500">Ubah data buku tanpa mengganggu tampilan katalog yang sudah berjalan.</p>
    </div>

    <div class="rounded-3xl border border-slate-200 bg-white shadow-sm p-6 sm:p-8">
        <form action="{{ route('admin.books.update', $book) }}" method="POST" enctype="multipart/form-data" class="grid gap-4 sm:grid-cols-2">
            @csrf
            @method('PUT')
            <div class="sm:col-span-2">
                <label class="block text-sm font-medium text-slate-700 mb-1.5">Kategori</label>
                <select name="category_id" class="block w-full px-4 py-2.5 bg-white border border-slate-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 transition-all shadow-sm" required>
                    @foreach($categories as $category)
                        <option value="{{ $category->id }}" @selected(old('category_id', $book->category_id) == $category->id)>{{ $category->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="sm:col-span-2">
                <label class="block text-sm font-medium text-slate-700 mb-1.5">Judul</label>
                <input type="text" name="title" value="{{ old('title', $book->title) }}" class="block w-full px-4 py-2.5 bg-white border border-slate-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 transition-all shadow-sm" required>
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1.5">Harga</label>
                <input type="number" name="price" min="0" value="{{ old('price', $book->price) }}" class="block w-full px-4 py-2.5 bg-white border border-slate-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 transition-all shadow-sm" required>
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1.5">Stok</label>
                <input type="number" name="stock" min="0" value="{{ old('stock', $book->stock) }}" class="block w-full px-4 py-2.5 bg-white border border-slate-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 transition-all shadow-sm" required>
            </div>
            <div class="sm:col-span-2">
                <label class="block text-sm font-medium text-slate-700 mb-1.5">Cover Baru (opsional)</label>
                <input type="file" name="cover_image" class="block w-full text-sm text-slate-500 file:mr-4 file:rounded-full file:border-0 file:bg-slate-900 file:px-4 file:py-2 file:text-sm file:font-medium file:text-white hover:file:bg-slate-800">
            </div>
            <div class="sm:col-span-2">
                <label class="block text-sm font-medium text-slate-700 mb-1.5">Deskripsi</label>
                <textarea name="description" rows="5" class="block w-full px-4 py-2.5 bg-white border border-slate-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 transition-all shadow-sm">{{ old('description', $book->description) }}</textarea>
            </div>
            <div class="sm:col-span-2 flex items-center justify-end gap-3 pt-2">
                <a href="{{ route('admin.books.index') }}" class="inline-flex items-center justify-center px-5 py-3 rounded-full border border-slate-200 bg-white text-sm font-medium text-slate-700 hover:bg-slate-50 transition-all shadow-sm">Batal</a>
                <button class="inline-flex items-center justify-center px-5 py-3 rounded-full bg-slate-900 text-white text-sm font-medium hover:bg-slate-800 transition-all shadow-sm">Update</button>
            </div>
        </form>
    </div>
</div>
@endsection
