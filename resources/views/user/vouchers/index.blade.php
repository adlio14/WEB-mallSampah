<x-app-layout>
    <x-slot name="header">
        Katalog Voucher
    </x-slot>

    <div class="mb-6 bg-emerald-50 rounded-xl p-4 border border-emerald-100 flex items-center justify-between">
        <div>
            <p class="text-emerald-800 font-medium">Poin Anda saat ini:</p>
            <p class="text-2xl font-bold text-emerald-600">{{ number_format(Auth::user()->point_balance, 0, ',', '.') }}</p>
        </div>
        <a href="{{ route('user.vouchers.my') }}" class="text-sm bg-white border border-emerald-300 text-emerald-700 px-4 py-2 rounded shadow-sm hover:bg-emerald-50">Lihat Voucher Saya</a>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @forelse($vouchers as $voucher)
            <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden hover:shadow-md transition">
                <div class="bg-gradient-to-r from-amber-400 to-orange-500 p-6 text-center text-white relative">
                    <!-- Ticket dashes -->
                    <div class="absolute -left-3 top-1/2 w-6 h-6 bg-gray-50 rounded-full transform -translate-y-1/2"></div>
                    <div class="absolute -right-3 top-1/2 w-6 h-6 bg-gray-50 rounded-full transform -translate-y-1/2"></div>
                    
                    <h4 class="text-2xl font-bold mb-1">Rp {{ number_format($voucher->discount_amount, 0, ',', '.') }}</h4>
                    <p class="text-amber-100 text-sm uppercase tracking-wider font-semibold">Diskon</p>
                </div>
                <div class="p-6">
                    <h5 class="text-lg font-bold text-gray-900 mb-2">{{ $voucher->name }}</h5>
                    <p class="text-gray-600 text-sm mb-4 h-10">{{ $voucher->description }}</p>
                    
                    <div class="flex items-center justify-between mt-4">
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-emerald-100 text-emerald-800">
                            {{ number_format($voucher->points_required, 0, ',', '.') }} Poin
                        </span>
                        
                        <form action="{{ route('user.vouchers.exchange', $voucher) }}" method="POST">
                            @csrf
                            <button type="submit" class="bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-medium py-2 px-4 rounded focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-emerald-500" {{ Auth::user()->point_balance < $voucher->points_required ? 'disabled' : '' }} @if(Auth::user()->point_balance < $voucher->points_required) style="opacity: 0.5; cursor: not-allowed;" @endif>
                                Tukar
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-span-full text-center py-12">
                <p class="text-gray-500">Belum ada voucher yang tersedia.</p>
            </div>
        @endforelse
    </div>
</x-app-layout>
