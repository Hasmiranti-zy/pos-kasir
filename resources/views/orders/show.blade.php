<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 sm:gap-4 print:hidden">
            <div>
                <div class="flex items-center gap-1.5 text-xs text-gray-500 mb-1">
                    <a href="{{ route('orders.index') }}" class="hover:text-gray-800 underline">&larr; Riwayat Order</a>
                    <span>/</span>
                    <span class="font-bold text-gray-700">{{ $order->order_code }}</span>
                </div>
                <h1 class="text-xl sm:text-2xl font-bold text-gray-900 leading-tight">
                    Struk Transaksi
                </h1>
            </div>
            <div class="flex items-center gap-2">
                <a href="{{ route('kasir.index') }}" class="flex-1 sm:flex-initial text-center px-3.5 py-2 rounded-xl bg-gray-100 hover:bg-gray-200 text-gray-700 font-semibold text-xs transition active:scale-95">
                    + Order Baru
                </a>
                <button type="button" onclick="window.print()" class="flex-1 sm:flex-initial inline-flex items-center justify-center gap-1.5 px-4 py-2 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white font-semibold text-xs sm:text-sm shadow-xs transition active:scale-95">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/></svg>
                    <span>Cetak Struk</span>
                </button>
            </div>
        </div>
    </x-slot>

    <!-- F6.2 & F6.3: Printable Thermal Receipt Container -->
    <div class="w-full max-w-sm sm:max-w-md mx-auto my-2 sm:my-4">
        <!-- Receipt Card -->
        <div class="bg-white p-5 sm:p-7 rounded-2xl border border-gray-200 shadow-sm print:shadow-none print:border-none print:p-0 print:m-0" id="receipt">
            <!-- Receipt Header -->
            <div class="text-center pb-3 sm:pb-4 border-b border-dashed border-gray-300">
                <div class="inline-flex items-center justify-center w-9 h-9 sm:w-10 sm:h-10 rounded-full bg-emerald-100 text-emerald-700 font-black text-base sm:text-lg mb-1.5">
                    WP
                </div>
                <h2 class="text-lg sm:text-xl font-black text-gray-900 tracking-tight">WARUNG POS</h2>
                <p class="text-[11px] sm:text-xs text-gray-500 mt-0.5">Jl. Kampus Merdeka No. 12, Cloud Lab</p>
                <p class="text-[11px] sm:text-xs text-gray-500">Telp: 0812-3456-7890</p>
            </div>

            <!-- Receipt Meta Info -->
            <div class="py-2.5 sm:py-3 border-b border-dashed border-gray-300 text-[11px] sm:text-xs text-gray-600 space-y-1">
                <div class="flex justify-between">
                    <span>No. Struk:</span>
                    <span class="font-mono font-bold text-gray-900">{{ $order->order_code }}</span>
                </div>
                <div class="flex justify-between">
                    <span>Tanggal:</span>
                    <span>{{ $order->created_at->format('d/m/Y H:i:s') }}</span>
                </div>
                <div class="flex justify-between">
                    <span>Kasir:</span>
                    <span class="font-medium text-gray-800">{{ $order->user->name ?? 'Kasir' }}</span>
                </div>
            </div>

            <!-- Items List -->
            <div class="py-2.5 sm:py-3 border-b border-dashed border-gray-300">
                <table class="w-full text-[11px] sm:text-xs">
                    <thead>
                        <tr class="text-gray-400 border-b border-gray-100 pb-1">
                            <th class="text-left font-normal pb-1">Item</th>
                            <th class="text-center font-normal pb-1">Qty</th>
                            <th class="text-right font-normal pb-1">Harga</th>
                            <th class="text-right font-normal pb-1">Total</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-50">
                        @foreach ($order->items as $item)
                            <tr>
                                <td class="py-1.5 text-gray-900 font-medium">
                                    {{ $item->product->name ?? 'Produk' }}
                                </td>
                                <td class="py-1.5 text-center text-gray-600">
                                    {{ $item->quantity }}
                                </td>
                                <td class="py-1.5 text-right text-gray-500">
                                    {{ number_format($item->price, 0, ',', '.') }}
                                </td>
                                <td class="py-1.5 text-right font-bold text-gray-900">
                                    {{ number_format($item->subtotal, 0, ',', '.') }}
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <!-- Totals & Payment Summary -->
            <div class="py-2.5 sm:py-3 border-b border-dashed border-gray-300 text-[11px] sm:text-xs space-y-1.5">
                <div class="flex justify-between text-gray-600">
                    <span>Total Item:</span>
                    <span>{{ $order->items->sum('quantity') }} pcs</span>
                </div>
                <div class="flex justify-between text-sm sm:text-base font-black text-gray-900 pt-1 border-t border-gray-100">
                    <span>TOTAL:</span>
                    <span>Rp {{ number_format($order->total, 0, ',', '.') }}</span>
                </div>
                <div class="flex justify-between text-gray-700">
                    <span>TUNAI (DIBAYAR):</span>
                    <span class="font-semibold">Rp {{ number_format($order->paid, 0, ',', '.') }}</span>
                </div>
                <div class="flex justify-between text-emerald-800 font-bold">
                    <span>KEMBALIAN:</span>
                    <span>Rp {{ number_format($order->change, 0, ',', '.') }}</span>
                </div>
            </div>

            <!-- Receipt Footer Note -->
            <div class="text-center pt-3 sm:pt-4 text-[10px] sm:text-[11px] text-gray-500 space-y-0.5">
                <p class="font-medium text-gray-700">Terima kasih atas kunjungan Anda!</p>
                <p>Barang yang sudah dibeli tidak dapat ditukar.</p>
                <p class="text-[9px] text-gray-400 font-mono mt-2">-- Layanan POS Cloud Sederhana --</p>
            </div>
        </div>

        <!-- Quick Action Buttons Below Receipt -->
        <div class="mt-3 sm:mt-4 flex flex-col sm:flex-row gap-2 print:hidden">
            <a href="{{ route('kasir.index') }}" class="flex-1 py-3 px-4 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-xs sm:text-sm text-center transition shadow-xs active:scale-95">
                &larr; Buat Transaksi Baru
            </a>
            <button type="button" onclick="window.print()" class="py-3 px-4 rounded-xl bg-white hover:bg-gray-50 text-gray-700 border border-gray-300 font-semibold text-xs sm:text-sm transition active:scale-95">
                Cetak Struk (Print)
            </button>
        </div>
    </div>

    <!-- Print Media Styling -->
    <style>
        @media print {
            body {
                background: white !important;
                color: black !important;
            }
            nav, header, footer, .print\:hidden {
                display: none !important;
            }
            main {
                padding: 0 !important;
                margin: 0 !important;
                max-width: 100% !important;
            }
            #receipt {
                border: none !important;
                box-shadow: none !important;
                padding: 0 !important;
                max-width: 80mm !important;
                margin: 0 auto !important;
            }
        }
    </style>
</x-app-layout>
