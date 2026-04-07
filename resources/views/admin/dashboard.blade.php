@extends('layouts.admin')

@section('title', 'Dashboard Admin - BookStore')

@section('content')
<div class="flex flex-col gap-2 mb-8">
    <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-blue-50 border border-blue-100 text-blue-600 text-xs font-medium w-fit">
        <iconify-icon icon="solar:chart-linear" stroke-width="1.5"></iconify-icon>
        Ringkasan Sistem
    </div>
    <h1 class="text-3xl sm:text-4xl font-medium text-slate-900 tracking-tight">Dashboard Admin</h1>
    <p class="text-slate-500 max-w-2xl">Semua data utama BookStore dirangkum di sini dengan tampilan yang konsisten seperti landing page.</p>
</div>

<div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-5 mb-8">
    <div class="rounded-3xl border border-slate-200 bg-white p-5 shadow-sm">
        <p class="text-xs uppercase tracking-widest text-slate-400 mb-2">Buku</p>
        <h2 class="text-3xl font-medium text-slate-900">{{ $stats['books'] }}</h2>
    </div>
    <div class="rounded-3xl border border-slate-200 bg-white p-5 shadow-sm">
        <p class="text-xs uppercase tracking-widest text-slate-400 mb-2">Kategori</p>
        <h2 class="text-3xl font-medium text-slate-900">{{ $stats['categories'] }}</h2>
    </div>
    <div class="rounded-3xl border border-slate-200 bg-white p-5 shadow-sm">
        <p class="text-xs uppercase tracking-widest text-slate-400 mb-2">Users</p>
        <h2 class="text-3xl font-medium text-slate-900">{{ $stats['users'] }}</h2>
    </div>
    <div class="rounded-3xl border border-slate-200 bg-white p-5 shadow-sm">
        <p class="text-xs uppercase tracking-widest text-slate-400 mb-2">Pesanan</p>
        <h2 class="text-3xl font-medium text-slate-900">{{ $stats['orders'] }}</h2>
    </div>
    <div class="rounded-3xl border border-slate-200 bg-white p-5 shadow-sm">
        <p class="text-xs uppercase tracking-widest text-slate-400 mb-2">Pesan Belum Dibaca</p>
        <h2 class="text-3xl font-medium text-slate-900">{{ $stats['unreadContacts'] }}</h2>
    </div>
</div>

<div class="rounded-3xl border border-slate-200 bg-white shadow-sm overflow-hidden">
    <div class="px-6 py-5 border-b border-slate-100 flex items-center justify-between gap-4">
        <div>
            <h2 class="text-xl font-medium text-slate-900">Pesanan Terbaru</h2>
            <p class="text-sm text-slate-500">Transaksi terbaru yang masuk ke sistem.</p>
        </div>
        <a href="{{ route('admin.orders.index') }}" class="inline-flex items-center justify-center px-4 py-2 rounded-full bg-slate-900 text-white text-sm font-medium hover:bg-slate-800 transition-all shadow-sm">
            Lihat Semua
        </a>
    </div>
    <div class="overflow-x-auto">
        <table class="min-w-full divide-y divide-slate-100">
            <thead class="bg-slate-50">
                <tr>
                    <th class="px-6 py-4 text-left text-xs font-medium uppercase tracking-widest text-slate-400">ID</th>
                    <th class="px-6 py-4 text-left text-xs font-medium uppercase tracking-widest text-slate-400">User</th>
                    <th class="px-6 py-4 text-left text-xs font-medium uppercase tracking-widest text-slate-400">Status</th>
                    <th class="px-6 py-4 text-left text-xs font-medium uppercase tracking-widest text-slate-400">Total</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100 bg-white">
                @forelse($latestOrders as $order)
                    @php
                        $isNewOrder = $order->status === 'pesan';
                    @endphp
                    <tr class="hover:bg-slate-50/70 transition-colors">
                        <td class="px-6 py-4 text-sm font-medium text-slate-900">#{{ $order->id }}</td>
                        <td class="px-6 py-4 text-sm text-slate-600">{{ $order->user->name }}</td>
                        <td class="px-6 py-4 text-sm">
                            <div class="flex items-center gap-2">
                                <span class="inline-flex items-center rounded-full bg-blue-50 px-3 py-1 text-xs font-medium text-blue-700">{{ $order->status }}</span>
                                @if($isNewOrder)
                                    <span class="inline-flex items-center rounded-full bg-rose-50 px-2.5 py-1 text-[11px] font-medium text-rose-700">Baru</span>
                                @endif
                            </div>
                        </td>
                        <td class="px-6 py-4 text-sm font-medium text-slate-900">Rp {{ number_format($order->total_price, 0, ',', '.') }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="px-6 py-10 text-center text-sm text-slate-500">Belum ada data.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
