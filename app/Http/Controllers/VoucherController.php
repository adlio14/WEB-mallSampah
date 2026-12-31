<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Voucher;
use App\Models\UserVoucher;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class VoucherController extends Controller
{
    public function index()
    {
        $vouchers = Voucher::where('is_active', true)->get();
        return view('user.vouchers.index', compact('vouchers'));
    }

    public function exchange(Request $request, Voucher $voucher)
    {
        $user = Auth::user();

        if ($user->point_balance < $voucher->points_required) {
            return back()->with('error', 'Poin tidak cukup untuk menukarkan voucher ini.');
        }

        DB::transaction(function () use ($user, $voucher) {
            $user->point_balance -= $voucher->points_required;
            $user->save();

            UserVoucher::create([
                'user_id' => $user->id,
                'voucher_id' => $voucher->id,
            ]);
        });

        return redirect()->route('user.vouchers.my')->with('success', 'Voucher berhasil ditukarkan!');
    }

    public function myVouchers()
    {
        $userVouchers = UserVoucher::with('voucher')
            ->where('user_id', Auth::id())
            ->latest()
            ->get();
            
        return view('user.vouchers.my', compact('userVouchers'));
    }
}
