<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 sm:gap-4">
            <div>
                <h1 class="text-xl sm:text-2xl font-bold text-gray-900 leading-tight">
                    Daftar Produk
                </h1>
                <p class="text-[11px] sm:text-xs text-gray-500 mt-0.5">
                    Katalog seluruh produk, stok, dan kategori makanan/minuman
                </p>
            </div>
            <div>
                <button type="button" @click="$dispatch('open-modal', 'modal-add-product')" class="w-full sm:w-auto inline-flex items-center justify-center gap-1.5 px-4 py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white font-semibold text-xs sm:text-sm shadow-xs transition active:scale-95">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                    <span>Tambah Produk Baru</span>
                </button>
            </div>
        </div>
    </x-slot>

    <!-- F4.2: Filter & Search Bar (Responsive Grid) -->
    <div class="bg-white p-3.5 sm:p-4 rounded-2xl border border-gray-200 shadow-2xs mb-4 sm:mb-6">
        <form method="GET" action="{{ route('products.index') }}" class="grid grid-cols-1 sm:grid-cols-12 gap-2.5 sm:gap-3 items-center">
            <!-- Search Input -->
            <div class="sm:col-span-6 relative">
                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-gray-400">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                </div>
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama produk..." class="w-full pl-9 pr-3 py-2 text-xs sm:text-sm rounded-xl border-gray-300 focus:border-emerald-500 focus:ring-emerald-500">
            </div>

            <!-- Category Dropdown -->
            <div class="sm:col-span-4">
                <select name="category_id" class="w-full py-2 text-xs sm:text-sm rounded-xl border-gray-300 focus:border-emerald-500 focus:ring-emerald-500">
                    <option value="">Semua Kategori</option>
                    @foreach ($categories as $cat)
                        <option value="{{ $cat->id }}" {{ request('category_id') == $cat->id ? 'selected' : '' }}>
                            {{ $cat->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <!-- Buttons -->
            <div class="sm:col-span-2 flex items-center gap-2">
                <button type="submit" class="flex-1 py-2 px-3 bg-emerald-600 hover:bg-emerald-700 text-white font-semibold text-xs rounded-xl transition text-center shadow-2xs active:scale-95">
                    Filter
                </button>
                @if (request()->hasAny(['search', 'category_id']))
                    <a href="{{ route('products.index') }}" class="py-2 px-3 bg-gray-100 hover:bg-gray-200 text-gray-600 font-semibold text-xs rounded-xl transition text-center active:scale-95">
                        Reset
                    </a>
                @endif
            </div>
        </form>
    </div>

    <!-- F4.1: Product Listing (Mobile Cards vs Tablet/Desktop Table) -->
    <div class="bg-white rounded-2xl border border-gray-200 shadow-2xs overflow-hidden">
        <!-- MOBILE VIEW: Cards List (sm:hidden) -->
        <div class="sm:hidden divide-y divide-gray-100">
            @forelse ($products as $prod)
                <div class="p-4 flex flex-col justify-between gap-3" x-data="{
                    openEditModal() {
                        $dispatch('open-modal', 'modal-edit-{{ $prod->id }}');
                    }
                }">
                    <div class="flex items-start justify-between gap-2">
                        <div>
                            <div class="flex items-center gap-1.5 mb-1">
                                <span class="px-2 py-0.5 text-[10px] font-bold rounded-md bg-blue-50 text-blue-700 border border-blue-200">
                                    {{ $prod->category->name ?? '-' }}
                                </span>
                                @if ($prod->is_featured)
                                    <span class="px-1.5 py-0.2 text-[9px] font-bold rounded-full bg-emerald-100 text-emerald-800">Unggulan</span>
                                @endif
                            </div>
                            <h3 class="font-bold text-sm text-gray-900 leading-snug">{{ $prod->name }}</h3>
                            @if ($prod->description)
                                <p class="text-xs text-gray-400 mt-0.5 line-clamp-1">{{ $prod->description }}</p>
                            @endif
                        </div>

                        <span class="px-2 py-0.5 text-xs font-bold rounded shrink-0 {{ $prod->stock < 10 ? 'bg-red-100 text-red-700' : 'bg-gray-100 text-gray-700' }}">
                            Stok: {{ $prod->stock }}
                        </span>
                    </div>

                    <div class="flex items-center justify-between pt-2 border-t border-gray-50">
                        <span class="font-extrabold text-sm text-emerald-700">
                            Rp {{ number_format($prod->price, 0, ',', '.') }}
                        </span>

                        <div class="flex items-center gap-2">
                            <button @click="openEditModal" class="px-3 py-1.5 rounded-lg bg-gray-100 hover:bg-emerald-50 text-gray-700 hover:text-emerald-700 text-xs font-semibold flex items-center gap-1 transition">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                                <span>Edit</span>
                            </button>

                            <form method="POST" action="{{ route('products.destroy', $prod) }}" onsubmit="return confirm('Hapus produk {{ $prod->name }}?');" class="inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="p-1.5 rounded-lg text-gray-400 hover:text-red-600 hover:bg-red-50 transition">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                </button>
                            </form>
                        </div>
                    </div>

                    <!-- Edit Modal Component for Mobile -->
                    <x-modal name="modal-edit-{{ $prod->id }}" focusable>
                        <form method="POST" action="{{ route('products.update', $prod) }}" class="p-5 sm:p-6 text-left">
                            @csrf
                            @method('PUT')
                            <h3 class="text-base sm:text-lg font-bold text-gray-900 mb-4">Edit: {{ $prod->name }}</h3>

                            <div class="space-y-3.5 text-xs sm:text-sm">
                                <div>
                                    <label class="block font-semibold text-gray-700 mb-1">Nama Produk</label>
                                    <input type="text" name="name" value="{{ $prod->name }}" required class="w-full rounded-xl border-gray-300">
                                </div>

                                <div>
                                    <label class="block font-semibold text-gray-700 mb-1">Kategori</label>
                                    <select name="category_id" required class="w-full rounded-xl border-gray-300">
                                        @foreach ($categories as $cat)
                                            <option value="{{ $cat->id }}" {{ $prod->category_id == $cat->id ? 'selected' : '' }}>
                                                {{ $cat->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="grid grid-cols-2 gap-3">
                                    <div>
                                        <label class="block font-semibold text-gray-700 mb-1">Harga (Rp)</label>
                                        <input type="number" name="price" value="{{ $prod->price }}" required min="0" class="w-full rounded-xl border-gray-300">
                                    </div>
                                    <div>
                                        <label class="block font-semibold text-gray-700 mb-1">Stok</label>
                                        <input type="number" name="stock" value="{{ $prod->stock }}" required min="0" class="w-full rounded-xl border-gray-300">
                                    </div>
                                </div>

                                <div>
                                    <label class="block font-semibold text-gray-700 mb-1">Deskripsi Singkat</label>
                                    <textarea name="description" rows="2" class="w-full rounded-xl border-gray-300">{{ $prod->description }}</textarea>
                                </div>

                                <div class="flex items-center pt-1">
                                    <input id="featured-mob-{{ $prod->id }}" type="checkbox" name="is_featured" value="1" {{ $prod->is_featured ? 'checked' : '' }} class="rounded border-gray-300 text-emerald-600 focus:ring-emerald-500">
                                    <label for="featured-mob-{{ $prod->id }}" class="ml-2 text-xs text-gray-700">Tampilkan di Produk Unggulan Landing Page</label>
                                </div>
                            </div>

                            <div class="mt-5 flex justify-end gap-2">
                                <button type="button" @click="$dispatch('close')" class="px-4 py-2 bg-gray-100 hover:bg-gray-200 text-gray-700 rounded-xl text-xs sm:text-sm font-medium">Batal</button>
                                <button type="submit" class="px-4 py-2 bg-emerald-600 hover:bg-emerald-700 text-white rounded-xl text-xs sm:text-sm font-semibold">Simpan Perubahan</button>
                            </div>
                        </form>
                    </x-modal>
                </div>
            @empty
                <div class="p-8 text-center text-xs text-gray-400">
                    Tidak ada produk yang cocok dengan filter pencarian.
                </div>
            @endforelse
        </div>

        <!-- TABLET & DESKTOP VIEW: Full Table (hidden sm:block) -->
        <div class="hidden sm:block overflow-x-auto">
            <table class="w-full text-left text-sm text-gray-600">
                <thead class="bg-gray-50 text-xs uppercase font-semibold text-gray-500 border-b border-gray-100">
                    <tr>
                        <th class="px-5 py-3">Nama Produk</th>
                        <th class="px-5 py-3">Kategori</th>
                        <th class="px-5 py-3">Harga</th>
                        <th class="px-5 py-3">Stok</th>
                        <th class="px-5 py-3">Unggulan</th>
                        <th class="px-5 py-3 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse ($products as $prod)
                        <tr class="hover:bg-gray-50/75 transition">
                            <td class="px-5 py-3.5">
                                <div class="font-semibold text-gray-900">{{ $prod->name }}</div>
                                @if ($prod->description)
                                    <div class="text-xs text-gray-400 line-clamp-1">{{ $prod->description }}</div>
                                @endif
                            </td>
                            <td class="px-5 py-3.5">
                                <span class="px-2.5 py-0.5 text-xs font-medium rounded-full bg-blue-50 text-blue-700 border border-blue-200">
                                    {{ $prod->category->name ?? '-' }}
                                </span>
                            </td>
                            <td class="px-5 py-3.5 font-bold text-gray-900">
                                Rp {{ number_format($prod->price, 0, ',', '.') }}
                            </td>
                            <td class="px-5 py-3.5">
                                <span class="px-2 py-0.5 text-xs font-semibold rounded {{ $prod->stock < 10 ? 'bg-red-100 text-red-700' : 'bg-gray-100 text-gray-700' }}">
                                    {{ $prod->stock }} unit
                                </span>
                            </td>
                            <td class="px-5 py-3.5">
                                @if ($prod->is_featured)
                                    <span class="px-2 py-0.5 text-xs font-semibold rounded-full bg-emerald-100 text-emerald-800">Ya</span>
                                @else
                                    <span class="text-xs text-gray-400">-</span>
                                @endif
                            </td>
                            <td class="px-5 py-3.5 text-right">
                                <div class="flex items-center justify-end gap-2" x-data="{
                                    openEditModal() {
                                        $dispatch('open-modal', 'modal-edit-{{ $prod->id }}');
                                    }
                                }">
                                    <button @click="openEditModal" class="p-1.5 text-gray-500 hover:text-emerald-600 hover:bg-emerald-50 rounded-lg transition" title="Edit Produk">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                                    </button>

                                    <form method="POST" action="{{ route('products.destroy', $prod) }}" onsubmit="return confirm('Yakin ingin menghapus produk ini?');" class="inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="p-1.5 text-gray-500 hover:text-red-600 hover:bg-red-50 rounded-lg transition" title="Hapus Produk">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                        </button>
                                    </form>

                                    <!-- Edit Modal Component for Desktop -->
                                    <x-modal name="modal-edit-{{ $prod->id }}" focusable>
                                        <form method="POST" action="{{ route('products.update', $prod) }}" class="p-6 text-left">
                                            @csrf
                                            @method('PUT')
                                            <h3 class="text-lg font-bold text-gray-900 mb-4">Edit Produk: {{ $prod->name }}</h3>

                                            <div class="space-y-4 text-sm">
                                                <div>
                                                    <label class="block font-medium text-gray-700 mb-1">Nama Produk</label>
                                                    <input type="text" name="name" value="{{ $prod->name }}" required class="w-full rounded-lg border-gray-300">
                                                </div>

                                                <div>
                                                    <label class="block font-medium text-gray-700 mb-1">Kategori</label>
                                                    <select name="category_id" required class="w-full rounded-lg border-gray-300">
                                                        @foreach ($categories as $cat)
                                                            <option value="{{ $cat->id }}" {{ $prod->category_id == $cat->id ? 'selected' : '' }}>
                                                                {{ $cat->name }}
                                                            </option>
                                                        @endforeach
                                                    </select>
                                                </div>

                                                <div class="grid grid-cols-2 gap-3">
                                                    <div>
                                                        <label class="block font-medium text-gray-700 mb-1">Harga (Rp)</label>
                                                        <input type="number" name="price" value="{{ $prod->price }}" required min="0" class="w-full rounded-lg border-gray-300">
                                                    </div>
                                                    <div>
                                                        <label class="block font-medium text-gray-700 mb-1">Stok</label>
                                                        <input type="number" name="stock" value="{{ $prod->stock }}" required min="0" class="w-full rounded-lg border-gray-300">
                                                    </div>
                                                </div>

                                                <div>
                                                    <label class="block font-medium text-gray-700 mb-1">Deskripsi Singkat</label>
                                                    <textarea name="description" rows="2" class="w-full rounded-lg border-gray-300">{{ $prod->description }}</textarea>
                                                </div>

                                                <div class="flex items-center">
                                                    <input id="featured-desk-{{ $prod->id }}" type="checkbox" name="is_featured" value="1" {{ $prod->is_featured ? 'checked' : '' }} class="rounded border-gray-300 text-emerald-600 focus:ring-emerald-500">
                                                    <label for="featured-desk-{{ $prod->id }}" class="ml-2 text-sm text-gray-700">Tampilkan di Produk Unggulan Landing Page</label>
                                                </div>
                                            </div>

                                            <div class="mt-6 flex justify-end gap-3">
                                                <button type="button" @click="$dispatch('close')" class="px-4 py-2 bg-gray-100 hover:bg-gray-200 text-gray-700 rounded-lg text-sm font-medium">Batal</button>
                                                <button type="submit" class="px-4 py-2 bg-emerald-600 hover:bg-emerald-700 text-white rounded-lg text-sm font-semibold">Simpan Perubahan</button>
                                            </div>
                                        </form>
                                    </x-modal>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-5 py-8 text-center text-gray-400">
                                Tidak ada produk yang sesuai kriteria pencarian.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($products->hasPages())
            <div class="px-4 sm:px-5 py-3 border-t border-gray-100">
                {{ $products->links() }}
            </div>
        @endif
    </div>

    <!-- Add Product Modal (Bonus CRUD) -->
    <x-modal name="modal-add-product" focusable>
        <form method="POST" action="{{ route('products.store') }}" class="p-5 sm:p-6">
            @csrf
            <h3 class="text-base sm:text-lg font-bold text-gray-900 mb-4">Tambah Produk Baru</h3>

            <div class="space-y-3.5 text-xs sm:text-sm">
                <div>
                    <label class="block font-semibold text-gray-700 mb-1">Nama Produk</label>
                    <input type="text" name="name" required placeholder="Contoh: Es Cincau Susu" class="w-full rounded-xl border-gray-300">
                </div>

                <div>
                    <label class="block font-semibold text-gray-700 mb-1">Kategori</label>
                    <select name="category_id" required class="w-full rounded-xl border-gray-300">
                        <option value="">-- Pilih Kategori --</option>
                        @foreach ($categories as $cat)
                            <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block font-semibold text-gray-700 mb-1">Harga (Rp)</label>
                        <input type="number" name="price" required min="0" placeholder="10000" class="w-full rounded-xl border-gray-300">
                    </div>
                    <div>
                        <label class="block font-semibold text-gray-700 mb-1">Stok Awal</label>
                        <input type="number" name="stock" required min="0" value="50" class="w-full rounded-xl border-gray-300">
                    </div>
                </div>

                <div>
                    <label class="block font-semibold text-gray-700 mb-1">Deskripsi Singkat</label>
                    <textarea name="description" rows="2" placeholder="Keterangan singkat..." class="w-full rounded-xl border-gray-300"></textarea>
                </div>

                <div class="flex items-center pt-1">
                    <input id="add-featured" type="checkbox" name="is_featured" value="1" class="rounded border-gray-300 text-emerald-600 focus:ring-emerald-500">
                    <label for="add-featured" class="ml-2 text-xs text-gray-700">Tampilkan di Produk Unggulan Landing Page</label>
                </div>
            </div>

            <div class="mt-5 flex justify-end gap-2">
                <button type="button" @click="$dispatch('close')" class="px-4 py-2 bg-gray-100 hover:bg-gray-200 text-gray-700 rounded-xl text-xs sm:text-sm font-medium">Batal</button>
                <button type="submit" class="px-4 py-2 bg-emerald-600 hover:bg-emerald-700 text-white rounded-xl text-xs sm:text-sm font-semibold">Simpan Produk</button>
            </div>
        </form>
    </x-modal>
</x-app-layout>
