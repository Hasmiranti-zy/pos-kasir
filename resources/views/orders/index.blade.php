<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <h1 class="text-2xl font-bold text-gray-900 leading-tight">
                    Riwayat Transaksi Order
                </h1>
                <p class="text-xs text-gray-500 mt-0.5">
                    Daftar seluruh transaksi yang berhasil diproses oleh kasir
                </p>
            </div>
            <div>
                <a href="{{ route('kasir.index') }}" class="inline-flex items-center gap-1.5 px-4 py-2 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white font-semibold text-sm shadow-xs transition">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                    <span>Order Baru</span>
                </a>
            </div>
        </div>
    </x-slot>

    <!-- F6.1: Orders Table with Pagination -->
    <div class="bg-white rounded-2xl border border-gray-200 shadow-2xs overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm text-gray-600">
                <thead class="bg-gray-50 text-xs uppercase font-semibold text-gray-500 border-b border-gray-100">
                    <tr>
                        <th class="px-5 py-3">Kode Order</th>
                        <th class="px-5 py-3">Tanggal &amp; Waktu</th>
                        <th class="px-5 py-3">Kasir</th>
                        <th class="px-5 py-3">Total Item</th>
                        <th class="px-5 py-3">Total Belanja</th>
                        <th class="px-5 py-3">Tunai / Kembali</th>
                        <th class="px-5 py-3 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse ($orders as $order)
                        <tr class="hover:bg-gray-50/75 transition">
                            <td class="px-5 py-4 font-medium text-gray-900">
                                <span class="font-mono text-xs bg-gray-100 px-2.5 py-1 rounded text-gray-800 font-bold">
                                    {{ $order->order_code }}
                                </span>
                            </td>
                            <td class="px-5 py-4 text-xs text-gray-600">
                                <div>{{ $order->created_at->translatedFormat('d M Y') }}</div>
                                <div class="text-gray-400">{{ $order->created_at->format('H:i') }} WIB ({{ $order->created_at->diffForHumans() }})</div>
                            </td>
                            <td class="px-5 py-4 text-xs text-gray-700">
                                <span class="inline-flex items-center gap-1">
                                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                                    {{ $order->user->name ?? 'Kasir' }}
                                </span>
                            </td>
                            <td class="px-5 py-4 text-xs text-gray-600">
                                {{ $order->items->sum('quantity') }} porsi/item
                            </td>
                            <td class="px-5 py-4 font-extrabold text-emerald-700">
                                Rp {{ number_format($order->total, 0, ',', '.') }}
                            </td>
                            <td class="px-5 py-4 text-xs text-gray-500">
                                <div>Bayar: Rp {{ number_format($order->paid, 0, ',', '.') }}</div>
                                <div>Kembali: Rp {{ number_format($order->change, 0, ',', '.') }}</div>
                            </td>
                            <td class="px-5 py-4 text-right">
                                <a href="{{ route('orders.show', $order) }}" class="inline-flex items-center gap-1 px-3 py-1.5 rounded-lg bg-gray-100 hover:bg-emerald-50 hover:text-emerald-700 text-xs font-semibold text-gray-700 transition">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                                    <span>Struk</span>
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-5 py-12 text-center text-gray-400">
                                Belum ada riwayat transaksi order.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($orders->hasPages())
            <div class="px-5 py-3 border-t border-gray-100">
                {{ $orders->links() }}
            </div>
        @endif
    </div>
</x-app-layout>
