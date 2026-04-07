<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Category;
use App\Models\Contact;
use App\Models\Order;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AdminController extends Controller
{
    public function dashboard(): View
    {
        $stats = [
            'books' => Book::count(),
            'categories' => Category::count(),
            'users' => User::where('role', 'user')->count(),
            'orders' => Order::count(),
            'unreadContacts' => Contact::where('is_read', false)->count(),
        ];

        $latestOrders = Order::with('user')->latest()->limit(5)->get();

        return view('admin.dashboard', compact('stats', 'latestOrders'));
    }

    public function users(Request $request): View
    {
        $users = User::query()
            ->where('role', 'user')
            ->when($request->filled('search'), fn ($query) => $query->where('name', 'like', '%'.$request->string('search').'%'))
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('admin.users.index', compact('users'));
    }

    public function showUser(User $user): View
    {
        abort_unless($user->role === 'user', 404);

        return view('admin.users.show', compact('user'));
    }
}
