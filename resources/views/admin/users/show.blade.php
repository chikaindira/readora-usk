@extends('layouts.admin')

@section('title', 'Detail User - Admin')

@section('content')
<div class="max-w-4xl mx-auto">
    <div class="flex flex-col sm:flex-row sm:items-end sm:justify-between gap-4 mb-8">
        <div>
            <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-blue-50 border border-blue-100 text-blue-600 text-xs font-medium w-fit mb-3">
                <iconify-icon icon="solar:user-id-linear" stroke-width="1.5"></iconify-icon>
                Detail User
            </div>
            <h1 class="text-3xl sm:text-4xl font-medium text-slate-900 tracking-tight">{{ $user->name }}</h1>
            <p class="text-slate-500">Informasi lengkap user yang terdaftar di sistem.</p>
        </div>
        <a href="{{ route('admin.users.index') }}" class="inline-flex items-center justify-center px-5 py-3 rounded-full border border-slate-200 bg-white text-sm font-medium text-slate-700 hover:bg-slate-50 transition-all shadow-sm">Kembali</a>
    </div>

    <div class="rounded-3xl border border-slate-200 bg-white shadow-sm p-6 sm:p-8">
        <div class="grid gap-4 sm:grid-cols-2">
            <div class="rounded-2xl border border-slate-200 bg-slate-50 p-4">
                <p class="text-xs uppercase tracking-widest text-slate-400 mb-1">Nama</p>
                <p class="text-sm font-medium text-slate-900">{{ $user->name }}</p>
            </div>
            <div class="rounded-2xl border border-slate-200 bg-slate-50 p-4">
                <p class="text-xs uppercase tracking-widest text-slate-400 mb-1">Email</p>
                <p class="text-sm font-medium text-slate-900">{{ $user->email }}</p>
            </div>
            <div class="rounded-2xl border border-slate-200 bg-slate-50 p-4 sm:col-span-2">
                <p class="text-xs uppercase tracking-widest text-slate-400 mb-1">No. Telp</p>
                <p class="text-sm font-medium text-slate-900">{{ $user->phone ?: '-' }}</p>
            </div>
        </div>
    </div>
</div>
@endsection
