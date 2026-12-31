<x-app-layout>
    <x-slot name="header">
        Halo, {{ Auth::user()->name }}! 👋
    </x-slot>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
        <!-- Card 1 -->
        <div class="bg-gradient-to-br from-emerald-500 to-emerald-700 rounded-xl shadow-lg border border-emerald-600 p-6 flex flex-col justify-between relative overflow-hidden text-white">
            <div class="absolute -right-4 -top-4 opacity-20">
                <svg class="h-32 w-32" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
            </div>
            <div>
                <p class="text-emerald-100 font-medium">Saldo Poin Anda</p>
                <p class="text-4xl font-bold mt-2">{{ number_format($user->point_balance, 0, ',', '.') }}</p>
            </div>
            <div class="mt-6 flex flex-col sm:flex-row gap-4">
                <a href="{{ route('user.vouchers.index') }}" class="flex-1 sm:flex-none text-center bg-white text-emerald-700 font-semibold px-6 py-2 rounded-lg text-sm hover:bg-emerald-50 transition shadow-sm border border-emerald-100">Tukar Poin</a>
                <a href="{{ route('user.wastes.create') }}" class="flex-1 sm:flex-none text-center bg-emerald-600 text-white border border-emerald-500 font-semibold px-6 py-2 rounded-lg text-sm hover:bg-emerald-700 transition shadow-sm">Ajukan Setor</a>
            </div>
        </div>

        <!-- Card 2 -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 flex items-center">
            <div class="p-4 rounded-full bg-blue-100 text-blue-600 mr-4">
                <svg class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10" />
                </svg>
            </div>
            <div>
                <p class="text-sm font-medium text-gray-500">Total Sampah Disetor</p>
                <p class="text-2xl font-bold text-gray-900">{{ number_format($totalDeposited, 2) }} <span class="text-lg text-gray-500 font-normal">kg</span></p>
            </div>
        </div>

        <!-- Card 3 -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 flex items-center">
            <div class="p-4 rounded-full bg-amber-100 text-amber-600 mr-4">
                <svg class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 5v2m0 4v2m0 4v2M5 5a2 2 0 00-2 2v3a2 2 0 110 4v3a2 2 0 002 2h14a2 2 0 002-2v-3a2 2 0 110-4V7a2 2 0 00-2-2H5z" />
                </svg>
            </div>
            <div>
                <p class="text-sm font-medium text-gray-500">Voucher Aktif</p>
                <p class="text-2xl font-bold text-gray-900">{{ $activeVouchersCount }} <span class="text-lg text-gray-500 font-normal">kupon</span></p>
            </div>
        </div>
    </div>

    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 text-center">
        <img src="https://images.unsplash.com/photo-1542601906990-b4d3fb778b09?auto=format&fit=crop&w=800&q=80" alt="Eco Illustration" class="w-full max-w-2xl mx-auto rounded-lg mb-6 shadow-md object-cover h-64">
        <h3 class="text-2xl font-bold text-gray-800 mb-2">Ayo, Terus Pilah Sampahmu!</h3>
        <p class="text-gray-600 mb-6 max-w-xl mx-auto">Setiap kilogram sampah yang kamu setorkan sangat berarti untuk lingkungan kita. Kumpulkan poinnya dan nikmati berbagai diskon produk eco-friendly.</p>
        <a href="{{ route('user.products.index') }}" class="bg-emerald-600 hover:bg-emerald-700 text-white font-bold py-3 px-6 rounded-lg transition duration-200 shadow-md">
            Mulai Belanja
        </a>
    </div>
</x-app-layout>
