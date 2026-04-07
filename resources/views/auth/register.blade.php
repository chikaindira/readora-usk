<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - Readora</title>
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
    <nav class="sticky top-0 z-50 bg-white/80 backdrop-blur-xl border-b border-slate-200/60">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-16 gap-4">
                <div class="flex items-center gap-8">
                    <a href="{{ route('guest.home') }}" class="text-xl font-medium tracking-tighter text-slate-900">Readora</a>
                    <div class="hidden md:flex items-center gap-6">
                        <a href="{{ route('guest.home') }}" class="text-sm text-slate-500 hover:text-slate-900 transition-colors">Home</a>
                        <a href="{{ route('guest.about') }}" class="text-sm text-slate-500 hover:text-slate-900 transition-colors">About Us</a>
                    </div>
                </div>

                <div class="hidden sm:flex items-center gap-3 pl-2 border-l border-slate-200">
                    <a href="{{ route('login') }}" class="text-sm font-medium bg-slate-900 text-white px-4 py-2 rounded-full hover:bg-slate-800 transition-all shadow-sm">Login</a>
                </div>
            </div>
        </div>
    </nav>

    <main class="relative py-14 sm:py-20 overflow-hidden">
        <div class="absolute top-10 left-1/2 -translate-x-1/2 w-80 h-80 bg-blue-100 rounded-full blur-3xl opacity-60 -z-10"></div>
        <div class="absolute bottom-6 right-10 w-56 h-56 bg-slate-200 rounded-full blur-3xl opacity-60 -z-10"></div>

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="max-w-lg mx-auto">
                <div class="bg-white rounded-3xl border border-slate-200 shadow-xl shadow-slate-200/50 p-6 sm:p-8">
                    <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-blue-50 border border-blue-100 text-blue-600 text-xs font-medium mb-5">
                        <iconify-icon icon="solar:user-plus-linear" stroke-width="1.5"></iconify-icon>
                        Buat Akun Baru
                    </div>

                    <h1 class="text-3xl sm:text-4xl font-medium text-slate-900 tracking-tight leading-tight mb-2">Register User</h1>
                    <p class="text-sm sm:text-base text-slate-500 mb-7">Daftar untuk mulai menyimpan buku ke keranjang dan checkout.</p>

                    <form action="{{ route('register.submit') }}" method="POST" class="space-y-4">
                        @csrf
                        <div>
                            <label for="name" class="block text-sm font-medium text-slate-700 mb-1.5">Nama Lengkap</label>
                            <input
                                id="name"
                                type="text"
                                name="name"
                                value="{{ old('name') }}"
                                required
                                class="block w-full px-4 py-2.5 bg-white border border-slate-200 rounded-xl text-sm placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 transition-all shadow-sm"
                                placeholder="Masukkan nama Anda"
                            >
                            @error('name')
                                <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="email" class="block text-sm font-medium text-slate-700 mb-1.5">Alamat Email</label>
                            <input
                                id="email"
                                type="email"
                                name="email"
                                value="{{ old('email') }}"
                                required
                                class="block w-full px-4 py-2.5 bg-white border border-slate-200 rounded-xl text-sm placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 transition-all shadow-sm"
                                placeholder="email@contoh.com"
                            >
                            @error('email')
                                <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="phone" class="block text-sm font-medium text-slate-700 mb-1.5">No. Telp</label>
                            <input
                                id="phone"
                                type="text"
                                name="phone"
                                value="{{ old('phone') }}"
                                required
                                class="block w-full px-4 py-2.5 bg-white border border-slate-200 rounded-xl text-sm placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 transition-all shadow-sm"
                                placeholder="08xxxxxxxxxx"
                            >
                            @error('phone')
                                <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="password" class="block text-sm font-medium text-slate-700 mb-1.5">Password</label>
                            <input
                                id="password"
                                type="password"
                                name="password"
                                required
                                class="block w-full px-4 py-2.5 bg-white border border-slate-200 rounded-xl text-sm placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 transition-all shadow-sm"
                                placeholder="Masukkan password"
                            >
                            @error('password')
                                <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="password_confirmation" class="block text-sm font-medium text-slate-700 mb-1.5">Konfirmasi Password</label>
                            <input
                                id="password_confirmation"
                                type="password"
                                name="password_confirmation"
                                required
                                class="block w-full px-4 py-2.5 bg-white border border-slate-200 rounded-xl text-sm placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 transition-all shadow-sm"
                                placeholder="Ulangi password"
                            >
                        </div>

                        <button type="submit" class="w-full inline-flex justify-center items-center px-6 py-3 border border-transparent text-sm font-medium rounded-xl text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition-all shadow-sm mt-2">
                            Daftar Sekarang
                        </button>
                    </form>

                    <div class="mt-6 space-y-2 text-sm text-slate-500">
                        <p>
                            Sudah punya akun?
                            <a href="{{ route('login') }}" class="font-medium text-blue-600 hover:text-blue-700">Login</a>
                        </p>
                        <p>
                            Login sebagai admin?
                            <a href="{{ route('admin.login') }}" class="font-medium text-blue-600 hover:text-blue-700">Klik di sini</a>
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </main>
</body>
</html>
