<div class="max-w-xl">
    <!-- Back Button -->
    <a href="{{ route('tables.index') }}" class="inline-flex items-center text-gray-600 hover:text-gray-900 mb-6">
        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
        </svg>
        Kembali ke Daftar Meja
    </a>

    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="px-6 py-4 border-b border-gray-100">
            <h2 class="text-lg font-semibold text-gray-900">{{ isset($table) ? 'Edit Meja' : 'Meja Baru' }}</h2>
            <p class="text-sm text-gray-500 mt-1">{{ isset($table) ? 'Perbarui informasi meja' : 'Isi form berikut untuk menambah meja baru' }}</p>
        </div>

        <form action="{{ isset($table) ? route('tables.update', $table) : route('tables.store') }}" method="POST" class="p-6 space-y-6">
            @csrf
            @if(isset($table))
                @method('PUT')
            @endif

            <!-- Nomor Meja -->
            <div>
                <label for="number" class="block text-sm font-medium text-gray-700 mb-2">Nomor/Nama Meja <span class="text-red-500">*</span></label>
                <input type="text" name="number" id="number" value="{{ old('number', $table->number ?? '') }}" required
                    class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-emerald-500 focus:border-transparent transition-all @error('number') border-red-500 @enderror"
                    placeholder="Contoh: M01, VIP1, Outdoor-1">
                @error('number')
                    <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <!-- Kapasitas -->
            <div>
                <label for="capacity" class="block text-sm font-medium text-gray-700 mb-2">Kapasitas (Kursi) <span class="text-red-500">*</span></label>
                <input type="number" name="capacity" id="capacity" value="{{ old('capacity', $table->capacity ?? 4) }}" required min="1" max="20"
                    class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-emerald-500 focus:border-transparent transition-all @error('capacity') border-red-500 @enderror"
                    placeholder="4">
                @error('capacity')
                    <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <!-- Status -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Status</label>
                <div class="grid grid-cols-3 gap-3">
                    <label class="cursor-pointer">
                        <input type="radio" name="status" value="available" {{ old('status', $table->status ?? 'available') === 'available' ? 'checked' : '' }} class="sr-only peer">
                        <div class="p-4 border-2 rounded-xl text-center peer-checked:border-green-500 peer-checked:bg-green-50 hover:border-green-300 transition-all">
                            <div class="w-8 h-8 mx-auto bg-green-100 rounded-lg flex items-center justify-center mb-2">
                                <svg class="w-5 h-5 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                                </svg>
                            </div>
                            <span class="text-sm font-medium text-gray-700">Tersedia</span>
                        </div>
                    </label>
                    <label class="cursor-pointer">
                        <input type="radio" name="status" value="occupied" {{ old('status', $table->status ?? '') === 'occupied' ? 'checked' : '' }} class="sr-only peer">
                        <div class="p-4 border-2 rounded-xl text-center peer-checked:border-red-500 peer-checked:bg-red-50 hover:border-red-300 transition-all">
                            <div class="w-8 h-8 mx-auto bg-red-100 rounded-lg flex items-center justify-center mb-2">
                                <svg class="w-5 h-5 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                </svg>
                            </div>
                            <span class="text-sm font-medium text-gray-700">Terisi</span>
                        </div>
                    </label>
                    <label class="cursor-pointer">
                        <input type="radio" name="status" value="reserved" {{ old('status', $table->status ?? '') === 'reserved' ? 'checked' : '' }} class="sr-only peer">
                        <div class="p-4 border-2 rounded-xl text-center peer-checked:border-amber-500 peer-checked:bg-amber-50 hover:border-amber-300 transition-all">
                            <div class="w-8 h-8 mx-auto bg-amber-100 rounded-lg flex items-center justify-center mb-2">
                                <svg class="w-5 h-5 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                </svg>
                            </div>
                            <span class="text-sm font-medium text-gray-700">Reserved</span>
                        </div>
                    </label>
                </div>
            </div>

            <!-- Submit Button -->
            <div class="flex items-center justify-end space-x-4 pt-4 border-t border-gray-100">
                <a href="{{ route('tables.index') }}" class="px-6 py-3 text-gray-700 bg-gray-100 rounded-xl hover:bg-gray-200 transition-colors font-medium">
                    Batal
                </a>
                <button type="submit" class="px-6 py-3 bg-emerald-600 text-white rounded-xl hover:bg-emerald-700 transition-colors font-medium inline-flex items-center">
                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                    </svg>
                    {{ isset($table) ? 'Perbarui Meja' : 'Simpan Meja' }}
                </button>
            </div>
        </form>
    </div>
</div>
