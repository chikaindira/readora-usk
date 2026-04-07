<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class CategoryController extends Controller
{
    public function index(Request $request): View
    {
        $categories = Category::query()
            ->when($request->filled('search'), fn ($query) => $query->where('name', 'like', '%'.$request->string('search').'%'))
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('admin.categories.index', compact('categories'));
    }

    public function create(Request $request): View
    {
        $returnTo = $request->string('return_to')->toString();

        if ($returnTo !== '' && ! $this->isSafeAdminReturnToUrl($returnTo)) {
            $returnTo = '';
        }

        return view('admin.categories.create', compact('returnTo'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100', 'unique:categories,name'],
        ]);

        $category = Category::create($validated);

        $returnTo = $request->string('return_to')->toString();

        if ($returnTo !== '' && $this->isSafeAdminReturnToUrl($returnTo)) {
            $separator = str_contains($returnTo, '?') ? '&' : '?';

            return redirect($returnTo.$separator.'category_id='.$category->id)
                ->with('success', 'Kategori berhasil ditambahkan. Lanjutkan tambah buku.');
        }

        return redirect()->route('admin.categories.index')->with('success', 'Kategori berhasil ditambahkan.');
    }

    private function isSafeAdminReturnToUrl(string $url): bool
    {
        return Str::startsWith($url, url('/admin/'));
    }

    public function show(Category $category): RedirectResponse
    {
        return redirect()->route('admin.categories.edit', $category);
    }

    public function edit(Category $category): View
    {
        return view('admin.categories.edit', compact('category'));
    }

    public function update(Request $request, Category $category): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100', 'unique:categories,name,'.$category->id],
        ]);

        $category->update($validated);

        return redirect()->route('admin.categories.index')->with('success', 'Kategori berhasil diperbarui.');
    }

    public function destroy(Category $category): RedirectResponse
    {
        $category->delete();

        return back()->with('success', 'Kategori berhasil dihapus.');
    }
}
