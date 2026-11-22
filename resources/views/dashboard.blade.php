<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <h1 class="text-2xl font-bold text-gray-900 leading-tight">
                    Dashboard Penjualan
                </h1>
                <p class="text-xs text-gray-500 mt-0.5">
                    Ringkasan performa toko, transaksi hari ini, dan produk terlaris
                </p>
            </div>
            <div>
                <a href="{{ route('kasir.index') }}" class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white font-semibold text-sm shadow-xs hover:shadow-md transition">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/></svg>
                    <span>Buat Order Baru (Kasir)</span>
                </a>
            </div>
        </div>
    </x-slot>

    <!-- F3.1: Statistics Cards -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5 mb-8">
        <!-- Card 1: Total Produk -->
        <div class="bg-white p-5 rounded-2xl border border-gray-200 shadow-2xs hover:shadow-xs transition">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-xs font-semibold text-gray-500 uppercase tracking-wider">Total Produk</p>
                    <p class="text-3xl font-extrabold text-gray-900 mt-2">{{ $totalProducts }}</p>
                    <p class="text-xs text-gray-500 mt-1">Item aktif di katalog</p>
                </div>
                <div class="w-12 h-12 rounded-xl bg-purple-50 text-purple-600 flex items-center justify-center">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/></svg>
                </div>
            </div>
        </div>

        <!-- Card 2: Order Hari Ini -->
        <div class="bg-white p-5 rounded-2xl border border-gray-200 shadow-2xs hover:shadow-xs transition">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-xs font-semibold text-gray-500 uppercase tracking-wider">Order Hari Ini</p>
                    <p class="text-3xl font-extrabold text-emerald-600 mt-2">{{ $totalOrdersToday }}</p>
                    <p class="text-xs text-gray-500 mt-1">Transaksi tersimpan</p>
                </div>
                <div class="w-12 h-12 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"/></svg>
                </div>
            </div>
        </div>

        <!-- Card 3: Omzet Hari Ini -->
        <div class="bg-white p-5 rounded-2xl border border-gray-200 shadow-2xs hover:shadow-xs transition">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-xs font-semibold text-gray-500 uppercase tracking-wider">Pendapatan Hari Ini</p>
                    <p class="text-2xl font-extrabold text-gray-900 mt-2">Rp {{ number_format($incomeToday, 0, ',', '.') }}</p>
                    <p class="text-xs text-emerald-600 font-medium mt-1">Uang masuk hari ini</p>
                </div>
                <div class="w-12 h-12 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                </div>
            </div>
        </div>

        <!-- Card 4: Total Seluruh Pendapatan -->
        <div class="bg-white p-5 rounded-2xl border border-gray-200 shadow-2xs hover:shadow-xs transition">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-xs font-semibold text-gray-500 uppercase tracking-wider">Total Pendapatan</p>
                    <p class="text-2xl font-extrabold text-gray-900 mt-2">Rp {{ number_format($totalIncome, 0, ',', '.') }}</p>
                    <p class="text-xs text-gray-500 mt-1">Kumulatif seluruh order</p>
                </div>
                <div class="w-12 h-12 rounded-xl bg-amber-50 text-amber-600 flex items-center justify-center">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                </div>
            </div>
        </div>
    </div>

    <!-- 2-Column: Recent Orders (F3.2) & Top 5 Selling Products (F3.3) -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- 5 Order Terbaru -->
        <div class="lg:col-span-2 bg-white rounded-2xl border border-gray-200 shadow-2xs overflow-hidden">
            <div class="p-5 border-b border-gray-100 flex items-center justify-between">
                <div>
                    <h2 class="font-bold text-gray-900">5 Order Terbaru</h2>
                    <p class="text-xs text-gray-500">Transaksi terakhir yang dicatat kasir</p>
                </div>
                <a href="{{ route('orders.index') }}" class="text-xs font-semibold text-emerald-600 hover:text-emerald-700">
                    Semua Riwayat &rarr;
                </a>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm text-gray-600">
                    <thead class="bg-gray-50 text-xs uppercase font-semibold text-gray-500 border-b border-gray-100">
                        <tr>
                            <th class="px-5 py-3">Kode Order</th>
                            <th class="px-5 py-3">Kasir</th>
                            <th class="px-5 py-3">Total</th>
                            <th class="px-5 py-3">Waktu</th>
                            <th class="px-5 py-3 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @forelse ($recentOrders as $order)
                            <tr class="hover:bg-gray-50/75 transition">
                                <td class="px-5 py-3.5 font-medium text-gray-900">
                                    <span class="font-mono text-xs bg-gray-100 px-2 py-1 rounded text-gray-800">
                                        {{ $order->order_code }}
                                    </span>
                                </td>
                                <td class="px-5 py-3.5 text-xs text-gray-600">
                                    {{ $order->user->name ?? 'Kasir' }}
                                </td>
                                <td class="px-5 py-3.5 font-bold text-gray-900">
                                    Rp {{ number_format($order->total, 0, ',', '.') }}
                                </td>
                                <td class="px-5 py-3.5 text-xs text-gray-500">
                                    {{ $order->created_at->diffForHumans() }}
                                </td>
                                <td class="px-5 py-3.5 text-right">
                                    <a href="{{ route('orders.show', $order) }}" class="inline-flex items-center text-xs font-semibold text-emerald-600 hover:text-emerald-800">
                                        Detail &rarr;
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-5 py-8 text-center text-gray-400">
                                    Belum ada transaksi order.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Top 5 Produk Terlaris (F3.3) -->
        <div class="bg-white rounded-2xl border border-gray-200 shadow-2xs overflow-hidden flex flex-col">
            <div class="p-5 border-b border-gray-100">
                <h2 class="font-bold text-gray-900">Top 5 Produk Terlaris</h2>
                <p class="text-xs text-gray-500">Berdasarkan total kuantitas terjual</p>
            </div>

            <div class="p-5 flex-1 divide-y divide-gray-100">
                @forelse ($topProducts as $idx => $prod)
                    <div class="py-3 first:pt-0 last:pb-0 flex items-center justify-between gap-3">
                        <div class="flex items-center gap-3">
                            <span class="w-6 h-6 rounded-full flex items-center justify-center text-xs font-bold {{ $idx === 0 ? 'bg-amber-100 text-amber-700' : ($idx === 1 ? 'bg-gray-200 text-gray-700' : ($idx === 2 ? 'bg-orange-100 text-orange-700' : 'bg-gray-100 text-gray-600')) }}">
                                {{ $idx + 1 }}
                            </span>
                            <div>
                                <p class="font-semibold text-sm text-gray-900 leading-snug">{{ $prod->name }}</p>
                                <p class="text-xs text-gray-500">{{ $prod->category->name ?? '-' }} &bull; Rp {{ number_format($prod->price, 0, ',', '.') }}</p>
                            </div>
                        </div>
                        <div class="text-right">
                            <span class="inline-block px-2.5 py-1 text-xs font-bold rounded-full bg-emerald-50 text-emerald-700 border border-emerald-200">
                                {{ $prod->total_sold ?? 0 }} terjual
                            </span>
                        </div>
                    </div>
                @empty
                    <div class="py-8 text-center text-xs text-gray-400">
                        Belum ada data penjualan produk.
                    </div>
                @endforelse
            </div>
        </div>
    </div>
</x-app-layout>
