<x-app-layout>
    <x-slot name="header">
        Katalog Produk Eco-Friendly
    </x-slot>

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
        @forelse($products as $product)
            <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden flex flex-col hover:shadow-md transition">
                <div class="h-48 w-full bg-gray-200">
                    <img src="{{ $product->image_url ? asset($product->image_url) : 'https://images.unsplash.com/photo-1542601906990-b4d3fb778b09?auto=format&fit=crop&w=400&q=80' }}" alt="{{ $product->name }}" class="w-full h-full object-cover">
                </div>
                <div class="p-6 flex-1 flex flex-col">
                    <h3 class="text-xl font-bold text-gray-900 mb-2">{{ $product->name }}</h3>
                    <p class="text-gray-600 text-sm mb-4 flex-1">{{ $product->description }}</p>
                    <div class="flex items-center justify-between mt-auto pt-4 border-t border-gray-100">
                        <span class="text-lg font-bold text-emerald-700">Rp {{ number_format($product->price, 0, ',', '.') }}</span>
                        <a href="{{ route('user.checkout', $product) }}" class="bg-gray-900 hover:bg-gray-800 text-white text-sm font-medium py-2 px-4 rounded focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-gray-900 shadow-sm transition">
                            Beli Sekarang
                        </a>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-span-full text-center py-12">
                <p class="text-gray-500">Belum ada produk yang tersedia.</p>
            </div>
        @endforelse
    </div>
</x-app-layout>
