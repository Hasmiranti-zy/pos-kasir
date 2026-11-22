<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Warung POS - Aplikasi Kasir Toko Ringan & Cepat</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-50 text-gray-900 font-sans antialiased flex flex-col min-h-screen">
    <!-- Navbar (F1.1) -->
    <header class="bg-white/90 backdrop-blur-md border-b border-gray-200 sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-16 flex items-center justify-between">
            <div class="flex items-center gap-8">
                <a href="{{ route('landing') }}" class="flex items-center gap-2">
                    <div class="w-9 h-9 rounded-lg bg-emerald-600 flex items-center justify-center text-white font-bold shadow-sm">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z" />
                        </svg>
                    </div>
                    <span class="font-bold text-xl tracking-tight text-gray-900">Warung<span class="text-emerald-600">POS</span></span>
                </a>
                <nav class="hidden md:flex items-center gap-6 text-sm font-medium text-gray-600">
                    <a href="#beranda" class="hover:text-emerald-600 transition">Beranda</a>
                    <a href="#fitur" class="hover:text-emerald-600 transition">Fitur Utama</a>
                    <a href="#produk" class="hover:text-emerald-600 transition">Produk Unggulan</a>
                </nav>
            </div>

            <div class="flex items-center gap-3">
                @auth
                    <a href="{{ route('dashboard') }}" class="inline-flex items-center gap-1.5 px-4 py-2 rounded-lg bg-emerald-600 hover:bg-emerald-700 text-white font-semibold text-sm shadow-xs transition">
                        <span>Buka Dashboard</span>
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                    </a>
                @else
                    <a href="{{ route('login') }}" class="inline-flex items-center gap-1.5 px-4 py-2 rounded-lg bg-emerald-600 hover:bg-emerald-700 text-white font-semibold text-sm shadow-xs transition">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1"/></svg>
                        <span>Login Kasir / Admin</span>
                    </a>
                @endauth
            </div>
        </div>
    </header>

    <!-- Hero Section (F1.2) -->
    <section id="beranda" class="relative overflow-hidden py-16 sm:py-24 bg-linear-to-b from-emerald-50/60 to-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold bg-emerald-100 text-emerald-800 border border-emerald-200 mb-6">
                <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span>
                Aplikasi POS Sederhana &amp; Siap Deploy Spek Kentang
            </span>
            <h1 class="text-4xl sm:text-5xl lg:text-6xl font-extrabold text-gray-900 tracking-tight leading-tight max-w-4xl mx-auto">
                Kelola Penjualan Toko &amp; Warung <span class="text-emerald-600 underline decoration-emerald-300">Lebih Ringan &amp; Cepat</span>
            </h1>
            <p class="mt-6 text-lg sm:text-xl text-gray-600 max-w-2xl mx-auto">
                Sistem kasir modern berbasis Laravel dan Tailwind CSS. Dirancang seringan mungkin untuk efisiensi transaksi, konsumsi RAM super hemat, dan kemudahan operasional.
            </p>

            <div class="mt-8 flex flex-col sm:flex-row items-center justify-center gap-4">
                @auth
                    <a href="{{ route('kasir.index') }}" class="w-full sm:w-auto px-6 py-3.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-base shadow-md hover:shadow-lg transition flex items-center justify-center gap-2">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 7h6m0 10v-3m-3 3h.01M9 17h.01M9 14h.01M12 14h.01M15 11h.01M12 11h.01M9 11h.01M7 21h10a2 2 0 002-2V5a2 2 0 00-2-2H7a2 2 0 00-2 2v14a2 2 0 002 2z"/></svg>
                        <span>Mulai Transaksi di Kasir</span>
                    </a>
                    <a href="{{ route('dashboard') }}" class="w-full sm:w-auto px-6 py-3.5 rounded-xl bg-white hover:bg-gray-50 text-gray-800 font-bold text-base border border-gray-300 shadow-xs transition">
                        Buka Dashboard
                    </a>
                @else
                    <a href="{{ route('login') }}" class="w-full sm:w-auto px-6 py-3.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-base shadow-md hover:shadow-lg transition flex items-center justify-center gap-2">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1"/></svg>
                        <span>Masuk ke Aplikasi</span>
                    </a>
                    <a href="#fitur" class="w-full sm:w-auto px-6 py-3.5 rounded-xl bg-white hover:bg-gray-50 text-gray-800 font-bold text-base border border-gray-300 shadow-xs transition">
                        Pelajari Fitur
                    </a>
                @endauth
            </div>

            <!-- Demo Credential Note -->
            <div class="mt-8 max-w-md mx-auto p-3 bg-white rounded-lg border border-gray-200 text-xs text-gray-500 shadow-xs">
                <span class="font-semibold text-gray-700">Akun Praktikum Bawaan:</span><br>
                Admin: <code class="text-emerald-700 bg-emerald-50 px-1 py-0.5 rounded">admin@pos.test</code> &bull; Kasir: <code class="text-emerald-700 bg-emerald-50 px-1 py-0.5 rounded">kasir@pos.test</code> &bull; Password: <code class="text-emerald-700 bg-emerald-50 px-1 py-0.5 rounded">password</code>
            </div>
        </div>
    </section>

    <!-- Feature Section (F1.3) -->
    <section id="fitur" class="py-16 bg-white border-y border-gray-200">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center max-w-2xl mx-auto mb-12">
                <h2 class="text-xs font-bold text-emerald-600 uppercase tracking-widest">Keunggulan Sistem</h2>
                <p class="mt-2 text-3xl font-extrabold text-gray-900">Dirancang Sederhana, Bertenaga, &amp; Ringan</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                <!-- Card 1 -->
                <div class="p-6 rounded-2xl bg-gray-50 border border-gray-200 hover:border-emerald-300 hover:shadow-md transition">
                    <div class="w-12 h-12 rounded-xl bg-emerald-100 text-emerald-600 flex items-center justify-center mb-4">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
                    </div>
                    <h3 class="font-bold text-lg text-gray-900 mb-2">Kasir Cepat (POS)</h3>
                    <p class="text-sm text-gray-600">
                        Pilih produk, hitung subtotal &amp; total otomatis, input uang bayar, serta hitung kembalian instan dengan Alpine.js.
                    </p>
                </div>

                <!-- Card 2 -->
                <div class="p-6 rounded-2xl bg-gray-50 border border-gray-200 hover:border-emerald-300 hover:shadow-md transition">
                    <div class="w-12 h-12 rounded-xl bg-blue-100 text-blue-600 flex items-center justify-center mb-4">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/></svg>
                    </div>
                    <h3 class="font-bold text-lg text-gray-900 mb-2">Laporan &amp; Statistik</h3>
                    <p class="text-sm text-gray-600">
                        Pantau ringkasan omzet hari ini, total penjualan kumulatif, produk terlaris, dan 5 order terbaru secara real-time.
                    </p>
                </div>

                <!-- Card 3 -->
                <div class="p-6 rounded-2xl bg-gray-50 border border-gray-200 hover:border-emerald-300 hover:shadow-md transition">
                    <div class="w-12 h-12 rounded-xl bg-purple-100 text-purple-600 flex items-center justify-center mb-4">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/></svg>
                    </div>
                    <h3 class="font-bold text-lg text-gray-900 mb-2">Kelola Produk &amp; Stok</h3>
                    <p class="text-sm text-gray-600">
                        Katalog produk terstruktur per kategori dengan filter pencarian dan pembaruan stok otomatis saat checkout.
                    </p>
                </div>

                <!-- Card 4 -->
                <div class="p-6 rounded-2xl bg-gray-50 border border-gray-200 hover:border-emerald-300 hover:shadow-md transition">
                    <div class="w-12 h-12 rounded-xl bg-amber-100 text-amber-600 flex items-center justify-center mb-4">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z"/></svg>
                    </div>
                    <h3 class="font-bold text-lg text-gray-900 mb-2">Ultra Ringan (VM Kentang)</h3>
                    <p class="text-sm text-gray-600">
                        Menggunakan SQLite tanpa service database berat. Aset terkompilasi statis, hemat RAM &lt; 256MB di Ubuntu Server.
                    </p>
                </div>
            </div>
        </div>
    </section>

    <!-- Featured Products Section (F1.4) -->
    <section id="produk" class="py-16 bg-gray-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col sm:flex-row sm:items-end justify-between mb-10 gap-4">
                <div>
                    <h2 class="text-xs font-bold text-emerald-600 uppercase tracking-widest">Menu Andalan</h2>
                    <p class="mt-1 text-3xl font-extrabold text-gray-900">Produk Unggulan Warung</p>
                </div>
                @auth
                    <a href="{{ route('kasir.index') }}" class="text-sm font-semibold text-emerald-600 hover:text-emerald-700 flex items-center gap-1">
                        Pesan di Kasir &rarr;
                    </a>
                @endauth
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
                @forelse ($featuredProducts as $item)
                    <div class="bg-white rounded-2xl border border-gray-200 overflow-hidden shadow-xs hover:shadow-md transition flex flex-col justify-between">
                        <div class="p-6">
                            <div class="flex items-center justify-between mb-3">
                                <span class="px-2.5 py-1 text-xs font-semibold rounded-full bg-emerald-50 text-emerald-700 border border-emerald-200">
                                    {{ $item->category->name ?? 'Menu' }}
                                </span>
                                <span class="text-xs font-medium text-gray-400">
                                    Stok: {{ $item->stock }}
                                </span>
                            </div>
                            <h3 class="font-bold text-lg text-gray-900 mb-2">{{ $item->name }}</h3>
                            <p class="text-sm text-gray-600 line-clamp-2">{{ $item->description ?? 'Pilihan lezat favorit pelanggan.' }}</p>
                        </div>
                        <div class="px-6 py-4 bg-gray-50 border-t border-gray-100 flex items-center justify-between">
                            <span class="text-lg font-extrabold text-emerald-700">
                                Rp {{ number_format($item->price, 0, ',', '.') }}
                            </span>
                            @auth
                                <a href="{{ route('kasir.index') }}" class="px-3 py-1.5 rounded-lg bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-semibold transition">
                                    + Keranjang
                                </a>
                            @else
                                <span class="text-xs text-gray-400">Tersedia</span>
                            @endauth
                        </div>
                    </div>
                @empty
                    <div class="col-span-full text-center py-12 text-gray-500">
                        Belum ada produk unggulan yang ditandai. Jalankan seeder untuk mengisi data awal.
                    </div>
                @endforelse
            </div>
        </div>
    </section>

    <!-- Footer (F1.5) -->
    <footer class="mt-auto bg-gray-900 text-gray-400 py-12 border-t border-gray-800">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col sm:flex-row items-center justify-between gap-4">
            <div class="flex items-center gap-2">
                <div class="w-7 h-7 rounded-md bg-emerald-600 flex items-center justify-center text-white font-bold text-sm">
                    P
                </div>
                <span class="font-bold text-white tracking-tight">Warung<span class="text-emerald-400">POS</span></span>
                <span class="text-xs text-gray-500 ml-2">&copy; {{ date('Y') }} Bahan Praktikum Cloud Computing</span>
            </div>
            <div class="flex items-center gap-4 text-xs">
                <span>Laravel 11/12</span>
                <span>&bull;</span>
                <span>Tailwind CSS</span>
                <span>&bull;</span>
                <span>SQLite Ultra-Light</span>
            </div>
        </div>
    </footer>
</body>
</html>
