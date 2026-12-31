<x-app-layout>
    <x-slot name="header">
        Koleksi Voucher Saya
    </x-slot>

    <div class="mb-6">
        <a href="{{ route('user.vouchers.index') }}" class="text-emerald-600 hover:text-emerald-800 font-medium text-sm flex items-center">
            <svg class="w-4 h-4 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
            </svg>
            Kembali ke Katalog
        </a>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @forelse($userVouchers as $uv)
            <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden relative {{ $uv->is_used ? 'opacity-70 grayscale' : '' }}">
                @if($uv->is_used)
                    <div class="absolute inset-0 flex items-center justify-center z-10">
                        <div class="bg-gray-900 bg-opacity-75 text-white font-bold py-2 px-6 rounded shadow-lg transform -rotate-12 text-xl border-2 border-white">TERPAKAI</div>
                    </div>
                @endif

                <div class="bg-gradient-to-r {{ $uv->is_used ? 'from-gray-400 to-gray-500' : 'from-blue-500 to-indigo-600' }} p-6 text-center text-white relative">
                    <!-- Ticket dashes -->
                    <div class="absolute -left-3 top-1/2 w-6 h-6 bg-gray-50 rounded-full transform -translate-y-1/2"></div>
                    <div class="absolute -right-3 top-1/2 w-6 h-6 bg-gray-50 rounded-full transform -translate-y-1/2"></div>
                    
                    <h4 class="text-2xl font-bold mb-1">Rp {{ number_format($uv->voucher->discount_amount, 0, ',', '.') }}</h4>
                    <p class="text-blue-100 text-sm uppercase tracking-wider font-semibold">Diskon</p>
                </div>
                <div class="p-6">
                    <h5 class="text-lg font-bold text-gray-900 mb-2">{{ $uv->voucher->name }}</h5>
                    <p class="text-gray-600 text-sm mb-4">{{ $uv->voucher->description }}</p>
                    
                    <div class="text-xs text-gray-500 mt-4 border-t pt-4">
                        Diperoleh pada: {{ $uv->created_at->format('d M Y H:i') }}
                    </div>
                </div>
            </div>
        @empty
            <div class="col-span-full text-center py-12 bg-white rounded-xl border border-dashed border-gray-300">
                <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 5v2m0 4v2m0 4v2M5 5a2 2 0 00-2 2v3a2 2 0 110 4v3a2 2 0 002 2h14a2 2 0 002-2v-3a2 2 0 110-4V7a2 2 0 00-2-2H5z" />
                </svg>
                <h3 class="mt-2 text-sm font-medium text-gray-900">Belum ada voucher</h3>
                <p class="mt-1 text-sm text-gray-500">Tukarkan poin Anda dengan berbagai voucher menarik.</p>
                <div class="mt-6">
                    <a href="{{ route('user.vouchers.index') }}" class="inline-flex items-center px-4 py-2 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-emerald-600 hover:bg-emerald-700">
                        Tukar Poin Sekarang
                    </a>
                </div>
            </div>
        @endforelse
    </div>
</x-app-layout>
