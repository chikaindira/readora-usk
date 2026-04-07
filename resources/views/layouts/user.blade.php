<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'User - Readora')</title>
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
        $unreadAdminChats = \App\Models\ChatMessage::where('user_id', Auth::id())
            ->where('sender_role', 'admin')
            ->where('is_read', false)
            ->count();
    @endphp
    <nav class="sticky top-0 z-50 bg-white/80 backdrop-blur-xl border-b border-slate-200/60">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-16 gap-4">
                <div class="flex items-center gap-8">
                    <a href="{{ route('user.dashboard') }}" class="text-xl font-medium tracking-tighter text-slate-900">Readora User</a>
                    <div class="hidden md:flex items-center gap-6">
                        <a href="{{ route('user.dashboard') }}" class="text-sm font-medium transition-colors {{ request()->routeIs('user.dashboard') ? 'text-slate-900' : 'text-slate-500 hover:text-slate-900' }}">Dashboard</a>
                        <a href="{{ route('user.cart.index') }}" class="text-sm font-medium transition-colors {{ request()->routeIs('user.cart.*') ? 'text-slate-900' : 'text-slate-500 hover:text-slate-900' }}">Cart</a>
                        <a href="{{ route('user.orders.index') }}" class="text-sm font-medium transition-colors {{ request()->routeIs('user.orders.*') ? 'text-slate-900' : 'text-slate-500 hover:text-slate-900' }}">Orders</a>
                        <a href="{{ route('user.chat.index') }}" class="text-sm font-medium transition-colors {{ request()->routeIs('user.chat.*') ? 'text-slate-900' : 'text-slate-500 hover:text-slate-900' }}">
                            Chat
                            @if($unreadAdminChats > 0)
                                <span class="ml-1 inline-flex items-center justify-center min-w-5 h-5 px-1 rounded-full bg-rose-500 text-white text-[11px] font-medium align-middle">{{ $unreadAdminChats }}</span>
                            @endif
                        </a>
                    </div>
                </div>

                <div class="flex items-center gap-4">
                    <div class="hidden sm:flex flex-col items-end">
                        <p class="text-sm font-medium text-slate-900">Halo, {{ Auth::user()->name }}</p>
                        <p class="text-xs text-slate-500">{{ Auth::user()->email }}</p>
                    </div>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="inline-flex items-center justify-center px-4 py-2 rounded-full bg-slate-900 text-white text-sm font-medium hover:bg-slate-800 transition-all shadow-sm">
                            Logout
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </nav>

    <main class="relative py-8 sm:py-12 overflow-hidden">
        <div class="absolute top-6 left-1/2 -translate-x-1/2 w-80 h-80 bg-blue-100 rounded-full blur-3xl opacity-50 -z-10"></div>
        <div class="absolute bottom-0 right-0 w-72 h-72 bg-slate-200 rounded-full blur-3xl opacity-50 -z-10"></div>

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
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
            @if(session('warning'))
                <div data-flash-message class="mb-6 rounded-xl border border-amber-200 bg-amber-50 px-4 py-3 text-sm text-amber-700 transition-opacity duration-300">
                    {{ session('warning') }}
                </div>
            @endif

            @yield('content')
        </div>
    </main>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            document.querySelectorAll('[data-flash-message]').forEach(function (element) {
                window.setTimeout(function () {
                    element.classList.add('opacity-0');
                    window.setTimeout(function () {
                        element.remove();
                    }, 300);
                }, 2600);
            });
        });
    </script>
</body>
</html>
