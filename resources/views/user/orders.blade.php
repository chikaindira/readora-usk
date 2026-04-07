@extends('layouts.user')

@section('title', 'Riwayat Pesanan - BookStore')

@section('content')
<div class="flex flex-col gap-2 mb-8">
    <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-blue-50 border border-blue-100 text-blue-600 text-xs font-medium w-fit">
        <iconify-icon icon="solar:history-linear" stroke-width="1.5"></iconify-icon>
        Riwayat Transaksi
    </div>
    <h1 class="text-3xl sm:text-4xl font-medium text-slate-900 tracking-tight">Riwayat Pesanan</h1>
    <p class="text-slate-500">Pantau status pesananmu dengan ringkas dan jelas.</p>
</div>

<div class="space-y-4" id="order-history-list">
@forelse($orders as $order)
    @php
        $firstItem = $order->items->first();
        $firstBook = $firstItem?->book;
        $itemsCount = $order->items->count();
        $totalQty = $order->items->sum('quantity');
        $otherBooksCount = max($itemsCount - 1, 0);

        $cover = $firstBook?->cover_image
            ? (\Illuminate\Support\Str::startsWith($firstBook->cover_image, ['http://', 'https://'])
                ? $firstBook->cover_image
                : asset('storage/' . $firstBook->cover_image))
            : 'https://images.unsplash.com/photo-1544947950-fa07a98d237f?ixlib=rb-4.0.3&auto=format&fit=crop&w=300&q=80';

        $statusLabel = match ($order->status) {
            'pesan' => 'Pesan',
            'proses' => 'Diproses',
            'dikirim' => 'Dikirim',
            'selesai' => 'Selesai',
            'dibatalkan' => 'Dibatalkan',
            default => ucfirst($order->status),
        };

        $statusClass = match ($order->status) {
            'pesan' => 'bg-slate-100 text-slate-700 border-slate-200',
            'proses' => 'bg-amber-50 text-amber-700 border-amber-200',
            'dikirim' => 'bg-sky-50 text-sky-700 border-sky-200',
            'selesai' => 'bg-emerald-50 text-emerald-700 border-emerald-200',
            'dibatalkan' => 'bg-rose-50 text-rose-700 border-rose-200',
            default => 'bg-slate-100 text-slate-700 border-slate-200',
        };

        $statusStep = match ($order->status) {
            'pesan' => 1,
            'proses' => 2,
            'dikirim' => 3,
            'selesai' => 4,
            default => 0,
        };
    @endphp

    <div class="rounded-3xl border border-slate-200 bg-white shadow-sm p-4 sm:p-5 transition-all duration-200 hover:-translate-y-1 hover:shadow-md">
        <div class="grid gap-4 lg:grid-cols-[80px_1fr_auto] lg:items-center">
            <div class="h-20 w-16 rounded-xl overflow-hidden border border-slate-200 bg-slate-50">
                <img src="{{ $cover }}" alt="{{ $firstBook?->title ?? 'Book cover' }}" class="h-full w-full object-cover">
            </div>

            <div class="min-w-0">
                <p class="text-xs uppercase tracking-widest text-slate-400 mb-1">Order #{{ $order->id }}</p>
                <h2 class="text-base sm:text-lg font-medium text-slate-900 leading-tight truncate">
                    {{ $firstBook?->title ?? 'Pesanan Buku' }}
                    @if($otherBooksCount > 0)
                        <span class="text-slate-500 font-normal">+ {{ $otherBooksCount }} buku lainnya</span>
                    @endif
                </h2>
                <div class="mt-2 flex flex-wrap items-center gap-x-4 gap-y-1 text-sm text-slate-500">
                    <span>{{ $order->created_at->format('d M Y, H:i') }}</span>
                    <span>{{ $totalQty }} item</span>
                </div>
                <div class="mt-3 flex items-center gap-2 text-[11px]">
                    <span class="px-2 py-1 rounded-full {{ $statusStep >= 1 ? 'bg-slate-800 text-white' : 'bg-slate-100 text-slate-500' }}">Pesan</span>
                    <span class="h-px w-4 bg-slate-300"></span>
                    <span class="px-2 py-1 rounded-full {{ $statusStep >= 2 ? 'bg-amber-500 text-white' : 'bg-slate-100 text-slate-500' }}">Proses</span>
                    <span class="h-px w-4 bg-slate-300"></span>
                    <span class="px-2 py-1 rounded-full {{ $statusStep >= 3 ? 'bg-sky-500 text-white' : 'bg-slate-100 text-slate-500' }}">Dikirim</span>
                    <span class="h-px w-4 bg-slate-300"></span>
                    <span class="px-2 py-1 rounded-full {{ $statusStep >= 4 ? 'bg-emerald-500 text-white' : 'bg-slate-100 text-slate-500' }}">Selesai</span>
                </div>
            </div>

            <div class="flex flex-col sm:items-end gap-2">
                <p class="text-lg font-semibold text-slate-900">Rp {{ number_format($order->total_price, 0, ',', '.') }}</p>
                <span class="inline-flex items-center rounded-full border px-3 py-1 text-xs font-medium {{ $statusClass }}">{{ $statusLabel }}</span>
                <button
                    type="button"
                    class="inline-flex items-center justify-center px-3 py-2 rounded-xl bg-slate-900 text-white text-xs font-medium hover:bg-slate-800 transition-colors"
                    data-order-detail-toggle="order-detail-{{ $order->id }}"
                >Detail</button>
            </div>
        </div>

        <div id="order-detail-{{ $order->id }}" class="hidden mt-4 pt-4 border-t border-slate-100">
            <ul class="space-y-2 text-sm text-slate-600">
                @foreach($order->items as $item)
                    <li class="flex items-center justify-between gap-4 rounded-xl bg-slate-50 px-3 py-2">
                        <span class="truncate">{{ $item->book->title }}</span>
                        <span class="font-medium text-slate-900">x {{ $item->quantity }}</span>
                    </li>
                @endforeach
            </ul>
            <p class="text-sm text-slate-600 mt-3"><span class="font-medium text-slate-900">Alamat:</span> {{ $order->shipping_address }}</p>

            @if($order->status === 'dikirim')
                <form action="{{ route('user.orders.update', $order) }}" method="POST" class="mt-4">
                    @csrf
                    @method('PUT')
                    <button class="inline-flex items-center justify-center px-4 py-2.5 rounded-full bg-green-600 text-white text-sm font-medium hover:bg-green-700 transition-all shadow-sm" type="submit">Pesanan Diterima</button>
                </form>
            @endif
        </div>
    </div>
@empty
    <div class="rounded-3xl border border-slate-200 bg-white p-10 text-center shadow-sm">
        <div class="mx-auto mb-4 h-14 w-14 rounded-2xl bg-slate-100 text-slate-500 flex items-center justify-center">
            <iconify-icon icon="solar:cart-check-linear" class="text-2xl"></iconify-icon>
        </div>
        <p class="text-base font-medium text-slate-900">Belum ada pesanan</p>
        <p class="text-sm text-slate-500 mt-1">Yuk pilih buku favoritmu dulu, nanti riwayat pesanan akan tampil di sini.</p>
        <a href="{{ route('user.dashboard') }}" class="inline-flex items-center justify-center mt-5 px-4 py-2.5 rounded-full bg-slate-900 text-white text-sm font-medium hover:bg-slate-800 transition-all shadow-sm">Belanja Sekarang</a>
    </div>
@endforelse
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
            button.textContent = target.classList.contains('hidden') ? 'Detail' : 'Tutup Detail';
        });
    });
});
</script>
@endsection
