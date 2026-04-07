<?php

namespace App\Http\Controllers;

use App\Models\Contact;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ContactController extends Controller
{
    public function index(): View
    {
        $contacts = Contact::latest()->paginate(10);

        return view('admin.contacts.index', compact('contacts'));
    }

    public function create(): RedirectResponse
    {
        return redirect('/');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:100'],
            'message' => ['required', 'string', 'min:10'],
        ]);

        Contact::create($validated);

        return back()->with('success', 'Pesan Anda sudah dikirim ke admin.');
    }

    public function show(string $id): RedirectResponse
    {
        return redirect()->route('admin.contacts.index');
    }

    public function edit(string $id): RedirectResponse
    {
        return redirect()->route('admin.contacts.index');
    }

    public function update(Request $request, Contact $contact): RedirectResponse
    {
        $contact->update(['is_read' => true]);

        return back()->with('success', 'Pesan ditandai sudah dibaca.');
    }

    public function destroy(string $id): RedirectResponse
    {
        return redirect()->route('admin.contacts.index');
    }
}
