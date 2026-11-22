<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <h1 class="text-2xl font-bold text-gray-900 leading-tight">
                    Mesin Kasir (Point of Sale)
                </h1>
                <p class="text-xs text-gray-500 mt-0.5">
                    Pilih produk, kelola keranjang belanja, dan proses pembayaran tunai
                </p>
            </div>
            <div class="flex items-center gap-2">
                <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg bg-emerald-50 text-emerald-800 text-xs font-semibold border border-emerald-200">
                    <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span>
                    Kasir Aktif: {{ Auth::user()->name }}
                </span>
            </div>
        </div>
    </x-slot>

    <!-- Alpine.js POS Component -->
    <div x-data="posApp()" class="grid grid-cols-1 lg:grid-cols-12 gap-6">
        <!-- LEFT COLUMN: Catalog (Filters, Search, Product Grid) (cols 7) -->
        <div class="lg:col-span-7 xl:col-span-8 flex flex-col gap-4">
            <!-- Search & Category Filters (F5.2) -->
            <div class="bg-white p-4 rounded-2xl border border-gray-200 shadow-2xs space-y-3">
                <!-- Search Box -->
                <div class="relative">
                    <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-gray-400">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                    </div>
                    <input type="text"
                           x-model="searchQuery"
                           placeholder="Ketik nama produk untuk mencari cepat..."
                           class="w-full pl-10 pr-4 py-2.5 text-sm rounded-xl border-gray-300 focus:border-emerald-500 focus:ring-emerald-500 shadow-2xs">
                    <button type="button"
                            x-show="searchQuery.length > 0"
                            @click="searchQuery = ''"
                            class="absolute inset-y-0 right-0 pr-3 flex items-center text-xs text-gray-400 hover:text-gray-600">
                        Hapus
                    </button>
                </div>

                <!-- Category Pills -->
                <div class="flex items-center gap-2 overflow-x-auto pb-1 text-xs font-medium no-scrollbar">
                    <button type="button"
                            @click="selectedCategory = 'all'"
                            :class="selectedCategory === 'all' ? 'bg-emerald-600 text-white shadow-xs' : 'bg-gray-100 text-gray-700 hover:bg-gray-200'"
                            class="px-3.5 py-1.5 rounded-lg whitespace-nowrap transition">
                        Semua Kategori (<span x-text="products.length"></span>)
                    </button>
                    @foreach ($categories as $cat)
                        <button type="button"
                                @click="selectedCategory = '{{ $cat->id }}'"
                                :class="selectedCategory === '{{ $cat->id }}' ? 'bg-emerald-600 text-white shadow-xs' : 'bg-gray-100 text-gray-700 hover:bg-gray-200'"
                                class="px-3.5 py-1.5 rounded-lg whitespace-nowrap transition">
                            {{ $cat->name }}
                        </button>
                    @endforeach
                </div>
            </div>

            <!-- Product Grid (F5.1) -->
            <div class="grid grid-cols-2 sm:grid-cols-3 xl:grid-cols-4 gap-3.5">
                <template x-for="product in filteredProducts" :key="product.id">
                    <div @click="addToCart(product)"
                         class="bg-white rounded-xl border border-gray-200 p-3.5 cursor-pointer hover:border-emerald-500 hover:shadow-md transition flex flex-col justify-between select-none group relative overflow-hidden"
                         :class="{'opacity-50 pointer-events-none': product.stock <= 0}">
                        <div>
                            <div class="flex items-center justify-between mb-1.5">
                                <span class="text-[10px] uppercase font-bold tracking-wider px-2 py-0.5 rounded-md bg-emerald-50 text-emerald-700" x-text="product.category.name"></span>
                                <span class="text-[11px] font-medium"
                                      :class="product.stock <= 5 ? 'text-red-500 font-bold' : 'text-gray-400'"
                                      x-text="'Stok: ' + product.stock"></span>
                            </div>
                            <h3 class="font-bold text-sm text-gray-900 group-hover:text-emerald-700 transition leading-snug line-clamp-2" x-text="product.name"></h3>
                        </div>

                        <div class="mt-3 pt-2 border-t border-gray-100 flex items-center justify-between">
                            <span class="font-extrabold text-sm text-emerald-700" x-text="formatRupiah(product.price)"></span>
                            <span class="w-6 h-6 rounded-md bg-emerald-50 group-hover:bg-emerald-600 group-hover:text-white text-emerald-600 flex items-center justify-center text-xs font-bold transition">
                                +
                            </span>
                        </div>
                    </div>
                </template>

                <div x-show="filteredProducts.length === 0" class="col-span-full py-12 text-center text-gray-400 bg-white rounded-2xl border border-dashed border-gray-200">
                    <svg class="w-10 h-10 mx-auto text-gray-300 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.172 16.172a4 4 0 015.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    <p class="text-sm font-medium">Tidak ada produk yang cocok dengan pencarian.</p>
                </div>
            </div>
        </div>

        <!-- RIGHT COLUMN: Cart Panel (cols 5) (F5.3, F5.4, F5.5, F5.6) -->
        <div class="lg:col-span-5 xl:col-span-4">
            <div class="bg-white rounded-2xl border border-gray-200 shadow-2xs p-5 sticky top-20 flex flex-col max-h-[calc(100vh-6rem)]">
                <!-- Cart Header -->
                <div class="flex items-center justify-between pb-3 border-b border-gray-100">
                    <div>
                        <h2 class="font-bold text-gray-900 text-base">Keranjang Pesanan</h2>
                        <p class="text-xs text-gray-500" x-text="cartTotalItems + ' item dipilih'"></p>
                    </div>
                    <button type="button"
                            x-show="cart.length > 0"
                            @click="clearCart()"
                            class="text-xs text-red-500 hover:text-red-700 font-medium">
                        Kosongkan
                    </button>
                </div>

                <!-- Cart Items List (F5.3) -->
                <div class="flex-1 overflow-y-auto divide-y divide-gray-100 my-2 pr-1 min-h-[160px] max-h-[300px]">
                    <template x-for="(item, index) in cart" :key="item.id">
                        <div class="py-2.5 flex items-center justify-between gap-2">
                            <div class="flex-1 min-w-0">
                                <h4 class="font-semibold text-xs text-gray-900 truncate" x-text="item.name"></h4>
                                <div class="text-[11px] text-gray-500" x-text="formatRupiah(item.price) + ' &times; ' + item.quantity"></div>
                            </div>

                            <!-- Qty Buttons -->
                            <div class="flex items-center gap-1.5">
                                <button type="button"
                                        @click="decreaseQty(index)"
                                        class="w-6 h-6 rounded bg-gray-100 hover:bg-gray-200 text-gray-700 font-bold text-xs flex items-center justify-center transition">
                                    -
                                </button>
                                <span class="w-6 text-center text-xs font-bold text-gray-900" x-text="item.quantity"></span>
                                <button type="button"
                                        @click="increaseQty(index)"
                                        :disabled="item.quantity >= item.stock"
                                        :class="item.quantity >= item.stock ? 'opacity-40 cursor-not-allowed' : 'hover:bg-gray-200'"
                                        class="w-6 h-6 rounded bg-gray-100 text-gray-700 font-bold text-xs flex items-center justify-center transition">
                                    +
                                </button>
                            </div>

                            <!-- Subtotal & Delete -->
                            <div class="text-right pl-2">
                                <div class="text-xs font-bold text-gray-900" x-text="formatRupiah(item.price * item.quantity)"></div>
                                <button type="button" @click="removeItem(index)" class="text-[10px] text-red-400 hover:text-red-600">
                                    Hapus
                                </button>
                            </div>
                        </div>
                    </template>

                    <!-- Empty State -->
                    <div x-show="cart.length === 0" class="py-12 text-center text-gray-400">
                        <svg class="w-10 h-10 mx-auto text-gray-300 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/></svg>
                        <p class="text-xs font-medium">Keranjang masih kosong</p>
                        <p class="text-[11px] text-gray-400 mt-0.5">Klik produk di katalog untuk menambahkan</p>
                    </div>
                </div>

                <!-- Checkout Form (F5.4, F5.5, F5.6, F5.7) -->
                <form method="POST" action="{{ route('kasir.store') }}" @submit="return validateCheckout($event)" class="border-t border-gray-100 pt-3 space-y-3">
                    @csrf

                    <!-- Hidden Cart Inputs for Laravel Controller -->
                    <template x-for="(item, index) in cart" :key="item.id">
                        <div>
                            <input type="hidden" :name="'items[' + index + '][id]'" :value="item.id">
                            <input type="hidden" :name="'items[' + index + '][quantity]'" :value="item.quantity">
                        </div>
                    </template>

                    <!-- Total Amount Display -->
                    <div class="flex items-baseline justify-between bg-gray-50 p-3 rounded-xl border border-gray-100">
                        <span class="text-xs font-semibold text-gray-600 uppercase tracking-wide">Total Tagihan:</span>
                        <span class="text-xl font-black text-emerald-700" x-text="formatRupiah(totalAmount)"></span>
                    </div>

                    <!-- Payment Cash Input -->
                    <div>
                        <label class="block text-xs font-semibold text-gray-700 mb-1">Uang Tunai Dibayar (Rp):</label>
                        <div class="relative">
                            <span class="absolute inset-y-0 left-0 pl-3 flex items-center text-xs font-bold text-gray-400 pointer-events-none">Rp</span>
                            <input type="number"
                                   name="paid"
                                   x-model.number="paidAmount"
                                   placeholder="0"
                                   min="0"
                                   class="w-full pl-9 pr-3 py-2 text-sm font-bold text-gray-900 rounded-xl border-gray-300 focus:border-emerald-500 focus:ring-emerald-500">
                        </div>
                    </div>

                    <!-- Quick Preset Cash Buttons -->
                    <div class="grid grid-cols-4 gap-1.5 text-[11px]">
                        <button type="button" @click="setExactPaid()" class="py-1 px-1.5 bg-gray-100 hover:bg-emerald-100 hover:text-emerald-800 rounded font-semibold text-gray-700 transition text-center truncate">
                            Uang Pas
                        </button>
                        <button type="button" @click="addPaid(10000)" class="py-1 px-1.5 bg-gray-100 hover:bg-emerald-100 hover:text-emerald-800 rounded font-medium text-gray-700 transition text-center truncate">
                            +10 rb
                        </button>
                        <button type="button" @click="addPaid(50000)" class="py-1 px-1.5 bg-gray-100 hover:bg-emerald-100 hover:text-emerald-800 rounded font-medium text-gray-700 transition text-center truncate">
                            +50 rb
                        </button>
                        <button type="button" @click="addPaid(100000)" class="py-1 px-1.5 bg-gray-100 hover:bg-emerald-100 hover:text-emerald-800 rounded font-medium text-gray-700 transition text-center truncate">
                            +100 rb
                        </button>
                    </div>

                    <!-- Change Calculation Box -->
                    <div class="p-2.5 rounded-xl border text-xs"
                         :class="paidAmount >= totalAmount && totalAmount > 0 ? 'bg-emerald-50 border-emerald-200 text-emerald-800' : (paidAmount > 0 ? 'bg-red-50 border-red-200 text-red-700' : 'bg-gray-50 border-gray-200 text-gray-500')">
                        <div class="flex items-center justify-between">
                            <span class="font-medium" x-text="paidAmount >= totalAmount ? 'Kembalian:' : 'Kurang:'"></span>
                            <span class="font-extrabold text-sm" x-text="paidAmount >= totalAmount ? formatRupiah(paidAmount - totalAmount) : formatRupiah(totalAmount - paidAmount)"></span>
                        </div>
                    </div>

                    <!-- Checkout Button (F5.6) -->
                    <button type="submit"
                            :disabled="cart.length === 0 || paidAmount < totalAmount"
                            :class="cart.length === 0 || paidAmount < totalAmount ? 'bg-gray-300 text-gray-500 cursor-not-allowed' : 'bg-emerald-600 hover:bg-emerald-700 text-white shadow-md hover:shadow-lg'"
                            class="w-full py-3 px-4 rounded-xl font-bold text-sm transition flex items-center justify-center gap-2">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                        <span>Selesaikan Transaksi (Bayar)</span>
                    </button>
                </form>
            </div>
        </div>
    </div>

    <!-- Alpine.js POS logic script -->
    <script>
        function posApp() {
            return {
                products: @json($products),
                searchQuery: '',
                selectedCategory: 'all',
                cart: [],
                paidAmount: 0,

                get filteredProducts() {
                    let list = this.products;

                    if (this.selectedCategory !== 'all') {
                        list = list.filter(p => p.category_id == this.selectedCategory);
                    }

                    if (this.searchQuery.trim() !== '') {
                        const q = this.searchQuery.toLowerCase();
                        list = list.filter(p => p.name.toLowerCase().includes(q));
                    }

                    return list;
                },

                get totalAmount() {
                    return this.cart.reduce((sum, item) => sum + (item.price * item.quantity), 0);
                },

                get cartTotalItems() {
                    return this.cart.reduce((sum, item) => sum + item.quantity, 0);
                },

                addToCart(product) {
                    if (product.stock <= 0) {
                        alert('Stok produk ini habis.');
                        return;
                    }

                    const existingIndex = this.cart.findIndex(i => i.id === product.id);
                    if (existingIndex > -1) {
                        if (this.cart[existingIndex].quantity < product.stock) {
                            this.cart[existingIndex].quantity++;
                        } else {
                            alert('Kuantitas melebihi sisa stok yang tersedia (' + product.stock + ').');
                        }
                    } else {
                        this.cart.push({
                            id: product.id,
                            name: product.name,
                            price: product.price,
                            stock: product.stock,
                            quantity: 1
                        });
                    }
                },

                increaseQty(index) {
                    const item = this.cart[index];
                    if (item.quantity < item.stock) {
                        item.quantity++;
                    }
                },

                decreaseQty(index) {
                    if (this.cart[index].quantity > 1) {
                        this.cart[index].quantity--;
                    } else {
                        this.removeItem(index);
                    }
                },

                removeItem(index) {
                    this.cart.splice(index, 1);
                },

                clearCart() {
                    if (confirm('Kosongkan semua produk dari keranjang?')) {
                        this.cart = [];
                        this.paidAmount = 0;
                    }
                },

                setExactPaid() {
                    this.paidAmount = this.totalAmount;
                },

                addPaid(nominal) {
                    this.paidAmount = (this.paidAmount || 0) + nominal;
                },

                formatRupiah(number) {
                    return 'Rp ' + new Intl.NumberFormat('id-ID').format(number || 0);
                },

                validateCheckout(e) {
                    if (this.cart.length === 0) {
                        e.preventDefault();
                        alert('Keranjang belanja masih kosong.');
                        return false;
                    }

                    if (this.paidAmount < this.totalAmount) {
                        e.preventDefault();
                        alert('Nominal uang dibayar masih kurang!');
                        return false;
                    }

                    return true;
                }
            };
        }
    </script>
</x-app-layout>
