@extends('layouts.admin')

@section('title', 'Kelola Pesanan - Admin')

@section('content')
<div class="flex flex-col sm:flex-row sm:items-end sm:justify-between gap-4 mb-8">
    <div>
        <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-blue-50 border border-blue-100 text-blue-600 text-xs font-medium w-fit mb-3">
            <iconify-icon icon="solar:cart-check-linear" stroke-width="1.5"></iconify-icon>
            Manajemen Pesanan
        </div>
        <h1 class="text-3xl sm:text-4xl font-medium text-slate-900 tracking-tight">Kelola Pesanan</h1>
        <p class="text-slate-500">Cari berdasarkan nomor order agar data cepat ditemukan.</p>
    </div>

    <form method="GET" class="w-full sm:w-auto max-w-xl">
        <div class="flex gap-3">
            <input
                type="text"
                name="search"
                value="{{ request('search') }}"
                class="block w-full min-w-[260px] px-4 py-2.5 bg-white border border-slate-200 rounded-xl text-sm placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 transition-all shadow-sm"
                placeholder="Cari no order, contoh: 3 atau Order #3"
            >
            <button class="inline-flex items-center justify-center px-5 py-2.5 rounded-xl bg-blue-600 text-white text-sm font-medium hover:bg-blue-700 transition-all shadow-sm">Cari</button>
        </div>
    </form>
</div>

<div class="rounded-3xl border border-slate-200 bg-white shadow-sm overflow-hidden">
    <div class="overflow-x-auto">
        <table class="min-w-full divide-y divide-slate-100">
            <thead class="bg-slate-50">
                <tr>
                    <th class="px-6 py-4 text-left text-xs font-medium uppercase tracking-widest text-slate-400">Order</th>
                    <th class="px-6 py-4 text-left text-xs font-medium uppercase tracking-widest text-slate-400">User</th>
                    <th class="px-6 py-4 text-left text-xs font-medium uppercase tracking-widest text-slate-400">Ringkasan Buku</th>
                    <th class="px-6 py-4 text-left text-xs font-medium uppercase tracking-widest text-slate-400">Total Item</th>
                    <th class="px-6 py-4 text-left text-xs font-medium uppercase tracking-widest text-slate-400">Total</th>
                    <th class="px-6 py-4 text-left text-xs font-medium uppercase tracking-widest text-slate-400">Status</th>
                    <th class="px-6 py-4 text-left text-xs font-medium uppercase tracking-widest text-slate-400">Dibuat</th>
                    <th class="px-6 py-4 text-left text-xs font-medium uppercase tracking-widest text-slate-400">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100 bg-white">
                @forelse($orders as $order)
                    @php
                        $nextStatusMap = [
                            'pesan' => 'proses',
                            'proses' => 'dikirim',
                        ];

                        $nextStatus = $nextStatusMap[$order->status] ?? null;
                        $isFinalStatus = in_array($order->status, ['dikirim', 'selesai']);
                        $statusClass = match ($order->status) {
                            'pesan' => 'bg-slate-100 text-slate-700 border-slate-200',
                            'proses' => 'bg-amber-50 text-amber-700 border-amber-200',
                            'dikirim' => 'bg-sky-50 text-sky-700 border-sky-200',
                            'selesai' => 'bg-emerald-50 text-emerald-700 border-emerald-200',
                            default => 'bg-slate-100 text-slate-700 border-slate-200',
                        };

                        $firstItem = $order->items->first();
                        $otherItemCount = max($order->items->count() - 1, 0);
                        $totalQty = $order->items->sum('quantity');
                    @endphp
                    <tr class="hover:bg-slate-50/70 transition-colors align-top">
                        <td class="px-6 py-4 text-sm font-medium text-slate-900">Order #{{ $order->id }}</td>
                        <td class="px-6 py-4 text-sm text-slate-600">
                            <p class="font-medium text-slate-900">{{ $order->user->name }}</p>
                            <p>{{ $order->user->email }}</p>
                        </td>
                        <td class="px-6 py-4 text-sm text-slate-600">
                            <p class="font-medium text-slate-900">{{ $firstItem ? ($firstItem->book?->title ?? 'Buku ini telah dihapus') : 'Tidak ada item' }}</p>
                            @if($otherItemCount > 0)
                                <p class="text-xs text-slate-500">+ {{ $otherItemCount }} buku lainnya</p>
                            @endif
                        </td>
                        <td class="px-6 py-4 text-sm font-medium text-slate-900">{{ $totalQty }}</td>
                        <td class="px-6 py-4 text-sm font-medium text-slate-900">Rp {{ number_format($order->total_price, 0, ',', '.') }}</td>
                        <td class="px-6 py-4 text-sm">
                            <span class="inline-flex items-center rounded-full border px-3 py-1 text-xs font-medium {{ $statusClass }}">{{ ucfirst($order->status) }}</span>
                        </td>
                        <td class="px-6 py-4 text-sm text-slate-600">{{ $order->created_at->format('d M Y H:i') }}</td>
                        <td class="px-6 py-4">
                            <div class="flex flex-wrap gap-2">
                                <button type="button" data-order-detail-toggle="order-detail-{{ $order->id }}" class="inline-flex items-center justify-center px-3 py-2 rounded-xl bg-blue-50 text-blue-700 text-xs font-medium hover:bg-blue-100 transition-colors">Detail</button>
                                @if($isFinalStatus)
                                    <span class="inline-flex items-center justify-center px-3 py-2 rounded-xl bg-slate-100 text-slate-500 text-xs font-medium">Final</span>
                                @else
                                    <form action="{{ route('admin.orders.update', $order) }}" method="POST">
                                        @csrf
                                        @method('PUT')
                                        <input type="hidden" name="status" value="{{ $nextStatus }}">
                                        <button class="inline-flex items-center justify-center px-3 py-2 rounded-xl bg-slate-900 text-white text-xs font-medium hover:bg-slate-800 transition-colors">Lanjut ke {{ ucfirst($nextStatus) }}</button>
                                    </form>
                                @endif
                            </div>
                        </td>
                    </tr>
                    <tr id="order-detail-{{ $order->id }}" class="hidden bg-slate-50/70">
                        <td colspan="8" class="px-6 py-4">
                            <div class="grid gap-4 lg:grid-cols-[1.2fr_0.8fr]">
                                <div class="rounded-2xl border border-slate-200 bg-white p-4">
                                    <p class="text-xs uppercase tracking-widest text-slate-400 mb-3">Daftar Buku</p>
                                    @if($order->items->isEmpty())
                                        <p class="text-sm text-slate-500">Item pesanan kosong.</p>
                                    @else
                                        <ul class="space-y-2 text-sm text-slate-600">
                                            @foreach($order->items as $item)
                                                <li class="flex items-center justify-between gap-4 border-b border-slate-100 pb-2 last:border-0 last:pb-0">
                                                    <span>{{ $item->book?->title ?? 'Buku ini telah dihapus' }}</span>
                                                    <span class="font-medium text-slate-900">x {{ $item->quantity }}</span>
                                                </li>
                                            @endforeach
                                        </ul>
                                    @endif
                                </div>
                                <div class="rounded-2xl border border-slate-200 bg-white p-4">
                                    <p class="text-xs uppercase tracking-widest text-slate-400 mb-2">Alamat Pengiriman</p>
                                    <p class="text-sm text-slate-700">{{ $order->shipping_address }}</p>
                                </div>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="px-6 py-10 text-center text-sm text-slate-500">Data pesanan tidak ditemukan.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="mt-6">{{ $orders->links() }}</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const toggles = document.querySelectorAll('[data-order-detail-toggle]');

    toggles.forEach(function (button) {
        button.addEventListener('click', function () {
            const targetId = button.getAttribute('data-order-detail-toggle');
            const target = document.getElementById(targetId);

            if (!target) {
                return;
            }

            target.classList.toggle('hidden');
            button.textContent = target.classList.contains('hidden') ? 'Detail' : 'Tutup';
        });
    });
});
</script>
@endsection
