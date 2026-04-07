@extends('layouts.user')

@section('title', 'Keranjang - BookStore')

@section('content')
<div class="flex flex-col gap-2 mb-8">
    <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-blue-50 border border-blue-100 text-blue-600 text-xs font-medium w-fit">
        <iconify-icon icon="solar:cart-large-2-linear" stroke-width="1.5"></iconify-icon>
        Keranjang Belanja
    </div>
    <h1 class="text-3xl sm:text-4xl font-medium text-slate-900 tracking-tight">Keranjang Kamu</h1>
</div>

<div class="rounded-3xl border border-slate-200 bg-white shadow-sm overflow-hidden">
    <div class="overflow-x-auto">
        <table class="min-w-full divide-y divide-slate-100">
            <thead class="bg-slate-50">
                <tr>
                    <th class="px-6 py-4 text-left text-xs font-medium uppercase tracking-widest text-slate-400">
                        <label class="inline-flex items-center gap-2 cursor-pointer select-none">
                            <input
                                type="checkbox"
                                class="h-4 w-4 rounded border-slate-300 text-slate-900 focus:ring-slate-400"
                                data-select-all-checkbox
                            >
                            <span>Pilih Semua</span>
                        </label>
                    </th>
                    <th class="px-6 py-4 text-left text-xs font-medium uppercase tracking-widest text-slate-400">Buku</th>
                    <th class="px-6 py-4 text-left text-xs font-medium uppercase tracking-widest text-slate-400">Harga</th>
                    <th class="px-6 py-4 text-left text-xs font-medium uppercase tracking-widest text-slate-400">Jumlah</th>
                    <th class="px-6 py-4 text-left text-xs font-medium uppercase tracking-widest text-slate-400">Subtotal</th>
                    <th class="px-6 py-4 text-left text-xs font-medium uppercase tracking-widest text-slate-400">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100 bg-white">
            @forelse($cartItems as $item)
                @php
                    $cover = $item->book->cover_image
                        ? (\Illuminate\Support\Str::startsWith($item->book->cover_image, ['http://', 'https://'])
                            ? $item->book->cover_image
                            : asset('storage/' . $item->book->cover_image))
                        : 'https://images.unsplash.com/photo-1544947950-fa07a98d237f?ixlib=rb-4.0.3&auto=format&fit=crop&w=400&q=80';
                @endphp
                <tr class="hover:bg-slate-50/70 transition-colors align-top">
                    <td class="px-6 py-4">
                        <input
                            type="checkbox"
                            name="cart_ids[]"
                            value="{{ $item->id }}"
                            form="checkout-selected-form"
                            class="h-4 w-4 rounded border-slate-300 text-slate-900 focus:ring-slate-400"
                            data-cart-checkbox
                            data-price="{{ $item->book->price }}"
                            data-quantity="{{ $item->quantity }}"
                        >
                    </td>
                    <td class="px-6 py-4">
                        <div class="flex items-center gap-3">
                            <div class="h-16 w-12 rounded-lg overflow-hidden border border-slate-200 bg-slate-50 shrink-0">
                                <img src="{{ $cover }}" class="h-full w-full object-cover" alt="{{ $item->book->title }}">
                            </div>
                            <div>
                                <p class="text-sm font-medium text-slate-900 leading-tight">{{ $item->book->title }}</p>
                                <p class="text-xs text-slate-500">{{ $item->book->category->name ?? '-' }}</p>
                            </div>
                        </div>
                    </td>
                    <td class="px-6 py-4 text-sm text-slate-600">Rp {{ number_format($item->book->price, 0, ',', '.') }}</td>
                    <td class="px-6 py-4">
                        <form action="{{ route('user.cart.update', $item) }}" method="POST" class="flex gap-2 max-w-[220px]">
                            @csrf
                            @method('PUT')
                            <input type="number" name="quantity" min="1" max="{{ $item->book->stock }}" value="{{ $item->quantity }}" class="block w-full px-3 py-2 border border-slate-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500">
                            <button class="inline-flex items-center justify-center px-3 py-2 rounded-xl bg-amber-50 text-amber-700 text-xs font-medium hover:bg-amber-100 transition-colors">Update</button>
                        </form>
                    </td>
                    <td class="px-6 py-4 text-sm font-medium text-slate-900">Rp {{ number_format($item->book->price * $item->quantity, 0, ',', '.') }}</td>
                    <td class="px-6 py-4">
                        <form action="{{ route('user.cart.destroy', $item) }}" method="POST">
                            @csrf
                            @method('DELETE')
                            <button class="inline-flex items-center justify-center px-3 py-2 rounded-xl bg-red-50 text-red-700 text-xs font-medium hover:bg-red-100 transition-colors" type="submit">Hapus</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="px-6 py-10 text-center text-sm text-slate-500">Keranjang kosong.</td>
                </tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="mt-6 rounded-3xl border border-slate-200 bg-white p-6 shadow-sm flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
    <div>
        <h2 class="text-lg font-medium text-slate-900">Total terpilih: <span data-selected-total>Rp 0</span></h2>
        <p class="text-sm text-slate-500 mt-1"><span data-selected-count>0</span> buku dipilih untuk checkout.</p>
        <p class="text-xs text-emerald-600 mt-1 hidden" data-all-selected-note>Semua item di keranjang sudah dipilih.</p>
    </div>
    <form action="{{ route('user.cart.checkout') }}" method="POST" id="checkout-selected-form">
        @csrf
        <button
            class="inline-flex items-center justify-center px-5 py-3 rounded-full bg-slate-900 text-white text-sm font-medium hover:bg-slate-800 transition-all shadow-sm disabled:opacity-50 disabled:cursor-not-allowed"
            type="submit"
            data-checkout-button
            disabled
        >Lanjut Checkout Terpilih</button>
    </form>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const checkboxes = Array.from(document.querySelectorAll('[data-cart-checkbox]'));
    const selectAllCheckbox = document.querySelector('[data-select-all-checkbox]');
    const totalTarget = document.querySelector('[data-selected-total]');
    const countTarget = document.querySelector('[data-selected-count]');
    const allSelectedNote = document.querySelector('[data-all-selected-note]');
    const button = document.querySelector('[data-checkout-button]');
    const currencyFormatter = new Intl.NumberFormat('id-ID');

    const updateSummary = function () {
        const selectedItems = checkboxes.filter(function (checkbox) {
            return checkbox.checked;
        });

        if (selectAllCheckbox) {
            selectAllCheckbox.checked = checkboxes.length > 0 && selectedItems.length === checkboxes.length;
            selectAllCheckbox.indeterminate = selectedItems.length > 0 && selectedItems.length < checkboxes.length;
        }

        const total = selectedItems.reduce(function (sum, checkbox) {
            return sum + (Number(checkbox.dataset.price) * Number(checkbox.dataset.quantity));
        }, 0);

        totalTarget.textContent = 'Rp ' + currencyFormatter.format(total);
        countTarget.textContent = selectedItems.length.toString();
        button.disabled = selectedItems.length === 0;

        if (allSelectedNote) {
            const isAllSelected = checkboxes.length > 0 && selectedItems.length === checkboxes.length;
            allSelectedNote.classList.toggle('hidden', !isAllSelected);
        }
    };

    checkboxes.forEach(function (checkbox) {
        checkbox.addEventListener('change', updateSummary);
    });

    if (selectAllCheckbox) {
        selectAllCheckbox.addEventListener('change', function () {
            checkboxes.forEach(function (checkbox) {
                checkbox.checked = selectAllCheckbox.checked;
            });

            updateSummary();
        });
    }

    updateSummary();
});
</script>
@endsection
