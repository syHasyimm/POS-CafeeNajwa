<x-admin-layout>
    <x-slot name="header">Detail Order</x-slot>

    <div class="max-w-4xl">
        <!-- Back Button -->
        <a href="{{ route('orders.index') }}" class="inline-flex items-center text-gray-600 hover:text-gray-900 mb-6">
            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
            </svg>
            Kembali ke Riwayat Order
        </a>

        <div class="grid gap-6 lg:grid-cols-3">
            <!-- Order Details -->
            <div class="lg:col-span-2 space-y-6">
                <!-- Order Info Card -->
                <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
                    <div class="px-6 py-4 border-b border-gray-100 flex items-center justify-between">
                        <div>
                            <h2 class="text-lg font-semibold text-gray-900">{{ $order->order_number }}</h2>
                            <p class="text-sm text-gray-500">{{ $order->created_at->format('d F Y, H:i') }}</p>
                        </div>
                        @php
                            $statusClasses = [
                                'pending' => 'bg-yellow-100 text-yellow-800',
                                'processing' => 'bg-blue-100 text-blue-800',
                                'completed' => 'bg-green-100 text-green-800',
                                'cancelled' => 'bg-red-100 text-red-800',
                            ];
                        @endphp
                        <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium {{ $statusClasses[$order->status] ?? 'bg-gray-100 text-gray-800' }}">
                            {{ ucfirst($order->status) }}
                        </span>
                    </div>
                    <div class="p-6">
                        <div class="grid grid-cols-2 gap-4 text-sm">
                            <div>
                                <p class="text-gray-500">Meja</p>
                                <p class="font-medium text-gray-900">{{ $order->table->number ?? '-' }}</p>
                            </div>
                            <div>
                                <p class="text-gray-500">Kasir</p>
                                <p class="font-medium text-gray-900">{{ $order->user->name ?? '-' }}</p>
                            </div>
                            <div>
                                <p class="text-gray-500">Metode Pembayaran</p>
                                <p class="font-medium text-gray-900 uppercase">{{ $order->payment->method ?? '-' }}</p>
                            </div>
                            <div>
                                <p class="text-gray-500">Waktu Bayar</p>
                                <p class="font-medium text-gray-900">{{ $order->payment->paid_at ? $order->payment->paid_at->format('H:i') : '-' }}</p>
                            </div>
                        </div>

                        @if($order->notes)
                        <div class="mt-4 pt-4 border-t border-gray-100">
                            <p class="text-sm text-gray-500">Catatan</p>
                            <p class="text-gray-700">{{ $order->notes }}</p>
                        </div>
                        @endif
                    </div>
                </div>

                <!-- Order Items -->
                <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
                    <div class="px-6 py-4 border-b border-gray-100">
                        <h3 class="text-lg font-semibold text-gray-900">Item Pesanan</h3>
                    </div>
                    <div class="divide-y divide-gray-100">
                        @foreach($order->items as $item)
                        <div class="px-6 py-4 flex items-center justify-between">
                            <div class="flex items-center space-x-4">
                                <div class="w-12 h-12 bg-gray-100 rounded-lg flex items-center justify-center">
                                    @if($item->product && $item->product->image)
                                        <img src="{{ asset('storage/' . $item->product->image) }}" alt="{{ $item->product->name }}" class="w-full h-full object-cover rounded-lg">
                                    @else
                                        <svg class="w-6 h-6 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                        </svg>
                                    @endif
                                </div>
                                <div>
                                    <p class="font-medium text-gray-900">{{ $item->product->name ?? 'Produk dihapus' }}</p>
                                    <p class="text-sm text-gray-500">Rp {{ number_format($item->unit_price, 0, ',', '.') }} x {{ $item->quantity }}</p>
                                </div>
                            </div>
                            <p class="font-semibold text-gray-900">Rp {{ number_format($item->subtotal, 0, ',', '.') }}</p>
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>

            <!-- Summary Card -->
            <div class="lg:col-span-1">
                <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden sticky top-6">
                    <div class="px-6 py-4 border-b border-gray-100 bg-gradient-to-r from-emerald-600 to-emerald-700">
                        <h3 class="text-lg font-semibold text-white">Ringkasan Pembayaran</h3>
                    </div>
                    <div class="p-6 space-y-4">
                        <div class="flex items-center justify-between text-sm">
                            <span class="text-gray-600">Subtotal</span>
                            <span class="font-medium text-gray-900">Rp {{ number_format($order->subtotal, 0, ',', '.') }}</span>
                        </div>
                        <div class="flex items-center justify-between text-sm">
                            <span class="text-gray-600">Pajak (10%)</span>
                            <span class="font-medium text-gray-900">Rp {{ number_format($order->tax, 0, ',', '.') }}</span>
                        </div>
                        @if($order->discount > 0)
                        <div class="flex items-center justify-between text-sm">
                            <span class="text-gray-600">Diskon</span>
                            <span class="font-medium text-red-600">- Rp {{ number_format($order->discount, 0, ',', '.') }}</span>
                        </div>
                        @endif
                        <hr class="border-gray-200">
                        <div class="flex items-center justify-between text-lg font-bold">
                            <span class="text-gray-900">Total</span>
                            <span class="text-emerald-600">Rp {{ number_format($order->total, 0, ',', '.') }}</span>
                        </div>

                        @if($order->payment)
                        <hr class="border-gray-200">
                        <div class="flex items-center justify-between text-sm">
                            <span class="text-gray-600">Dibayar</span>
                            <span class="font-medium text-gray-900">Rp {{ number_format($order->payment->amount_paid, 0, ',', '.') }}</span>
                        </div>
                        @if($order->payment->change > 0)
                        <div class="flex items-center justify-between text-sm">
                            <span class="text-gray-600">Kembalian</span>
                            <span class="font-medium text-emerald-600">Rp {{ number_format($order->payment->change, 0, ',', '.') }}</span>
                        </div>
                        @endif
                        @endif
                    </div>

                    <div class="px-6 pb-6">
                        <a href="{{ route('orders.receipt', $order) }}" target="_blank" 
                            class="w-full inline-flex items-center justify-center px-4 py-3 bg-emerald-600 text-white rounded-xl hover:bg-emerald-700 transition-colors font-medium">
                            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"></path>
                            </svg>
                            Cetak Struk
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-admin-layout>
