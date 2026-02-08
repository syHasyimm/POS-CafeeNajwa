<x-admin-layout>
    <x-slot name="header">Point of Sale</x-slot>

    <!-- Toast Notification -->
    <div x-data="{ show: false, message: '', type: 'success' }" 
         x-on:show-toast.window="show = true; message = $event.detail.message; type = $event.detail.type; setTimeout(() => show = false, 4000)"
         x-show="show"
         x-transition:enter="transition ease-out duration-300"
         x-transition:enter-start="opacity-0 translate-y-2"
         x-transition:enter-end="opacity-100 translate-y-0"
         x-transition:leave="transition ease-in duration-200"
         x-transition:leave-start="opacity-100 translate-y-0"
         x-transition:leave-end="opacity-0 translate-y-2"
         class="fixed top-5 right-5 z-50 max-w-sm w-full"
         style="display: none;">
        <div :class="{
            'bg-emerald-500': type === 'success',
            'bg-red-500': type === 'error',
            'bg-amber-500': type === 'warning',
            'bg-blue-500': type === 'info'
        }" class="rounded-xl shadow-2xl p-4 text-white">
            <div class="flex items-center space-x-3">
                <!-- Icon -->
                <div class="flex-shrink-0">
                    <template x-if="type === 'success'">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                    </template>
                    <template x-if="type === 'error'">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                    </template>
                    <template x-if="type === 'warning'">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path>
                        </svg>
                    </template>
                    <template x-if="type === 'info'">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                    </template>
                </div>
                <!-- Message -->
                <p class="text-sm font-medium" x-text="message"></p>
                <!-- Close Button -->
                <button @click="show = false" class="ml-auto flex-shrink-0 hover:bg-white/20 rounded-lg p-1 transition-colors">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                    </svg>
                </button>
            </div>
        </div>
    </div>

    <div class="flex flex-col lg:flex-row gap-6 h-[calc(100vh-10rem)]" x-data="posApp()">
        <!-- Left Side - Products -->
        <div class="lg:w-2/3 flex flex-col">
            <!-- Table Selection -->
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-4 mb-4">
                <div class="flex items-center justify-between">
                    <div class="flex items-center space-x-4">
                        <label class="text-sm font-medium text-gray-700">Pilih Meja:</label>
                        <select x-model="selectedTable" @change="updateTable()" class="px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-500 focus:border-transparent">
                            <option value="">-- Pilih Meja --</option>
                            @foreach($tables ?? [] as $table)
                                @if($table->status === 'available')
                                <option value="{{ $table->id }}">{{ $table->number }} ({{ $table->capacity }} kursi)</option>
                                @endif
                            @endforeach
                        </select>
                    </div>
                    <div class="text-sm text-gray-500">
                        <span class="font-medium">Kasir:</span> {{ Auth::user()->name ?? 'User' }}
                    </div>
                </div>
            </div>

            <!-- Category Tabs -->
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-4 mb-4">
                <div class="flex items-center space-x-2 overflow-x-auto pb-2">
                    <button @click="activeCategory = 'all'" 
                        :class="activeCategory === 'all' ? 'bg-emerald-600 text-white' : 'bg-gray-100 text-gray-700 hover:bg-gray-200'"
                        class="px-4 py-2 rounded-lg font-medium whitespace-nowrap transition-colors">
                        Semua
                    </button>
                    @foreach($categories ?? [] as $category)
                    <button @click="activeCategory = '{{ $category->id }}'" 
                        :class="activeCategory === '{{ $category->id }}' ? 'bg-emerald-600 text-white' : 'bg-gray-100 text-gray-700 hover:bg-gray-200'"
                        class="px-4 py-2 rounded-lg font-medium whitespace-nowrap transition-colors">
                        {{ $category->name }}
                    </button>
                    @endforeach
                </div>
            </div>

            <!-- Products Grid -->
            <div class="flex-1 bg-white rounded-2xl shadow-sm border border-gray-100 p-4 overflow-y-auto">
                <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 gap-4">
                    @forelse($products ?? [] as $product)
                    <div x-show="activeCategory === 'all' || activeCategory === '{{ $product->category_id }}'"
                        @click="addToCart({{ json_encode(['id' => $product->id, 'name' => $product->name, 'price' => $product->price, 'image' => $product->image]) }})"
                        class="bg-gray-50 rounded-xl p-4 cursor-pointer hover:bg-emerald-50 hover:ring-2 hover:ring-emerald-500 transition-all group {{ !$product->is_available ? 'opacity-50 cursor-not-allowed' : '' }}">
                        
                        <!-- Product Image -->
                        <div class="aspect-square rounded-lg bg-white mb-3 overflow-hidden">
                            @if($product->image)
                                <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform">
                            @else
                                <div class="w-full h-full flex items-center justify-center">
                                    <svg class="w-10 h-10 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                    </svg>
                                </div>
                            @endif
                        </div>

                        <h4 class="text-sm font-semibold text-gray-900 truncate">{{ $product->name }}</h4>
                        <p class="text-sm font-bold text-emerald-600 mt-1">Rp {{ number_format($product->price, 0, ',', '.') }}</p>
                    </div>
                    @empty
                    <div class="col-span-full py-12 text-center">
                        <p class="text-gray-500">Belum ada produk</p>
                    </div>
                    @endforelse
                </div>
            </div>
        </div>

        <!-- Right Side - Cart -->
        <div class="lg:w-1/3 bg-white rounded-2xl shadow-sm border border-gray-100 flex flex-col overflow-hidden">
            <!-- Cart Header -->
            <div class="px-6 py-4 border-b border-gray-100 bg-gradient-to-r from-emerald-600 to-emerald-700">
                <h3 class="text-lg font-semibold text-white">Keranjang Pesanan</h3>
                <p class="text-emerald-100 text-sm" x-text="selectedTable ? 'Meja dipilih' : 'Pilih meja terlebih dahulu'"></p>
            </div>

            <!-- Cart Items -->
            <div class="flex-1 overflow-y-auto p-4">
                <template x-if="cart.length === 0">
                    <div class="flex flex-col items-center justify-center h-full text-center py-12">
                        <svg class="w-16 h-16 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"></path>
                        </svg>
                        <p class="mt-4 text-gray-500">Keranjang masih kosong</p>
                        <p class="text-sm text-gray-400">Klik produk untuk menambahkan</p>
                    </div>
                </template>

                <template x-for="(item, index) in cart" :key="item.id">
                    <div class="flex items-center space-x-4 py-3 border-b border-gray-100">
                        <div class="flex-1 min-w-0">
                            <p class="text-sm font-medium text-gray-900 truncate" x-text="item.name"></p>
                            <p class="text-sm text-emerald-600" x-text="'Rp ' + formatNumber(item.price)"></p>
                        </div>
                        <div class="flex items-center space-x-2">
                            <button @click="decreaseQty(index)" class="w-8 h-8 rounded-lg bg-gray-100 hover:bg-gray-200 flex items-center justify-center transition-colors">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 12H4"></path>
                                </svg>
                            </button>
                            <span class="w-8 text-center font-medium" x-text="item.qty"></span>
                            <button @click="increaseQty(index)" class="w-8 h-8 rounded-lg bg-gray-100 hover:bg-gray-200 flex items-center justify-center transition-colors">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                                </svg>
                            </button>
                        </div>
                        <p class="text-sm font-semibold text-gray-900 w-24 text-right" x-text="'Rp ' + formatNumber(item.price * item.qty)"></p>
                        <button @click="removeFromCart(index)" class="p-1 text-red-500 hover:bg-red-50 rounded transition-colors">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                            </svg>
                        </button>
                    </div>
                </template>
            </div>

            <!-- Cart Footer -->
            <div class="border-t border-gray-100 p-4 bg-gray-50 space-y-3">
                <!-- Subtotal -->
                <div class="flex items-center justify-between text-sm">
                    <span class="text-gray-600">Subtotal</span>
                    <span class="font-medium text-gray-900" x-text="'Rp ' + formatNumber(subtotal)"></span>
                </div>
                
                <!-- Total -->
                <div class="flex items-center justify-between text-lg font-bold pt-2 border-t border-gray-200">
                    <span class="text-gray-900">Total</span>
                    <span class="text-emerald-600" x-text="'Rp ' + formatNumber(total)"></span>
                </div>

                <!-- Payment Method -->
                <div class="pt-3">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Metode Pembayaran</label>
                    <div class="grid grid-cols-3 gap-2">
                        <label class="cursor-pointer">
                            <input type="radio" x-model="paymentMethod" value="cash" class="sr-only peer">
                            <div class="p-3 border-2 rounded-lg text-center text-sm peer-checked:border-emerald-500 peer-checked:bg-emerald-50 hover:border-emerald-300 transition-all">
                                Cash
                            </div>
                        </label>
                        <label class="cursor-pointer">
                            <input type="radio" x-model="paymentMethod" value="transfer" class="sr-only peer">
                            <div class="p-3 border-2 rounded-lg text-center text-sm peer-checked:border-emerald-500 peer-checked:bg-emerald-50 hover:border-emerald-300 transition-all">
                                Transfer
                            </div>
                        </label>
                        <label class="cursor-pointer">
                            <input type="radio" x-model="paymentMethod" value="qris" class="sr-only peer">
                            <div class="p-3 border-2 rounded-lg text-center text-sm peer-checked:border-emerald-500 peer-checked:bg-emerald-50 hover:border-emerald-300 transition-all">
                                QRIS
                            </div>
                        </label>
                    </div>
                </div>

                <!-- Amount Paid (for Cash) -->
                <div x-show="paymentMethod === 'cash'" class="pt-2">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Uang Diterima</label>
                    <div class="relative">
                        <span class="absolute left-4 top-1/2 -translate-y-1/2 text-gray-500">Rp</span>
                        <input type="number" x-model="amountPaid" 
                            class="w-full pl-12 pr-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-500 focus:border-transparent"
                            placeholder="0">
                    </div>
                    <div x-show="change > 0" class="mt-2 p-3 bg-emerald-100 rounded-lg">
                        <p class="text-sm text-emerald-800">Kembalian: <span class="font-bold" x-text="'Rp ' + formatNumber(change)"></span></p>
                    </div>
                </div>

                <!-- Action Buttons -->
                <div class="flex space-x-3 pt-3">
                    <button @click="clearCart()" class="flex-1 px-4 py-3 border border-gray-300 text-gray-700 rounded-xl hover:bg-gray-100 transition-colors font-medium">
                        Batal
                    </button>
                    <button @click="processOrder()" 
                        :disabled="cart.length === 0 || !selectedTable || isProcessing"
                        :class="cart.length === 0 || !selectedTable || isProcessing ? 'bg-gray-300 cursor-not-allowed' : 'bg-emerald-600 hover:bg-emerald-700'"
                        class="flex-1 px-4 py-3 text-white rounded-xl transition-colors font-medium flex items-center justify-center">
                        <svg x-show="isProcessing" class="animate-spin -ml-1 mr-2 h-5 w-5 text-white" fill="none" viewBox="0 0 24 24">
                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                        </svg>
                        <span x-text="isProcessing ? 'Memproses...' : 'Proses Pesanan'"></span>
                    </button>
                </div>
            </div>
        </div>
    </div>

    @push('scripts')
    <script>
        function posApp() {
            return {
                cart: [],
                selectedTable: '',
                activeCategory: 'all',
                paymentMethod: 'cash',
                amountPaid: 0,
                isProcessing: false,

                get subtotal() {
                    return this.cart.reduce((sum, item) => sum + (item.price * item.qty), 0);
                },

                get tax() {
                    return 0; // No tax
                },

                get total() {
                    return this.subtotal;
                },

                get change() {
                    return this.amountPaid - this.total;
                },

                formatNumber(num) {
                    return new Intl.NumberFormat('id-ID').format(num);
                },

                showToast(message, type = 'success') {
                    window.dispatchEvent(new CustomEvent('show-toast', {
                        detail: { message, type }
                    }));
                },

                addToCart(product) {
                    const existingIndex = this.cart.findIndex(item => item.id === product.id);
                    if (existingIndex > -1) {
                        this.cart[existingIndex].qty++;
                    } else {
                        this.cart.push({ ...product, qty: 1 });
                    }
                    this.showToast(product.name + ' ditambahkan ke keranjang', 'success');
                },

                increaseQty(index) {
                    this.cart[index].qty++;
                },

                decreaseQty(index) {
                    if (this.cart[index].qty > 1) {
                        this.cart[index].qty--;
                    } else {
                        this.removeFromCart(index);
                    }
                },

                removeFromCart(index) {
                    const itemName = this.cart[index].name;
                    this.cart.splice(index, 1);
                    this.showToast(itemName + ' dihapus dari keranjang', 'info');
                },

                clearCart() {
                    this.cart = [];
                    this.amountPaid = 0;
                    this.showToast('Keranjang dikosongkan', 'info');
                },

                updateTable() {
                    // Handle table change
                },

                async processOrder() {
                    if (this.cart.length === 0) {
                        this.showToast('Keranjang masih kosong!', 'warning');
                        return;
                    }
                    if (!this.selectedTable) {
                        this.showToast('Pilih meja terlebih dahulu!', 'warning');
                        return;
                    }
                    if (this.paymentMethod === 'cash' && this.amountPaid < this.total) {
                        this.showToast('Uang yang diterima kurang!', 'error');
                        return;
                    }

                    this.isProcessing = true;

                    try {
                        const response = await fetch('{{ route("pos.store") }}', {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'X-CSRF-TOKEN': '{{ csrf_token() }}'
                            },
                            body: JSON.stringify({
                                table_id: this.selectedTable,
                                items: this.cart,
                                payment_method: this.paymentMethod,
                                amount_paid: this.paymentMethod === 'cash' ? this.amountPaid : this.total
                            })
                        });

                        const data = await response.json();

                        if (data.success) {
                            this.showToast('Pesanan berhasil diproses!', 'success');
                            
                            // Clear cart
                            this.cart = [];
                            this.selectedTable = '';
                            this.amountPaid = 0;
                            
                            // Open receipt in new tab
                            if (data.order_id) {
                                window.open('/orders/' + data.order_id + '/receipt', '_blank');
                            }
                            
                            // Reload page to refresh table status after a short delay
                            setTimeout(() => {
                                window.location.reload();
                            }, 1500);
                        } else {
                            this.showToast(data.message || 'Terjadi kesalahan!', 'error');
                        }
                    } catch (error) {
                        console.error('Error:', error);
                        this.showToast('Terjadi kesalahan saat memproses pesanan!', 'error');
                    } finally {
                        this.isProcessing = false;
                    }
                }
            }
        }
    </script>
    @endpush
</x-admin-layout>
