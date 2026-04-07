<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin - Readora')</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://code.iconify.design/iconify-icon/1.0.7/iconify-icon.min.js"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; }
    </style>
</head>
<body class="bg-slate-50 text-slate-600 antialiased selection:bg-blue-100 selection:text-blue-900 min-h-screen">
    @php
        $unreadUserChats = \App\Models\ChatMessage::where('sender_role', 'user')
            ->where('is_read', false)
            ->count();
    @endphp
    <div class="relative min-h-screen lg:grid lg:grid-cols-[280px_1fr]">
        <div id="sidebarBackdrop" class="fixed inset-0 z-30 bg-slate-900/40 opacity-0 pointer-events-none transition-opacity lg:hidden"></div>

        <aside id="adminSidebar" class="fixed inset-y-0 left-0 z-40 w-72 -translate-x-full border-r border-slate-200 bg-white/95 backdrop-blur-xl transition-transform duration-300 lg:translate-x-0 lg:sticky lg:top-0 lg:h-screen">
            <div class="h-full flex flex-col">
                <div class="px-6 py-6 border-b border-slate-100">
                    <a href="{{ route('admin.dashboard') }}" class="text-2xl font-medium tracking-tighter text-slate-900">Readora Admin</a>
                    <p class="mt-2 text-sm text-slate-500">Control center untuk semua data toko buku.</p>
                </div>

                <nav class="flex-1 p-4 space-y-2 overflow-y-auto">
                    <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3 px-4 py-3 rounded-2xl text-sm font-medium transition-all {{ request()->routeIs('admin.dashboard') ? 'bg-blue-50 text-blue-700 border border-blue-100' : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900' }}">
                        <iconify-icon icon="solar:home-2-linear" class="text-lg"></iconify-icon>
                        Dashboard
                    </a>
                    <a href="{{ route('admin.categories.index') }}" class="flex items-center gap-3 px-4 py-3 rounded-2xl text-sm font-medium transition-all {{ request()->routeIs('admin.categories.*') ? 'bg-blue-50 text-blue-700 border border-blue-100' : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900' }}">
                        <iconify-icon icon="solar:layers-linear" class="text-lg"></iconify-icon>
                        Kategori
                    </a>
                    <a href="{{ route('admin.books.index') }}" class="flex items-center gap-3 px-4 py-3 rounded-2xl text-sm font-medium transition-all {{ request()->routeIs('admin.books.*') ? 'bg-blue-50 text-blue-700 border border-blue-100' : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900' }}">
                        <iconify-icon icon="solar:notebook-linear" class="text-lg"></iconify-icon>
                        Buku
                    </a>
                    <a href="{{ route('admin.users.index') }}" class="flex items-center gap-3 px-4 py-3 rounded-2xl text-sm font-medium transition-all {{ request()->routeIs('admin.users.*') ? 'bg-blue-50 text-blue-700 border border-blue-100' : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900' }}">
                        <iconify-icon icon="solar:users-group-rounded-linear" class="text-lg"></iconify-icon>
                        Users
                    </a>
                    <a href="{{ route('admin.orders.index') }}" class="flex items-center gap-3 px-4 py-3 rounded-2xl text-sm font-medium transition-all {{ request()->routeIs('admin.orders.*') ? 'bg-blue-50 text-blue-700 border border-blue-100' : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900' }}">
                        <iconify-icon icon="solar:cart-check-linear" class="text-lg"></iconify-icon>
                        Pesanan
                    </a>
                    <a href="{{ route('admin.contacts.index') }}" class="flex items-center gap-3 px-4 py-3 rounded-2xl text-sm font-medium transition-all {{ request()->routeIs('admin.contacts.*') ? 'bg-blue-50 text-blue-700 border border-blue-100' : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900' }}">
                        <iconify-icon icon="solar:letter-linear" class="text-lg"></iconify-icon>
                        Contacts
                    </a>
                    <a href="{{ route('admin.chat.index') }}" class="flex items-center gap-3 px-4 py-3 rounded-2xl text-sm font-medium transition-all {{ request()->routeIs('admin.chat.*') ? 'bg-blue-50 text-blue-700 border border-blue-100' : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900' }}">
                        <iconify-icon icon="solar:chat-round-dots-linear" class="text-lg"></iconify-icon>
                        Chat
                        @if($unreadUserChats > 0)
                            <span class="ml-auto inline-flex items-center justify-center min-w-5 h-5 px-1 rounded-full bg-rose-500 text-white text-[11px] font-medium">{{ $unreadUserChats }}</span>
                        @endif
                    </a>
                </nav>

                <div class="p-4 border-t border-slate-100 space-y-2">
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="inline-flex w-full items-center justify-center px-4 py-2.5 rounded-full bg-slate-900 text-white text-sm font-medium hover:bg-slate-800 transition-all shadow-sm">
                            Logout
                        </button>
                    </form>
                </div>
            </div>
        </aside>

        <main class="relative overflow-hidden">
            <div class="sticky top-0 z-20 border-b border-slate-200/60 bg-white/80 backdrop-blur-xl lg:hidden">
                <div class="px-4 sm:px-6 h-16 flex items-center justify-between">
                    <button id="openSidebarBtn" type="button" class="inline-flex items-center justify-center p-2 rounded-xl border border-slate-200 bg-white text-slate-600">
                        <iconify-icon icon="solar:hamburger-menu-linear" class="text-xl"></iconify-icon>
                    </button>
                    <a href="{{ route('admin.dashboard') }}" class="text-lg font-medium tracking-tighter text-slate-900">Readora Admin</a>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="inline-flex items-center justify-center px-3 py-2 rounded-full bg-slate-900 text-white text-xs font-medium">Logout</button>
                    </form>
                </div>
            </div>

            <div class="absolute top-6 left-1/2 -translate-x-1/2 w-80 h-80 bg-blue-100 rounded-full blur-3xl opacity-50 -z-10"></div>
            <div class="absolute bottom-0 right-0 w-72 h-72 bg-slate-200 rounded-full blur-3xl opacity-50 -z-10"></div>

            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 sm:py-12">
            @if(session('success'))
                <div data-flash-message class="mb-6 rounded-xl border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-700 transition-opacity duration-300">
                    {{ session('success') }}
                </div>
            @endif
            @if(session('error'))
                <div data-flash-message class="mb-6 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700 transition-opacity duration-300">
                    {{ session('error') }}
                </div>
            @endif

            @yield('content')
        </div>
        </main>
    </div>

    <script>
        const sidebar = document.getElementById('adminSidebar');
        const backdrop = document.getElementById('sidebarBackdrop');
        const openBtn = document.getElementById('openSidebarBtn');

        const openSidebar = () => {
            sidebar.classList.remove('-translate-x-full');
            backdrop.classList.remove('opacity-0', 'pointer-events-none');
        };

        const closeSidebar = () => {
            sidebar.classList.add('-translate-x-full');
            backdrop.classList.add('opacity-0', 'pointer-events-none');
        };

        if (openBtn) {
            openBtn.addEventListener('click', openSidebar);
        }

        if (backdrop) {
            backdrop.addEventListener('click', closeSidebar);
        }

        document.querySelectorAll('[data-flash-message]').forEach(function (element) {
            window.setTimeout(function () {
                element.classList.add('opacity-0');
                window.setTimeout(function () {
                    element.remove();
                }, 300);
            }, 2600);
        });
    </script>
</body>
</html>
