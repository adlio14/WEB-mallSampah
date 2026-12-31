<x-app-layout>
    <x-slot name="header">
        Verifikasi Setoran Sampah
    </x-slot>

    @if (session('success'))
        <div class="mb-4 bg-emerald-50 border border-emerald-200 text-emerald-700 px-4 py-3 rounded relative" role="alert">
            <span class="block sm:inline">{{ session('success') }}</span>
        </div>
    @endif

    <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="px-6 py-5 border-b border-gray-100 bg-gray-50 flex justify-between items-center">
            <div>
                <h3 class="text-lg leading-6 font-medium text-gray-900">Daftar Antrean Setoran</h3>
                <p class="mt-1 text-sm text-gray-500">Konfirmasi berat aktual sampah yang disetorkan untuk memberikan poin ke user.</p>
            </div>
            <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-yellow-100 text-yellow-800">
                {{ $pendingDeposits->count() }} Pending
            </span>
        </div>

        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Waktu Pengajuan</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">User</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Jenis</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Perkiraan Berat</th>
                        <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Aksi</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @forelse($pendingDeposits as $deposit)
                        <tr>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                {{ $deposit->created_at->format('d M Y, H:i') }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="text-sm font-medium text-gray-900">{{ $deposit->user->name }}</div>
                                <div class="text-sm text-gray-500">{{ $deposit->user->email }}</div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500 italic">
                                {{ $deposit->waste_type ?? '-' }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900 font-bold">
                                {{ $deposit->weight_kg }} Kg
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                <button type="button" onclick="openConfirmModal({{ $deposit->id }}, '{{ $deposit->user->name }}', '{{ $deposit->waste_type }}', {{ $deposit->weight_kg }})" class="text-white bg-emerald-600 hover:bg-emerald-700 px-3 py-1 rounded shadow-sm mr-2 transition">
                                    Konfirmasi
                                </button>
                                <form action="{{ route('admin.wastes.reject', $deposit) }}" method="POST" class="inline-block" onsubmit="return confirm('Yakin ingin menolak pengajuan ini?');">
                                    @csrf
                                    <button type="submit" class="text-red-600 hover:text-red-900 bg-red-50 hover:bg-red-100 px-3 py-1 rounded transition">Tolak</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="px-6 py-12 text-center text-gray-500">
                                <svg class="mx-auto h-12 w-12 text-gray-400 mb-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                                </svg>
                                Hore! Tidak ada antrean setoran saat ini.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Hidden form for confirmation -->
    <form id="confirm-form" method="POST" class="hidden">
        @csrf
        <input type="hidden" name="actual_weight_kg" id="actual_weight_input">
    </form>

    <script>
        function openConfirmModal(id, userName, wasteType, estimatedWeight) {
            Swal.fire({
                title: 'Konfirmasi Setoran',
                html: `
                    <div class="text-left mb-4">
                        <p class="text-sm text-gray-600 mb-1">User: <span class="font-bold text-gray-900">${userName}</span></p>
                        <p class="text-sm text-gray-600 mb-1">Jenis: <span class="font-bold text-gray-900">${wasteType}</span></p>
                        <p class="text-sm text-gray-600">Perkiraan: <span class="font-bold text-gray-900">${estimatedWeight} Kg</span></p>
                    </div>
                    <label class="block text-sm font-medium text-gray-700 text-left mb-1">Berat Aktual di Timbangan (Kg):</label>
                    <input type="number" id="swal-input-weight" class="swal2-input border-gray-300 focus:ring-emerald-500 focus:border-emerald-500 rounded-md w-full max-w-full m-0 text-center" step="0.01" min="0.1" value="${estimatedWeight}">
                    <p class="text-xs text-gray-500 mt-2 text-left">Nilai yang dimasukkan di atas yang akan dijadikan acuan poin (1 Kg = 500 Poin).</p>
                `,
                icon: 'info',
                showCancelButton: true,
                confirmButtonColor: '#059669',
                cancelButtonColor: '#d1d5db',
                confirmButtonText: 'Konfirmasi & Beri Poin',
                cancelButtonText: 'Batal',
                customClass: {
                    cancelButton: 'text-gray-800'
                },
                preConfirm: () => {
                    const actualWeight = document.getElementById('swal-input-weight').value;
                    if (!actualWeight || actualWeight <= 0) {
                        Swal.showValidationMessage('Silakan masukkan berat aktual yang valid!');
                        return false;
                    }
                    return actualWeight;
                }
            }).then((result) => {
                if (result.isConfirmed) {
                    const form = document.getElementById('confirm-form');
                    form.action = `/admin/wastes/${id}/confirm`;
                    document.getElementById('actual_weight_input').value = result.value;
                    form.submit();
                }
            });
        }
    </script>
</x-app-layout>
