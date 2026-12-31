<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Transaction;

class MidtransWebhookController extends Controller
{
    public function handle(Request $request)
    {
        $serverKey = env('MIDTRANS_SERVER_KEY');
        $hashed = hash("sha512", $request->order_id . $request->status_code . $request->gross_amount . $serverKey);

        \Log::info('Midtrans Webhook Received', [
            'order_id' => $request->order_id,
            'status_code' => $request->status_code,
            'gross_amount' => $request->gross_amount,
            'transaction_status' => $request->transaction_status,
            'signature_key_match' => ($hashed == $request->signature_key)
        ]);

        if ($hashed == $request->signature_key) {
            $transaction = Transaction::where('order_id', $request->order_id)->first();
            if ($transaction) {
                $status = $request->transaction_status;

                if ($status == 'capture' || $status == 'settlement') {
                    $transaction->status = 'lunas';
                } else if ($status == 'cancel' || $status == 'deny' || $status == 'expire') {
                    $transaction->status = 'failed';
                } else if ($status == 'pending') {
                    $transaction->status = 'pending';
                }
                
                $transaction->save();
                
                return response()->json(['status' => 'success', 'message' => 'Status updated to ' . $transaction->status]);
            }
        }

        return response()->json(['status' => 'error', 'message' => 'Invalid signature or transaction not found'], 400);
    }
}
