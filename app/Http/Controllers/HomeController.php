<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Category;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function index(Request $request): View|RedirectResponse
    {
        if (Auth::check()) {
            return Auth::user()->role === 'admin'
                ? redirect()->route('admin.dashboard')
                : redirect()->route('user.dashboard');
        }

        $books = $this->bookQuery($request)->paginate(8)->withQueryString();
        $categories = Category::orderBy('name')->get();

        return view('guest.home', compact('books', 'categories'));
    }

    public function about(): View
    {
        return view('guest.about');
    }

    public function userDashboard(Request $request): View
    {
        $books = $this->bookQuery($request)->paginate(8)->withQueryString();
        $categories = Category::orderBy('name')->get();

        return view('user.dashboard', compact('books', 'categories'));
    }

    private function bookQuery(Request $request)
    {
        return Book::query()
            ->with('category')
            ->when($request->filled('search'), function ($query) use ($request) {
                $search = $request->string('search');

                $query->where('title', 'like', "%{$search}%")
                    ->orWhereHas('category', fn ($categoryQuery) => $categoryQuery->where('name', 'like', "%{$search}%"));
            })
            ->when($request->filled('category'), fn ($query) => $query->where('category_id', $request->integer('category')))
            ->orderByDesc('id');
    }
}
