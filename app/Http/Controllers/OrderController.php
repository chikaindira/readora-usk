<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\Order;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class OrderController extends Controller
{
    public function index(Request $request): View
    {
        if (Auth::user()->role === 'admin') {
            $orders = Order::with(['user', 'items.book'])
                ->when($request->filled('search'), function ($query) use ($request) {
                    $searchTerm = preg_replace('/\D+/', '', (string) $request->string('search'));

                    if ($searchTerm !== null && $searchTerm !== '') {
                        $query->where('id', (int) $searchTerm);
                    } else {
                        $query->whereRaw('1 = 0');
                    }
                })
                ->latest()
                ->paginate(10)
                ->withQueryString();

            return view('admin.orders.index', compact('orders'));
        }

        $orders = Order::with('items.book')
            ->where('user_id', Auth::id())
            ->latest()
            ->paginate(10);

        return view('user.orders', compact('orders'));
    }

    public function create(): View|RedirectResponse
    {
        $cartItems = $this->checkoutCartItems();

        if ($cartItems->isEmpty()) {
            return redirect()->route('user.cart.index')->with('error', 'Pilih buku di keranjang terlebih dahulu untuk checkout.');
        }

        $total = $cartItems->sum(fn ($item) => $item->book->price * $item->quantity);

        return view('user.checkout', compact('cartItems', 'total'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'shipping_address' => ['required', 'string', 'min:10'],
        ]);

        $cartItems = $this->checkoutCartItems();

        if ($cartItems->isEmpty()) {
            return redirect()->route('user.cart.index')->with('error', 'Pilih buku di keranjang terlebih dahulu untuk checkout.');
        }

        DB::transaction(function () use ($cartItems, $validated) {
            $total = 0;

            foreach ($cartItems as $item) {
                if ($item->quantity > $item->book->stock) {
                    abort(422, 'Stok tidak mencukupi untuk '.$item->book->title);
                }

                $total += ($item->book->price * $item->quantity);
            }

            $order = Order::create([
                'user_id' => Auth::id(),
                'total_price' => $total,
                'status' => 'pesan',
                'shipping_address' => $validated['shipping_address'],
            ]);

            foreach ($cartItems as $item) {
                $order->items()->create([
                    'book_id' => $item->book_id,
                    'quantity' => $item->quantity,
                    'price' => $item->book->price,
                ]);

                $item->book->decrement('stock', $item->quantity);
            }

            Cart::where('user_id', Auth::id())
                ->whereIn('id', $cartItems->pluck('id'))
                ->delete();
        });

        session()->forget('checkout_cart_ids');

        return redirect()->route('user.orders.index')->with('success', 'Checkout berhasil. Pesanan sedang diproses.');
    }

    private function checkoutCartItems(): Collection
    {
        $selectedCartIds = collect(session('checkout_cart_ids', []))
            ->filter()
            ->unique()
            ->values();

        if ($selectedCartIds->isEmpty()) {
            return collect();
        }

        return Cart::with('book')
            ->where('user_id', Auth::id())
            ->whereIn('id', $selectedCartIds)
            ->get();
    }

    public function show(string $id): RedirectResponse
    {
        if (Auth::user()->role === 'admin') {
            return redirect()->route('admin.orders.index');
        }

        return redirect()->route('user.orders.index');
    }

    public function edit(string $id): RedirectResponse
    {
        return $this->show($id);
    }

    public function update(Request $request, Order $order): RedirectResponse
    {
        if (Auth::user()->role === 'admin') {
            $validated = $request->validate([
                'status' => ['required', 'string'],
            ]);

            $nextStatusMap = [
                'pesan' => 'proses',
                'proses' => 'dikirim',
            ];

            if (! isset($nextStatusMap[$order->status])) {
                return back()->with('error', 'Status pesanan sudah final dan tidak dapat diubah lagi.');
            }

            $expectedNextStatus = $nextStatusMap[$order->status];

            if ($validated['status'] !== $expectedNextStatus) {
                return back()->with('error', 'Transisi status tidak valid. Ikuti alur: pesan -> proses -> dikirim.');
            }

            $order->update(['status' => $validated['status']]);

            return back()->with('success', 'Status pesanan berhasil diperbarui.');
        }

        abort_unless($order->user_id === Auth::id(), 403);

        if ($order->status !== 'dikirim') {
            return back()->with('error', 'Pesanan belum bisa ditandai diterima.');
        }

        $order->update(['status' => 'selesai']);

        return back()->with('success', 'Terima kasih. Pesanan telah selesai.');
    }

    public function destroy(string $id): RedirectResponse
    {
        if (Auth::user()->role === 'admin') {
            return redirect()->route('admin.orders.index');
        }

        return redirect()->route('user.orders.index');
    }
}
