<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no">
    <title>Warung POS - Aplikasi Kasir Toko Ringan & Cepat</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-50 text-gray-900 font-sans antialiased flex flex-col min-h-screen">
    <!-- Navbar (F1.1) -->
    <header class="bg-white/95 backdrop-blur-md border-b border-gray-200 sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-16 flex items-center justify-between">
            <div class="flex items-center gap-6 sm:gap-8">
                <a href="{{ route('landing') }}" class="flex items-center gap-2">
                    <div class="w-8 h-8 sm:w-9 sm:h-9 rounded-xl bg-emerald-600 flex items-center justify-center text-white font-bold shadow-xs">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 sm:w-5 sm:h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z" />
                        </svg>
                    </div>
                    <span class="font-bold text-lg sm:text-xl tracking-tight text-gray-900">Warung<span class="text-emerald-600">POS</span></span>
                </a>
                <nav class="hidden md:flex items-center gap-6 text-xs sm:text-sm font-medium text-gray-600">
                    <a href="#beranda" class="hover:text-emerald-600 transition">Beranda</a>
                    <a href="#fitur" class="hover:text-emerald-600 transition">Fitur Utama</a>
                    <a href="#produk" class="hover:text-emerald-600 transition">Menu Unggulan</a>
                </nav>
            </div>

            <div class="flex items-center gap-2 sm:gap-3">
                @auth
                    <a href="{{ route('dashboard') }}" class="inline-flex items-center gap-1.5 px-3.5 sm:px-4 py-2 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white font-semibold text-xs sm:text-sm shadow-xs transition active:scale-95">
                        <span>Buka Dashboard</span>
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                    </a>
                @else
                    <a href="{{ route('login') }}" class="inline-flex items-center gap-1.5 px-3.5 sm:px-4 py-2 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white font-semibold text-xs sm:text-sm shadow-xs transition active:scale-95">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1"/></svg>
                        <span>Login</span>
                    </a>
                @endauth
            </div>
        </div>
    </header>

    <!-- Hero Section (F1.2) -->
    <section id="beranda" class="relative overflow-hidden py-12 sm:py-20 lg:py-24 bg-linear-to-b from-emerald-50/60 to-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-[11px] sm:text-xs font-semibold bg-emerald-100 text-emerald-800 border border-emerald-200 mb-4 sm:mb-6">
                <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span>
                POS Ringan &bull; Responsif Handphone, Tablet &amp; Desktop
            </span>
            <h1 class="text-3xl sm:text-5xl lg:text-6xl font-extrabold text-gray-900 tracking-tight leading-tight max-w-4xl mx-auto">
                Kelola Penjualan Toko &amp; Warung <span class="text-emerald-600 underline decoration-emerald-300">Lebih Ringan &amp; Cepat</span>
            </h1>
            <p class="mt-4 sm:mt-6 text-sm sm:text-lg text-gray-600 max-w-2xl mx-auto leading-relaxed">
                Sistem kasir modern berbasis Laravel dan Tailwind CSS. Dirancang responsif untuk segala ukuran layar, hemat konsumsi RAM, dan siap deploy di server spesifikasi hemat.
            </p>

            <div class="mt-6 sm:mt-8 flex flex-col sm:flex-row items-center justify-center gap-3 sm:gap-4">
                @auth
                    <a href="{{ route('kasir.index') }}" class="w-full sm:w-auto px-6 py-3.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-sm sm:text-base shadow-md hover:shadow-lg transition flex items-center justify-center gap-2 active:scale-95">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 7h6m0 10v-3m-3 3h.01M9 17h.01M9 14h.01M12 14h.01M15 11h.01M12 11h.01M9 11h.01M7 21h10a2 2 0 002-2V5a2 2 0 00-2-2H7a2 2 0 00-2 2v14a2 2 0 002 2z"/></svg>
                        <span>Mulai Transaksi di Kasir</span>
                    </a>
                    <a href="{{ route('dashboard') }}" class="w-full sm:w-auto px-6 py-3.5 rounded-xl bg-white hover:bg-gray-50 text-gray-800 font-bold text-sm sm:text-base border border-gray-300 shadow-xs transition active:scale-95">
                        Buka Dashboard
                    </a>
                @else
                    <a href="{{ route('login') }}" class="w-full sm:w-auto px-6 py-3.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-sm sm:text-base shadow-md hover:shadow-lg transition flex items-center justify-center gap-2 active:scale-95">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1"/></svg>
                        <span>Masuk ke Kasir / Admin</span>
                    </a>
                    <a href="#fitur" class="w-full sm:w-auto px-6 py-3.5 rounded-xl bg-white hover:bg-gray-50 text-gray-800 font-bold text-sm sm:text-base border border-gray-300 shadow-xs transition">
                        Pelajari Fitur
                    </a>
                @endauth
            </div>

            <!-- Demo Credential Note -->
            <div class="mt-6 sm:mt-8 max-w-md mx-auto p-3 bg-white rounded-xl border border-gray-200 text-xs text-gray-500 shadow-xs">
                <span class="font-semibold text-gray-700">Akun Praktikum Bawaan:</span><br>
                Admin: <code class="text-emerald-700 bg-emerald-50 px-1 py-0.5 rounded">admin@pos.test</code> &bull; Kasir: <code class="text-emerald-700 bg-emerald-50 px-1 py-0.5 rounded">kasir@pos.test</code><br>
                Password: <code class="text-emerald-700 bg-emerald-50 px-1 py-0.5 rounded">password</code>
            </div>
        </div>
    </section>

    <!-- Feature Section (F1.3) -->
    <section id="fitur" class="py-12 sm:py-16 bg-white border-y border-gray-200">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center max-w-2xl mx-auto mb-8 sm:mb-12">
                <h2 class="text-xs font-bold text-emerald-600 uppercase tracking-widest">Keunggulan Sistem</h2>
                <p class="mt-1 sm:mt-2 text-2xl sm:text-3xl font-extrabold text-gray-900">Sederhana, Responsif, &amp; Super Ringan</p>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 sm:gap-6">
                <!-- Card 1 -->
                <div class="p-5 sm:p-6 rounded-2xl bg-gray-50 border border-gray-200 hover:border-emerald-300 hover:shadow-md transition">
                    <div class="w-10 h-10 sm:w-12 sm:h-12 rounded-xl bg-emerald-100 text-emerald-600 flex items-center justify-center mb-3 sm:mb-4">
                        <svg class="w-5 h-5 sm:w-6 sm:h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
                    </div>
                    <h3 class="font-bold text-base sm:text-lg text-gray-900 mb-1.5">Kasir Cepat Mobile/Tablet</h3>
                    <p class="text-xs sm:text-sm text-gray-600">
                        Layout fleksibel dengan floating cart drawer pada layar smartphone, plus kalkulasi kembalian dan preset pecahan uang instan.
                    </p>
                </div>

                <!-- Card 2 -->
                <div class="p-5 sm:p-6 rounded-2xl bg-gray-50 border border-gray-200 hover:border-emerald-300 hover:shadow-md transition">
                    <div class="w-10 h-10 sm:w-12 sm:h-12 rounded-xl bg-blue-100 text-blue-600 flex items-center justify-center mb-3 sm:mb-4">
                        <svg class="w-5 h-5 sm:w-6 sm:h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/></svg>
                    </div>
                    <h3 class="font-bold text-base sm:text-lg text-gray-900 mb-1.5">Laporan &amp; Ringkasan</h3>
                    <p class="text-xs sm:text-sm text-gray-600">
                        Pantau ringkasan omzet hari ini, total transaksi, produk terlaris, dan order terbaru langsung dari genggaman.
                    </p>
                </div>

                <!-- Card 3 -->
                <div class="p-5 sm:p-6 rounded-2xl bg-gray-50 border border-gray-200 hover:border-emerald-300 hover:shadow-md transition">
                    <div class="w-10 h-10 sm:w-12 sm:h-12 rounded-xl bg-purple-100 text-purple-600 flex items-center justify-center mb-3 sm:mb-4">
                        <svg class="w-5 h-5 sm:w-6 sm:h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/></svg>
                    </div>
                    <h3 class="font-bold text-base sm:text-lg text-gray-900 mb-1.5">Katalog &amp; Stok</h3>
                    <p class="text-xs sm:text-sm text-gray-600">
                        Filter kategori, pencarian live cepat, dan stok otomatis berkurang setiap transaksi selesai di kasir.
                    </p>
                </div>

                <!-- Card 4 -->
                <div class="p-5 sm:p-6 rounded-2xl bg-gray-50 border border-gray-200 hover:border-emerald-300 hover:shadow-md transition">
                    <div class="w-10 h-10 sm:w-12 sm:h-12 rounded-xl bg-amber-100 text-amber-600 flex items-center justify-center mb-3 sm:mb-4">
                        <svg class="w-5 h-5 sm:w-6 sm:h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z"/></svg>
                    </div>
                    <h3 class="font-bold text-base sm:text-lg text-gray-900 mb-1.5">Ultra Ringan (VM Kentang)</h3>
                    <p class="text-xs sm:text-sm text-gray-600">
                        Database SQLite tanpa service berat. Aset terkompilasi statis (< 30 KB gzip), konsumsi RAM < 200MB di Ubuntu Server.
                    </p>
                </div>
            </div>
        </div>
    </section>

    <!-- Featured Products Section (F1.4) -->
    <section id="produk" class="py-12 sm:py-16 bg-gray-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col sm:flex-row sm:items-end justify-between mb-8 sm:mb-10 gap-3">
                <div>
                    <h2 class="text-xs font-bold text-emerald-600 uppercase tracking-widest">Menu Andalan</h2>
                    <p class="mt-1 text-2xl sm:text-3xl font-extrabold text-gray-900">Produk Unggulan Warung</p>
                </div>
                @auth
                    <a href="{{ route('kasir.index') }}" class="text-xs sm:text-sm font-semibold text-emerald-600 hover:text-emerald-700 flex items-center gap-1">
                        Pesan di Kasir &rarr;
                    </a>
                @endauth
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4 sm:gap-6">
                @forelse ($featuredProducts as $item)
                    <div class="bg-white rounded-2xl border border-gray-200 overflow-hidden shadow-xs hover:shadow-md transition flex flex-col justify-between">
                        <div class="p-5 sm:p-6">
                            <div class="flex items-center justify-between mb-2 sm:mb-3">
                                <span class="px-2.5 py-0.5 text-xs font-semibold rounded-full bg-emerald-50 text-emerald-700 border border-emerald-200">
                                    {{ $item->category->name ?? 'Menu' }}
                                </span>
                                <span class="text-xs font-medium text-gray-400">
                                    Stok: {{ $item->stock }}
                                </span>
                            </div>
                            <h3 class="font-bold text-base sm:text-lg text-gray-900 mb-1.5">{{ $item->name }}</h3>
                            <p class="text-xs sm:text-sm text-gray-600 line-clamp-2">{{ $item->description ?? 'Pilihan lezat favorit pelanggan.' }}</p>
                        </div>
                        <div class="px-5 sm:px-6 py-3.5 sm:py-4 bg-gray-50 border-t border-gray-100 flex items-center justify-between">
                            <span class="text-base sm:text-lg font-extrabold text-emerald-700">
                                Rp {{ number_format($item->price, 0, ',', '.') }}
                            </span>
                            @auth
                                <a href="{{ route('kasir.index') }}" class="px-3 py-1.5 rounded-lg bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-semibold transition active:scale-95">
                                    + Keranjang
                                </a>
                            @else
                                <span class="text-xs text-gray-400">Tersedia</span>
                            @endauth
                        </div>
                    </div>
                @empty
                    <div class="col-span-full text-center py-12 text-gray-500">
                        Belum ada produk unggulan yang ditandai.
                    </div>
                @endforelse
            </div>
        </div>
    </section>

    <!-- Footer (F1.5) -->
    <footer class="mt-auto bg-gray-900 text-gray-400 py-8 sm:py-12 border-t border-gray-800">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col sm:flex-row items-center justify-between gap-4">
            <div class="flex items-center gap-2">
                <div class="w-7 h-7 rounded-md bg-emerald-600 flex items-center justify-center text-white font-bold text-sm">
                    P
                </div>
                <span class="font-bold text-white tracking-tight">Warung<span class="text-emerald-400">POS</span></span>
                <span class="text-xs text-gray-500 ml-2">&copy; {{ date('Y') }} POS Sederhana &amp; Ultra-Ringan</span>
            </div>
            <div class="flex items-center gap-3 text-xs">
                <span>Responsif Layar HP &amp; Tablet</span>
                <span>&bull;</span>
                <span>SQLite Ultra-Light</span>
            </div>
        </div>
    </footer>
</body>
</html>
