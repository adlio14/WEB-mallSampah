<x-app-layout>
    <x-slot name="header">
        Ajukan Setor Sampah
    </x-slot>

    <div class="max-w-2xl mx-auto bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="px-6 py-5 border-b border-gray-100 bg-emerald-50">
            <h3 class="text-lg leading-6 font-medium text-emerald-900">Form Pengajuan Setoran</h3>
            <p class="mt-1 text-sm text-emerald-700">Masukkan perkiraan berat sampah yang akan Anda setorkan. Admin akan memverifikasi berat aktualnya di drop-point.</p>
        </div>
        
        <form action="{{ route('user.wastes.store') }}" method="POST" class="px-6 py-6 space-y-6">
            @csrf
            
            <div>
                <label for="waste_type" class="block text-sm font-medium text-gray-700">Jenis Sampah</label>
                <select id="waste_type" name="waste_type" class="mt-1 block w-full pl-3 pr-10 py-2 text-base border-gray-300 focus:outline-none focus:ring-emerald-500 focus:border-emerald-500 sm:text-sm rounded-md" required>
                    <option value="" disabled selected>-- Pilih Jenis --</option>
                    <option value="Plastik">Plastik</option>
                    <option value="Kardus">Kardus</option>
                    <option value="Kertas">Kertas</option>
                    <option value="Logam">Logam</option>
                    <option value="Lainnya">Lainnya</option>
                </select>
                @error('waste_type')
                    <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="weight_kg" class="block text-sm font-medium text-gray-700">Perkiraan Berat Sampah (Kg)</label>
                <div class="mt-1 relative rounded-md shadow-sm">
                    <input type="number" step="0.01" min="0.1" name="weight_kg" id="weight_kg" class="focus:ring-emerald-500 focus:border-emerald-500 block w-full pr-12 sm:text-sm border-gray-300 rounded-md" placeholder="Contoh: 1.5" required>
                    <div class="absolute inset-y-0 right-0 pr-3 flex items-center pointer-events-none">
                        <span class="text-gray-500 sm:text-sm">Kg</span>
                    </div>
                </div>
                <p class="mt-2 text-xs text-gray-500">Nilai poin: 1 Kg = 500 Poin. Poin akan diberikan setelah Admin mengonfirmasi berat aktual.</p>
                @error('weight_kg')
                    <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div class="flex items-center justify-end border-t border-gray-100 pt-6">
                <a href="{{ route('user.dashboard') }}" class="bg-white border border-gray-300 rounded-md shadow-sm py-2 px-4 inline-flex justify-center text-sm font-medium text-gray-700 hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-emerald-500 mr-3">
                    Batal
                </a>
                <button type="submit" class="bg-emerald-600 border border-transparent rounded-md shadow-sm py-2 px-4 inline-flex justify-center text-sm font-medium text-white hover:bg-emerald-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-emerald-500">
                    Ajukan Setoran
                </button>
            </div>
        </form>
    </div>
</x-app-layout>
