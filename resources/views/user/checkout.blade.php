@extends('layouts.user')

@section('title', 'Checkout - BookStore')

@section('content')
<div class="flex flex-col gap-2 mb-8">
    <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-blue-50 border border-blue-100 text-blue-600 text-xs font-medium w-fit">
        <iconify-icon icon="solar:cart-check-linear" stroke-width="1.5"></iconify-icon>
        Checkout
    </div>
    <h1 class="text-3xl sm:text-4xl font-medium text-slate-900 tracking-tight">Selesaikan Pesanan</h1>
</div>

<div class="grid gap-6 lg:grid-cols-[1.2fr_0.8fr]">
    <div class="rounded-3xl border border-slate-200 bg-white shadow-sm p-6 sm:p-8">
        <form action="{{ route('user.orders.store') }}" method="POST" class="space-y-4">
            @csrf
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1.5">Alamat Pengiriman</label>
                <textarea name="shipping_address" rows="5" class="block w-full px-4 py-2.5 bg-white border border-slate-200 rounded-xl text-sm placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 transition-all shadow-sm" placeholder="Tulis alamat lengkap penerima" required>{{ old('shipping_address') }}</textarea>
                @error('shipping_address')<p class="text-xs text-red-500 mt-1">{{ $message }}</p>@enderror
            </div>
            <button class="inline-flex items-center justify-center px-5 py-3 rounded-full bg-slate-900 text-white text-sm font-medium hover:bg-slate-800 transition-all shadow-sm" type="submit">Buat Pesanan</button>
        </form>
    </div>

    <div class="rounded-3xl border border-slate-200 bg-white shadow-sm p-6 sm:p-8 h-fit">
        <h2 class="text-xl font-medium text-slate-900 mb-4">Ringkasan</h2>
        <ul class="space-y-3 text-sm">
            @foreach($cartItems as $item)
                @php
                    $cover = $item->book->cover_image
                        ? (\Illuminate\Support\Str::startsWith($item->book->cover_image, ['http://', 'https://'])
                            ? $item->book->cover_image
                            : asset('storage/' . $item->book->cover_image))
                        : 'https://images.unsplash.com/photo-1544947950-fa07a98d237f?ixlib=rb-4.0.3&auto=format&fit=crop&w=400&q=80';
                @endphp
                <li class="flex gap-3 border-b border-slate-100 pb-3">
                    <div class="h-14 w-10 rounded-lg overflow-hidden border border-slate-200 bg-slate-50 shrink-0">
                        <img src="{{ $cover }}" alt="{{ $item->book->title }}" class="h-full w-full object-cover">
                    </div>
                    <div class="flex-1 flex justify-between gap-4">
                        <div>
                            <span class="block text-slate-600 leading-tight">{{ $item->book->title }}</span>
                            <span class="text-xs text-slate-400">x {{ $item->quantity }}</span>
                        </div>
                        <span class="font-medium text-slate-900">Rp {{ number_format($item->book->price * $item->quantity, 0, ',', '.') }}</span>
                    </div>
                </li>
            @endforeach
        </ul>
        <div class="mt-5 pt-4 border-t border-slate-100 flex items-center justify-between">
            <p class="text-sm text-slate-500">Total</p>
            <p class="text-lg font-medium text-slate-900">Rp {{ number_format($total, 0, ',', '.') }}</p>
        </div>
    </div>
</div>
@endsection
