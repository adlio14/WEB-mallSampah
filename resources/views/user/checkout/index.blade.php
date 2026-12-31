<x-app-layout>
    <x-slot name="header">
        Checkout Produk
    </x-slot>

    <form action="{{ route('user.checkout.process') }}" method="POST" class="max-w-4xl mx-auto grid grid-cols-1 md:grid-cols-3 gap-6">
        @csrf
        <input type="hidden" name="product_id" value="{{ $product->id }}">

        <!-- Left Column: Product Details & Shipping Info -->
        <div class="md:col-span-2 space-y-6">
            <!-- Product Details -->
            <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
                <div class="p-6">
                    <div class="flex flex-col sm:flex-row">
                        <div class="sm:w-1/3 mb-4 sm:mb-0">
                            <img src="{{ $product->image_url ? asset($product->image_url) : 'https://images.unsplash.com/photo-1542601906990-b4d3fb778b09?auto=format&fit=crop&w=400&q=80' }}" alt="{{ $product->name }}" class="w-full h-auto rounded-lg object-cover shadow-sm border border-gray-200">
                        </div>
                        <div class="sm:w-2/3 sm:pl-6">
                            <h2 class="text-2xl font-bold text-gray-900 mb-2">{{ $product->name }}</h2>
                            <p class="text-gray-600 text-sm mb-4">{{ $product->description }}</p>
                            <p class="text-xl font-bold text-emerald-700">Rp {{ number_format($product->price, 0, ',', '.') }}</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Shipping Information -->
            <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
                <div class="p-6 border-b border-gray-100 bg-gray-50">
                    <h3 class="text-lg font-bold text-gray-900 flex items-center">
                        <svg class="h-5 w-5 text-emerald-600 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                        </svg>
                        Informasi Pengiriman
                    </h3>
                </div>
                <div class="p-6 space-y-4">
                    <div>
                        <label for="phone" class="block text-sm font-medium text-gray-700 mb-1">Nomor HP / WhatsApp <span class="text-red-500">*</span></label>
                        <input type="text" id="phone" name="phone" value="{{ old('phone') }}" placeholder="Contoh: 081234567890" class="block w-full border-gray-300 focus:outline-none focus:ring-emerald-500 focus:border-emerald-500 sm:text-sm rounded-md shadow-sm @error('phone') border-red-300 focus:ring-red-500 focus:border-red-500 @enderror" required>
                        @error('phone')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                    
                    <div>
                        <label for="address" class="block text-sm font-medium text-gray-700 mb-1">Alamat Lengkap Pengiriman <span class="text-red-500">*</span></label>
                        <textarea id="address" name="address" rows="4" placeholder="Tuliskan alamat lengkap pengiriman (Jalan, No. Rumah, RT/RW, Kecamatan, Kota, Kode Pos)" class="block w-full border-gray-300 focus:outline-none focus:ring-emerald-500 focus:border-emerald-500 sm:text-sm rounded-md shadow-sm @error('address') border-red-300 focus:ring-red-500 focus:border-red-500 @enderror" required>{{ old('address') }}</textarea>
                        @error('address')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
            </div>
        </div>

        <!-- Right Column: Payment Form -->
        <div class="md:col-span-1">
            <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden sticky top-6">
                <div class="p-6 border-b border-gray-100 bg-gray-50">
                    <h3 class="text-lg font-bold text-gray-900">Ringkasan Belanja</h3>
                </div>
                
                <div class="p-6 space-y-4">
                    <div class="flex justify-between text-sm">
                        <span class="text-gray-600">Total Harga</span>
                        <span class="font-medium text-gray-900" id="original_price" data-price="{{ $product->price }}">Rp {{ number_format($product->price, 0, ',', '.') }}</span>
                    </div>

                    <div>
                        <label for="user_voucher_id" class="block text-sm font-medium text-gray-700 mb-1">Gunakan Voucher</label>
                        <select id="user_voucher_id" name="user_voucher_id" class="block w-full pl-3 pr-10 py-2 text-base border-gray-300 focus:outline-none focus:ring-emerald-500 focus:border-emerald-500 sm:text-sm rounded-md" onchange="updateTotal()">
                            <option value="">-- Tanpa Voucher --</option>
                            @foreach($userVouchers as $uv)
                                <option value="{{ $uv->id }}" data-discount="{{ $uv->voucher->discount_amount }}">
                                    {{ $uv->voucher->name }} (-Rp {{ number_format($uv->voucher->discount_amount, 0, ',', '.') }})
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="flex justify-between text-sm text-emerald-600 font-medium">
                        <span>Potongan</span>
                        <span id="discount_display">-Rp 0</span>
                    </div>
                </div>

                <div class="p-6 bg-gray-50 border-t border-gray-100">
                    <div class="flex justify-between items-center mb-4">
                        <span class="text-base font-bold text-gray-900">Total Bayar</span>
                        <span class="text-xl font-bold text-emerald-700" id="final_price_display">Rp {{ number_format($product->price, 0, ',', '.') }}</span>
                    </div>
                    <button type="submit" class="w-full bg-emerald-600 hover:bg-emerald-700 text-white font-bold py-3 px-4 rounded-lg focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-emerald-500 shadow-md transition">
                        Pilih Pembayaran
                    </button>
                    <p class="text-xs text-center text-gray-500 mt-3 flex items-center justify-center">
                        <svg class="h-4 w-4 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                        </svg>
                        Pembayaran aman via Midtrans
                    </p>
                </div>
            </div>
        </div>
    </form>

    <script>
        function updateTotal() {
            const originalPrice = parseInt(document.getElementById('original_price').getAttribute('data-price'));
            const voucherSelect = document.getElementById('user_voucher_id');
            const selectedOption = voucherSelect.options[voucherSelect.selectedIndex];
            
            let discount = 0;
            if (selectedOption.value) {
                discount = parseInt(selectedOption.getAttribute('data-discount'));
            }

            const finalPrice = Math.max(0, originalPrice - discount);

            // Format as Rupiah
            const formatRupiah = (number) => {
                return new Intl.NumberFormat('id-ID', { style: 'currency', currency: 'IDR', minimumFractionDigits: 0 }).format(number);
            };

            document.getElementById('discount_display').textContent = '-' + formatRupiah(discount).replace('Rp', 'Rp ');
            document.getElementById('final_price_display').textContent = formatRupiah(finalPrice).replace('Rp', 'Rp ');
        }
    </script>
</x-app-layout>
