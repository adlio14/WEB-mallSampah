<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\UserVoucher;
use App\Models\Transaction;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class CheckoutController extends Controller
{
    public function __construct()
    {
        // Set your Merchant Server Key
        \Midtrans\Config::$serverKey = env('MIDTRANS_SERVER_KEY');
        // Set to Development/Sandbox Environment (default). Set to true for Production Environment (accept real transaction).
        \Midtrans\Config::$isProduction = env('MIDTRANS_IS_PRODUCTION', false);
        // Set sanitization on (default)
        \Midtrans\Config::$isSanitized = env('MIDTRANS_IS_SANITIZED', true);
        // Set 3DS transaction for credit card to true
        \Midtrans\Config::$is3ds = env('MIDTRANS_IS_3DS', true);
    }

    public function index()
    {
        $products = Product::all();
        return view('user.products.index', compact('products'));
    }

    public function checkout(Product $product)
    {
        $userVouchers = UserVoucher::with('voucher')
            ->where('user_id', Auth::id())
            ->where('is_used', false)
            ->get();

        return view('user.checkout.index', compact('product', 'userVouchers'));
    }

    public function process(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'user_voucher_id' => 'nullable|exists:user_vouchers,id',
            'phone' => 'required|string|max:20',
            'address' => 'required|string',
        ]);

        $product = Product::findOrFail($request->product_id);
        $userVoucher = null;
        $discountAmount = 0;

        if ($request->user_voucher_id) {
            $userVoucher = UserVoucher::with('voucher')->where('id', $request->user_voucher_id)
                ->where('user_id', Auth::id())
                ->where('is_used', false)
                ->firstOrFail();
            
            $discountAmount = $userVoucher->voucher->discount_amount;
        }

        $finalPrice = max(0, $product->price - $discountAmount);
        
        $orderId = 'MS-' . date('YmdHis') . '-' . strtoupper(Str::random(6));

        $transaction = Transaction::create([
            'order_id' => $orderId,
            'user_id' => Auth::id(),
            'phone' => $request->phone,
            'address' => $request->address,
            'product_id' => $product->id,
            'user_voucher_id' => $userVoucher ? $userVoucher->id : null,
            'original_price' => $product->price,
            'discount_amount' => $discountAmount,
            'final_price' => $finalPrice,
            'status' => 'pending',
        ]);

        // Mark voucher as used if final price > 0 or even if 0, up to business logic.
        // For now, mark as used.
        if ($userVoucher) {
            $userVoucher->is_used = true;
            $userVoucher->save();
        }

        // Get Snap Token from Midtrans
        $params = array(
            'transaction_details' => array(
                'order_id' => $orderId,
                'gross_amount' => $finalPrice,
            ),
            'customer_details' => array(
                'first_name' => Auth::user()->name,
                'email' => Auth::user()->email,
                'phone' => $request->phone,
                'shipping_address' => array(
                    'first_name' => Auth::user()->name,
                    'email' => Auth::user()->email,
                    'phone' => $request->phone,
                    'address' => $request->address,
                ),
            ),
        );

        // If price is 0, no need Midtrans
        if ($finalPrice <= 0) {
            $transaction->status = 'lunas';
            $transaction->save();
            return redirect()->route('user.dashboard')->with('success', 'Pembayaran berhasil dengan voucher penuh!');
        }

        try {
            $snapToken = \Midtrans\Snap::getSnapToken($params);
            $transaction->snap_token = $snapToken;
            $transaction->save();

            return redirect()->route('user.checkout.payment', $transaction);
        } catch (\Exception $e) {
            return back()->with('error', 'Gagal memproses pembayaran: ' . $e->getMessage());
        }
    }

    public function payment(Transaction $transaction)
    {
        // Ensure the transaction belongs to the user and is still pending
        if ($transaction->user_id !== Auth::id()) {
            abort(403);
        }

        if ($transaction->status !== 'pending') {
            return redirect()->route('user.dashboard')->with('success', 'Transaksi ini sudah selesai.');
        }

        $snapToken = $transaction->snap_token;
        return view('user.checkout.payment', compact('transaction', 'snapToken'));
    }

    public function success(Request $request)
    {
        $orderId = $request->order_id;
        
        if (!$orderId) {
            return redirect()->route('user.dashboard')->with('error', 'Order ID tidak ditemukan.');
        }

        $transaction = Transaction::where('order_id', $orderId)->first();
        
        if (!$transaction) {
            return redirect()->route('user.dashboard')->with('error', 'Transaksi tidak ditemukan di sistem.');
        }

        try {
            $status = \Midtrans\Transaction::status($orderId);
            
            // Log status for debugging
            \Log::info('Midtrans Status Sync for ' . $orderId, (array) $status);

            if ($status->transaction_status == 'capture' || $status->transaction_status == 'settlement') {
                $transaction->status = 'lunas';
                $transaction->save();
                
                // Redirect based on role to be safe
                $route = Auth::user()->role === 'admin' ? 'admin.dashboard' : 'user.dashboard';
                return redirect()->route($route)->with('success', 'Pembayaran berhasil dikonfirmasi! Pendapatan telah bertambah.');
            }
        } catch (\Exception $e) {
            \Log::error('Midtrans Sync Error: ' . $e->getMessage());
            return redirect()->route('user.dashboard')->with('success', 'Pembayaran sedang diproses.');
        }

        return redirect()->route('user.dashboard');
    }

    public function history()
    {
        $transactions = Transaction::with('product', 'userVoucher.voucher')
            ->where('user_id', Auth::id())
            ->latest()
            ->get();

        return view('user.transactions.index', compact('transactions'));
    }
}
