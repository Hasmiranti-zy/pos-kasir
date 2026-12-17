<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 sm:gap-4">
            <div>
                <h1 class="text-xl sm:text-2xl font-bold text-gray-900 leading-tight">
                    Dashboard Penjualan
                </h1>
                <p class="text-[11px] sm:text-xs text-gray-500 mt-0.5">
                    Ringkasan performa toko, transaksi hari ini, dan produk terlaris
                </p>
            </div>
            <div>
                <a href="{{ route('kasir.index') }}" class="w-full sm:w-auto inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white font-semibold text-xs sm:text-sm shadow-xs hover:shadow-md transition active:scale-95">
                    <svg class="w-4 h-4 sm:w-5 sm:h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/></svg>
                    <span>Buat Order Baru (Kasir)</span>
                </a>
            </div>
        </div>
    </x-slot>

    <!-- F3.1: Statistics Cards (2 cols on mobile, 4 cols on desktop) -->
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-3 sm:gap-5 mb-6 sm:mb-8">
        <!-- Card 1: Total Produk -->
        <div class="bg-white p-3.5 sm:p-5 rounded-xl sm:rounded-2xl border border-gray-200 shadow-2xs hover:shadow-xs transition">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-[10px] sm:text-xs font-semibold text-gray-500 uppercase tracking-wider">Total Produk</p>
                    <p class="text-xl sm:text-2xl lg:text-3xl font-extrabold text-gray-900 mt-1 sm:mt-2">{{ $totalProducts }}</p>
                    <p class="text-[10px] sm:text-xs text-gray-400 mt-0.5">Item katalog</p>
                </div>
                <div class="w-9 h-9 sm:w-12 sm:h-12 rounded-lg sm:rounded-xl bg-purple-50 text-purple-600 flex items-center justify-center shrink-0">
                    <svg class="w-4 h-4 sm:w-6 sm:h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/></svg>
                </div>
            </div>
        </div>

        <!-- Card 2: Order Hari Ini -->
        <div class="bg-white p-3.5 sm:p-5 rounded-xl sm:rounded-2xl border border-gray-200 shadow-2xs hover:shadow-xs transition">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-[10px] sm:text-xs font-semibold text-gray-500 uppercase tracking-wider">Order Hari Ini</p>
                    <p class="text-xl sm:text-2xl lg:text-3xl font-extrabold text-emerald-600 mt-1 sm:mt-2">{{ $totalOrdersToday }}</p>
                    <p class="text-[10px] sm:text-xs text-gray-400 mt-0.5">Transaksi sukses</p>
                </div>
                <div class="w-9 h-9 sm:w-12 sm:h-12 rounded-lg sm:rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center shrink-0">
                    <svg class="w-4 h-4 sm:w-6 sm:h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"/></svg>
                </div>
            </div>
        </div>

        <!-- Card 3: Omzet Hari Ini -->
        <div class="bg-white p-3.5 sm:p-5 rounded-xl sm:rounded-2xl border border-gray-200 shadow-2xs hover:shadow-xs transition">
            <div class="flex items-center justify-between">
                <div class="min-w-0">
                    <p class="text-[10px] sm:text-xs font-semibold text-gray-500 uppercase tracking-wider truncate">Omzet Hari Ini</p>
                    <p class="text-base sm:text-xl lg:text-2xl font-extrabold text-gray-900 mt-1 sm:mt-2 truncate">Rp {{ number_format($incomeToday, 0, ',', '.') }}</p>
                    <p class="text-[10px] sm:text-xs text-emerald-600 font-medium mt-0.5">Uang masuk</p>
                </div>
                <div class="w-9 h-9 sm:w-12 sm:h-12 rounded-lg sm:rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center shrink-0">
                    <svg class="w-4 h-4 sm:w-6 sm:h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                </div>
            </div>
        </div>

        <!-- Card 4: Total Seluruh Pendapatan -->
        <div class="bg-white p-3.5 sm:p-5 rounded-xl sm:rounded-2xl border border-gray-200 shadow-2xs hover:shadow-xs transition">
            <div class="flex items-center justify-between">
                <div class="min-w-0">
                    <p class="text-[10px] sm:text-xs font-semibold text-gray-500 uppercase tracking-wider truncate">Total Pendapatan</p>
                    <p class="text-base sm:text-xl lg:text-2xl font-extrabold text-gray-900 mt-1 sm:mt-2 truncate">Rp {{ number_format($totalIncome, 0, ',', '.') }}</p>
                    <p class="text-[10px] sm:text-xs text-gray-400 mt-0.5">Seluruh order</p>
                </div>
                <div class="w-9 h-9 sm:w-12 sm:h-12 rounded-lg sm:rounded-xl bg-amber-50 text-amber-600 flex items-center justify-center shrink-0">
                    <svg class="w-4 h-4 sm:w-6 sm:h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                </div>
            </div>
        </div>
    </div>

    <!-- 2-Column: Recent Orders (F3.2) & Top 5 Selling Products (F3.3) -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-4 sm:gap-6">
        <!-- 5 Order Terbaru -->
        <div class="lg:col-span-2 bg-white rounded-2xl border border-gray-200 shadow-2xs overflow-hidden">
            <div class="p-4 sm:p-5 border-b border-gray-100 flex items-center justify-between">
                <div>
                    <h2 class="font-bold text-gray-900 text-sm sm:text-base">5 Order Terbaru</h2>
                    <p class="text-[11px] sm:text-xs text-gray-500">Transaksi terakhir oleh kasir</p>
                </div>
                <a href="{{ route('orders.index') }}" class="text-xs font-semibold text-emerald-600 hover:text-emerald-700">
                    Semua Riwayat &rarr;
                </a>
            </div>

            <!-- Mobile View for Recent Orders (Cards) -->
            <div class="sm:hidden divide-y divide-gray-100">
                @forelse ($recentOrders as $order)
                    <div class="p-3.5 flex items-center justify-between gap-2">
                        <div>
                            <div class="flex items-center gap-1.5 mb-1">
                                <span class="font-mono text-[11px] font-bold bg-gray-100 px-2 py-0.5 rounded text-gray-800">
                                    {{ $order->order_code }}
                                </span>
                                <span class="text-[10px] text-gray-400">&bull; {{ $order->created_at->diffForHumans() }}</span>
                            </div>
                            <div class="text-xs text-gray-500">Kasir: {{ $order->user->name ?? 'Kasir' }}</div>
                        </div>

                        <div class="text-right">
                            <div class="font-bold text-sm text-emerald-700">Rp {{ number_format($order->total, 0, ',', '.') }}</div>
                            <a href="{{ route('orders.show', $order) }}" class="inline-block mt-0.5 text-[11px] font-semibold text-emerald-600 hover:underline">
                                Struk &rarr;
                            </a>
                        </div>
                    </div>
                @empty
                    <div class="py-6 text-center text-xs text-gray-400">
                        Belum ada transaksi order.
                    </div>
                @endforelse
            </div>

            <!-- Tablet & Desktop View (Table) -->
            <div class="hidden sm:block overflow-x-auto">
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
                                    <span class="font-mono text-xs bg-gray-100 px-2 py-1 rounded text-gray-800 font-bold">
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
            <div class="p-4 sm:p-5 border-b border-gray-100">
                <h2 class="font-bold text-gray-900 text-sm sm:text-base">Top 5 Produk Terlaris</h2>
                <p class="text-[11px] sm:text-xs text-gray-500">Total kuantitas terjual</p>
            </div>

            <div class="p-4 sm:p-5 flex-1 divide-y divide-gray-100">
                @forelse ($topProducts as $idx => $prod)
                    <div class="py-2.5 sm:py-3 first:pt-0 last:pb-0 flex items-center justify-between gap-2.5">
                        <div class="flex items-center gap-2.5 min-w-0">
                            <span class="w-6 h-6 rounded-full flex items-center justify-center text-xs font-bold shrink-0 {{ $idx === 0 ? 'bg-amber-100 text-amber-700' : ($idx === 1 ? 'bg-gray-200 text-gray-700' : ($idx === 2 ? 'bg-orange-100 text-orange-700' : 'bg-gray-100 text-gray-600')) }}">
                                {{ $idx + 1 }}
                            </span>
                            <div class="min-w-0">
                                <p class="font-semibold text-xs sm:text-sm text-gray-900 leading-snug truncate">{{ $prod->name }}</p>
                                <p class="text-[10px] sm:text-xs text-gray-400 truncate">{{ $prod->category->name ?? '-' }} &bull; Rp {{ number_format($prod->price, 0, ',', '.') }}</p>
                            </div>
                        </div>
                        <div class="text-right shrink-0">
                            <span class="inline-block px-2 py-0.5 text-[10px] sm:text-xs font-bold rounded-full bg-emerald-50 text-emerald-700 border border-emerald-200 whitespace-nowrap">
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
