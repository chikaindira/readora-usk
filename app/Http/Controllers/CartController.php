<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Cart;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class CartController extends Controller
{
    public function index(): View
    {
        $cartItems = Cart::with('book.category')
            ->where('user_id', Auth::id())
            ->latest()
            ->get();

        $total = $cartItems->sum(fn ($item) => $item->book->price * $item->quantity);

        return view('user.cart', compact('cartItems', 'total'));
    }

    public function checkoutSelected(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'cart_ids' => ['required', 'array', 'min:1'],
            'cart_ids.*' => ['integer'],
        ]);

        $selectedCartIds = Cart::where('user_id', Auth::id())
            ->whereIn('id', $validated['cart_ids'])
            ->pluck('id')
            ->all();

        if (count($selectedCartIds) !== count(array_unique($validated['cart_ids']))) {
            return back()->with('error', 'Beberapa item tidak valid atau sudah tidak ada di keranjang.');
        }

        session(['checkout_cart_ids' => $selectedCartIds]);

        return redirect()->route('user.orders.create');
    }

    public function create(): RedirectResponse
    {
        return redirect()->route('user.cart.index');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'book_id' => ['required', 'exists:books,id'],
            'quantity' => ['required', 'integer', 'min:1'],
        ]);

        $book = Book::findOrFail($validated['book_id']);
        $existing = Cart::where('user_id', Auth::id())
            ->where('book_id', $book->id)
            ->first();

        $newQuantity = ($existing?->quantity ?? 0) + $validated['quantity'];

        if ($newQuantity > $book->stock) {
            return back()->with('error', 'Jumlah melebihi stok yang tersedia.');
        }

        Cart::updateOrCreate(
            ['user_id' => Auth::id(), 'book_id' => $book->id],
            ['quantity' => $newQuantity],
        );

        return back()->with('success', 'Buku ditambahkan ke keranjang.');
    }

    public function show(string $id): RedirectResponse
    {
        return redirect()->route('user.cart.index');
    }

    public function edit(string $id): RedirectResponse
    {
        return redirect()->route('user.cart.index');
    }

    public function update(Request $request, Cart $cart): RedirectResponse
    {
        abort_unless($cart->user_id === Auth::id(), 403);

        $validated = $request->validate([
            'quantity' => ['required', 'integer', 'min:1'],
        ]);

        if ($validated['quantity'] > $cart->book->stock) {
            return back()->with('error', 'Jumlah melebihi stok yang tersedia.');
        }

        $cart->update(['quantity' => $validated['quantity']]);

        return back()->with('success', 'Keranjang berhasil diperbarui.');
    }

    public function destroy(Cart $cart): RedirectResponse
    {
        abort_unless($cart->user_id === Auth::id(), 403);

        $cart->delete();

        return back()->with('success', 'Item keranjang dihapus.');
    }

    public function guestAddToCart(): RedirectResponse
    {
        return redirect('/login')->with('warning', 'Silakan login terlebih dahulu untuk menambahkan ke keranjang.');
    }
}
