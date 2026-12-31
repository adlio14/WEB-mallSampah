<x-app-layout>
    <x-slot name="header">
        Pembayaran
    </x-slot>

    <div class="max-w-2xl mx-auto bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden text-center p-8">
        <div class="mb-6">
            <div class="mx-auto flex items-center justify-center h-16 w-16 rounded-full bg-emerald-100 mb-4">
                <svg class="h-8 w-8 text-emerald-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z" />
                </svg>
            </div>
            <h2 class="text-2xl font-bold text-gray-900 mb-2">Selesaikan Pembayaran</h2>
            <p class="text-gray-600">Total yang harus dibayar: <span class="font-bold text-emerald-700">Rp {{ number_format($transaction->final_price, 0, ',', '.') }}</span></p>
        </div>

        <button id="pay-button" class="w-full sm:w-auto bg-emerald-600 hover:bg-emerald-700 text-white font-bold py-3 px-8 rounded-lg focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-emerald-500 shadow-md transition text-lg">
            Bayar Sekarang
        </button>

        <div class="mt-6 text-xs text-gray-400">
            Order ID: {{ $transaction->order_id }}
        </div>
    </div>

    <!-- Midtrans Snap JS -->
    @if(env('MIDTRANS_IS_PRODUCTION') == true)
        <script src="https://app.midtrans.com/snap/snap.js" data-client-key="{{ env('MIDTRANS_CLIENT_KEY') }}"></script>
    @else
        <script src="https://app.sandbox.midtrans.com/snap/snap.js" data-client-key="{{ env('MIDTRANS_CLIENT_KEY') }}"></script>
    @endif
    
    <script type="text/javascript">
      document.getElementById('pay-button').onclick = function(){
        snap.pay('{{ $snapToken }}', {
          onSuccess: function(result){
            window.location.href = "{{ route('checkout.success') }}?order_id=" + result.order_id;
          },
          onPending: function(result){
            window.location.href = "{{ route('checkout.success') }}?order_id=" + result.order_id;
          },
          onError: function(result){
            alert("Payment failed!");
          },
          onClose: function(){
            console.log('Customer closed the popup without finishing the payment');
          }
        });
      };
    </script>
</x-app-layout>
