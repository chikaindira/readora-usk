<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Readora - Toko Buku Modern</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://code.iconify.design/iconify-icon/1.0.7/iconify-icon.min.js"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; }
        .hide-scrollbar::-webkit-scrollbar { display: none; }
        .hide-scrollbar { -ms-overflow-style: none; scrollbar-width: none; }
    </style>
</head>
<body class="bg-slate-50 text-slate-600 antialiased selection:bg-blue-100 selection:text-blue-900">
    <nav class="sticky top-0 z-50 bg-white/80 backdrop-blur-xl border-b border-slate-200/60">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-16 gap-4">
                <div class="flex items-center gap-8">
                    <a href="{{ route('guest.home') }}" class="text-xl font-medium tracking-tighter text-slate-900">Readora</a>
                    <div class="hidden md:flex items-center gap-6">
                        <a href="{{ route('guest.home') }}" class="text-sm font-medium text-slate-900">Home</a>
                        <a href="#about" class="text-sm text-slate-500 hover:text-slate-900 transition-colors">About Us</a>
                    </div>
                </div>

                <form action="{{ route('guest.home') }}" method="GET" class="flex-1 max-w-xl hidden md:block">
                    <div class="relative group">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <iconify-icon icon="solar:magnifer-linear" stroke-width="1.5" class="text-slate-400 text-lg group-focus-within:text-blue-500 transition-colors"></iconify-icon>
                        </div>
                        <input
                            type="text"
                            name="search"
                            value="{{ request('search') }}"
                            class="block w-full pl-10 pr-3 py-2 border border-slate-200 rounded-full leading-5 bg-slate-50 text-slate-900 placeholder-slate-400 focus:outline-none focus:bg-white focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 transition-all text-sm"
                            placeholder="Cari judul buku atau kategori..."
                        >
                    </div>
                </form>

                <div class="flex items-center gap-4">
                    <a href="{{ route('login') }}" class="relative p-2 text-slate-500 hover:text-slate-900 transition-colors group" title="Login untuk melihat keranjang">
                        <iconify-icon icon="solar:cart-large-2-linear" stroke-width="1.5" class="text-xl"></iconify-icon>
                        <span class="absolute top-1 right-1 flex h-2 w-2">
                            <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-blue-400 opacity-75"></span>
                            <span class="relative inline-flex rounded-full h-2 w-2 bg-blue-500"></span>
                        </span>
                    </a>
                    <div class="hidden sm:flex items-center gap-3 pl-2 border-l border-slate-200">
                        <a href="{{ route('login') }}" class="text-sm font-medium text-slate-600 hover:text-slate-900 transition-colors px-2">Login</a>
                        <a href="{{ route('register') }}" class="text-sm font-medium bg-slate-900 text-white px-4 py-2 rounded-full hover:bg-slate-800 transition-all shadow-sm">Register</a>
                    </div>
                    <a href="#koleksi" class="md:hidden p-2 text-slate-500">
                        <iconify-icon icon="solar:hamburger-menu-linear" stroke-width="1.5" class="text-xl"></iconify-icon>
                    </a>
                </div>
            </div>
        </div>
    </nav>

    <section class="relative pt-16 pb-20 lg:pt-24 lg:pb-28 overflow-hidden">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative">
            <div class="grid lg:grid-cols-2 gap-12 lg:gap-8 items-center">
                <div class="max-w-2xl">
                    <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-blue-50 border border-blue-100 text-blue-600 text-xs font-medium mb-6">
                        <iconify-icon icon="solar:star-fall-linear" stroke-width="1.5"></iconify-icon>
                        Katalog Buku Terbaru
                    </div>
                    <h1 class="text-4xl sm:text-5xl lg:text-6xl font-medium text-slate-900 tracking-tight leading-[1.1] mb-6">
                        Temukan Dunia Baru <br class="hidden sm:block">Dalam Setiap Halaman
                    </h1>
                    <p class="text-lg text-slate-500 mb-8 max-w-lg leading-relaxed">
                        Jelajahi koleksi buku terbaik berdasarkan kategori favoritmu. Semua data buku di halaman ini sudah tersambung langsung ke sistem BookStore.
                    </p>
                    <div class="flex flex-wrap items-center gap-4">
                        <a href="#koleksi" class="inline-flex items-center justify-center px-6 py-3 border border-transparent text-sm font-medium rounded-full shadow-sm text-white bg-blue-600 hover:bg-blue-700 transition-all hover:shadow-md hover:-translate-y-0.5">
                            Jelajahi Buku
                        </a>
                        <a href="{{ route('guest.about') }}" class="inline-flex items-center justify-center px-6 py-3 border border-slate-200 text-sm font-medium rounded-full bg-white text-slate-700 hover:bg-slate-50 transition-all">
                            Tentang Kami
                        </a>
                    </div>
                </div>
                <div class="relative lg:ml-auto">
                    <div class="relative w-full max-w-lg aspect-square rounded-3xl overflow-hidden bg-slate-100 border border-slate-200 shadow-xl shadow-slate-200/50">
                        <img src="https://images.unsplash.com/photo-1524995997946-a1c2e315a42f?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80" alt="Buku berjejer" class="w-full h-full object-cover mix-blend-multiply opacity-90">
                    </div>
                    <div class="absolute -top-6 -right-6 w-24 h-24 bg-blue-100 rounded-full blur-2xl opacity-60 -z-10"></div>
                    <div class="absolute -bottom-8 -left-8 w-32 h-32 bg-slate-200 rounded-full blur-2xl opacity-60 -z-10"></div>
                </div>
            </div>
        </div>
    </section>

    <section class="py-8 bg-white border-y border-slate-100">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center gap-3 overflow-x-auto hide-scrollbar pb-2 snap-x">
                <span class="text-xs font-medium text-slate-400 uppercase tracking-widest whitespace-nowrap mr-2">Kategori:</span>
                <a
                    href="{{ route('guest.home', ['search' => request('search')]) }}#koleksi"
                    class="snap-start inline-flex items-center justify-center px-5 py-2.5 rounded-full border text-sm font-medium whitespace-nowrap shadow-sm transition-colors {{ request('category') ? 'border-slate-200 bg-white text-slate-700 hover:border-blue-500 hover:text-blue-600' : 'border-blue-500 bg-blue-50 text-blue-700' }}"
                >
                    Semua
                </a>

                @foreach ($categories as $category)
                    <a
                        href="{{ route('guest.home', ['category' => $category->id, 'search' => request('search')]) }}#koleksi"
                        class="snap-start inline-flex items-center justify-center px-5 py-2.5 rounded-full border text-sm font-medium whitespace-nowrap shadow-sm transition-colors {{ (int) request('category') === $category->id ? 'border-blue-500 bg-blue-50 text-blue-700' : 'border-slate-200 bg-white text-slate-700 hover:border-blue-500 hover:text-blue-600' }}"
                    >
                        {{ $category->name }}
                    </a>
                @endforeach
            </div>
        </div>
    </section>

    <section id="koleksi" class="py-20">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            @if (session('success'))
                <div class="mb-6 rounded-xl border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-700">
                    {{ session('success') }}
                </div>
            @endif

            @if (session('warning'))
                <div class="mb-6 rounded-xl border border-amber-200 bg-amber-50 px-4 py-3 text-sm text-amber-700">
                    {{ session('warning') }}
                </div>
            @endif

            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-10">
                <h2 class="text-2xl font-medium tracking-tight text-slate-900">Katalog Buku</h2>
                <p class="text-sm text-slate-500">
                    Menampilkan {{ $books->count() }} buku dari total {{ $books->total() }} data.
                </p>
            </div>

            <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6 lg:gap-8">
                @forelse ($books as $book)
                    @php
                        $cover = $book->cover_image
                            ? (\Illuminate\Support\Str::startsWith($book->cover_image, ['http://', 'https://'])
                                ? $book->cover_image
                                : asset('storage/' . $book->cover_image))
                            : 'https://images.unsplash.com/photo-1544947950-fa07a98d237f?ixlib=rb-4.0.3&auto=format&fit=crop&w=400&q=80';
                    @endphp
                    <div class="group relative flex flex-col bg-white rounded-2xl border border-slate-100 shadow-sm hover:shadow-xl hover:shadow-slate-200/50 hover:-translate-y-1 transition-all duration-300 overflow-hidden">
                        <div class="relative aspect-[3/4] bg-slate-100 overflow-hidden">
                            @if ($book->stock <= 5)
                                <span class="absolute top-3 left-3 bg-amber-500 text-white text-xs font-medium px-2.5 py-1 rounded-full z-10 shadow-sm tracking-wide">Stok Terbatas</span>
                            @endif
                            <img src="{{ $cover }}" alt="Cover {{ $book->title }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                        </div>
                        <div class="p-5 flex flex-col flex-1">
                            <h3 class="text-base font-medium text-slate-900 leading-tight mb-1 line-clamp-2">{{ $book->title }}</h3>
                            <p class="text-xs text-slate-500 mb-1">{{ $book->category?->name ?? 'Tanpa kategori' }}</p>
                            <p class="text-xs text-slate-400 mb-3">Stok: {{ $book->stock }}</p>
                            <div class="mt-auto">
                                <p class="text-lg font-medium text-slate-900 mb-4">Rp {{ number_format($book->price, 0, ',', '.') }}</p>
                                <div class="grid grid-cols-2 gap-2">
                                    <a href="{{ route('login') }}" class="w-full py-2 px-3 text-xs font-medium border border-slate-200 rounded-lg hover:bg-slate-50 transition-colors text-center text-slate-700">Detail</a>
                                    <form action="{{ route('guest.cart.add') }}" method="POST">
                                        @csrf
                                        <input type="hidden" name="book_id" value="{{ $book->id }}">
                                        <input type="hidden" name="quantity" value="1">
                                        <button
                                            type="submit"
                                            class="w-full py-2 px-3 text-xs font-medium bg-slate-900 text-white rounded-lg hover:bg-slate-800 transition-colors text-center shadow-sm flex justify-center items-center gap-1 disabled:opacity-60 disabled:cursor-not-allowed"
                                            @disabled($book->stock < 1)
                                        >
                                            <iconify-icon icon="solar:cart-plus-linear" stroke-width="1.5"></iconify-icon> Cart
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-span-full rounded-2xl border border-slate-200 bg-white p-8 text-center text-slate-500">
                        Buku tidak ditemukan. Coba ubah kata kunci pencarian atau kategori.
                    </div>
                @endforelse
            </div>

            <div class="mt-10">
                {{ $books->onEachSide(1)->links() }}
            </div>
        </div>
    </section>

    <section id="about" class="py-20 bg-white border-t border-slate-100">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid md:grid-cols-2 gap-16 lg:gap-24">
                <div>
                    <h2 class="text-2xl font-medium tracking-tight text-slate-900 mb-6">About Us</h2>
                    <p class="text-slate-600 leading-relaxed mb-4 text-sm sm:text-base">
                        Berdiri sejak awal visi literasi digital, Readora berkomitmen menjadi jembatan antara karya brilian dan para pencari pengetahuan.
                        Kami menyajikan koleksi buku terbaik dengan pengalaman belanja yang sederhana, cepat, dan nyaman.
                    </p>
                    <p class="text-slate-600 leading-relaxed text-sm sm:text-base mb-6">
                        Semua buku dan kategori yang tampil di landing page ini terhubung langsung ke data sistem admin, jadi perubahan data akan otomatis tampil di halaman utama.
                    </p>
                    
                </div>

                <div>
                    <div class="bg-slate-50 p-8 rounded-3xl border border-slate-100">
                        <h2 class="text-xl font-medium tracking-tight text-slate-900 mb-6">Hubungi Kami</h2>
                        <form id="contactForm" class="space-y-4" action="{{ route('contact.store') }}" method="POST" novalidate>
                            @csrf
                            <div>
                                <label for="name" class="block text-sm font-medium text-slate-700 mb-1.5">Nama Lengkap</label>
                                <input type="text" id="name" name="name" value="{{ old('name') }}" required class="block w-full px-4 py-2.5 bg-white border border-slate-200 rounded-xl text-sm placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 transition-all shadow-sm" placeholder="Masukkan nama Anda">
                                @error('name')
                                    <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
                                @enderror
                            </div>
                            <div>
                                <label for="email" class="block text-sm font-medium text-slate-700 mb-1.5">Alamat Email</label>
                                <input type="email" id="email" name="email" value="{{ old('email') }}" required class="block w-full px-4 py-2.5 bg-white border border-slate-200 rounded-xl text-sm placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 transition-all shadow-sm" placeholder="email@contoh.com">
                                @error('email')
                                    <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
                                @enderror
                            </div>
                            <div>
                                <label for="message" class="block text-sm font-medium text-slate-700 mb-1.5">Pesan</label>
                                <textarea id="message" name="message" rows="4" required class="block w-full px-4 py-2.5 bg-white border border-slate-200 rounded-xl text-sm placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 transition-all shadow-sm resize-none" placeholder="Tulis pesan atau pertanyaan Anda di sini...">{{ old('message') }}</textarea>
                                @error('message')
                                    <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
                                @enderror
                            </div>
                            <button type="submit" class="w-full inline-flex justify-center items-center px-6 py-3 border border-transparent text-sm font-medium rounded-xl text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition-all shadow-sm mt-2">
                                Kirim Pesan
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <footer class="bg-white border-t border-slate-200 pt-12 pb-8 mt-auto">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col md:flex-row justify-between items-center gap-6">
                <div class="flex flex-col items-center md:items-start">
                    <span class="text-xl font-medium tracking-tighter text-slate-900 mb-1">Readora</span>
                    <p class="text-sm text-slate-500">Toko buku modern yang terhubung penuh dengan sistem BookStore.</p>
                </div>

                <div class="flex gap-4">
                    <a href="#about" class="text-slate-400 hover:text-slate-900 transition-colors p-2 bg-slate-50 rounded-full hover:bg-slate-100">
                        <iconify-icon icon="solar:letter-linear" stroke-width="1.5" class="text-xl block"></iconify-icon>
                    </a>
                    <a href="{{ route('guest.about') }}" class="text-slate-400 hover:text-slate-900 transition-colors p-2 bg-slate-50 rounded-full hover:bg-slate-100">
                        <iconify-icon icon="solar:map-point-linear" stroke-width="1.5" class="text-xl block"></iconify-icon>
                    </a>
                    <a href="{{ route('login') }}" class="text-slate-400 hover:text-slate-900 transition-colors p-2 bg-slate-50 rounded-full hover:bg-slate-100">
                        <iconify-icon icon="solar:phone-linear" stroke-width="1.5" class="text-xl block"></iconify-icon>
                    </a>
                </div>
            </div>

            <div class="mt-8 pt-8 border-t border-slate-100 flex flex-col md:flex-row justify-between items-center gap-4">
                <p class="text-xs text-slate-400">
                    &copy; 2026 Readora. All rights reserved.
                </p>
                <div class="flex gap-4 text-xs text-slate-400">
                    <a href="#" class="hover:text-slate-600 transition-colors">Privacy Policy</a>
                    <a href="#" class="hover:text-slate-600 transition-colors">Terms of Service</a>
                </div>
            </div>
        </div>
    </footer>
</body>
</html>
