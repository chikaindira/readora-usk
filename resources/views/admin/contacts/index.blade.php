@extends('layouts.admin')

@section('title', 'Contact Messages - Admin')

@section('content')
<div class="flex flex-col gap-2 mb-8">
    <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-blue-50 border border-blue-100 text-blue-600 text-xs font-medium w-fit">
        <iconify-icon icon="solar:letter-linear" stroke-width="1.5"></iconify-icon>
        Kotak Pesan
    </div>
    <h1 class="text-3xl sm:text-4xl font-medium text-slate-900 tracking-tight">Contact Messages</h1>
</div>

<div class="rounded-3xl border border-slate-200 bg-white shadow-sm overflow-hidden">
    <div class="overflow-x-auto">
        <table class="min-w-full divide-y divide-slate-100">
            <thead class="bg-slate-50">
                <tr>
                    <th class="px-6 py-4 text-left text-xs font-medium uppercase tracking-widest text-slate-400">Nama</th>
                    <th class="px-6 py-4 text-left text-xs font-medium uppercase tracking-widest text-slate-400">Email</th>
                    <th class="px-6 py-4 text-left text-xs font-medium uppercase tracking-widest text-slate-400">Pesan</th>
                    <th class="px-6 py-4 text-left text-xs font-medium uppercase tracking-widest text-slate-400">Status</th>
                    <th class="px-6 py-4 text-left text-xs font-medium uppercase tracking-widest text-slate-400">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100 bg-white">
                @forelse($contacts as $contact)
                    <tr class="align-top hover:bg-slate-50/70 transition-colors">
                        <td class="px-6 py-4 text-sm font-medium text-slate-900">{{ $contact->name }}</td>
                        <td class="px-6 py-4 text-sm text-slate-600">{{ $contact->email }}</td>
                        <td class="px-6 py-4 text-sm text-slate-600 max-w-xl">{{ $contact->message }}</td>
                        <td class="px-6 py-4 text-sm">
                            @if($contact->is_read)
                                <span class="inline-flex items-center rounded-full bg-green-50 px-3 py-1 text-xs font-medium text-green-700">Dibaca</span>
                            @else
                                <span class="inline-flex items-center rounded-full bg-amber-50 px-3 py-1 text-xs font-medium text-amber-700">Belum</span>
                            @endif
                        </td>
                        <td class="px-6 py-4">
                            @if(!$contact->is_read)
                                <form action="{{ route('admin.contacts.update', $contact) }}" method="POST">
                                    @csrf
                                    @method('PUT')
                                    <button class="inline-flex items-center justify-center px-3 py-2 rounded-xl bg-slate-900 text-white text-xs font-medium hover:bg-slate-800 transition-colors">Tandai Dibaca</button>
                                </form>
                            @else
                                <span class="text-xs text-slate-400">Selesai</span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="px-6 py-10 text-center text-sm text-slate-500">Belum ada pesan.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="mt-6">{{ $contacts->links() }}</div>
@endsection
