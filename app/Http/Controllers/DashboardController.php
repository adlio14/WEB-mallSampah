<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\WasteDeposit;
use App\Models\Transaction;
use App\Models\UserVoucher;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function admin()
    {
        $todayDeposits = WasteDeposit::whereDate('created_at', today())->sum('weight_kg');
        $recentTransactions = Transaction::with(['user', 'product'])->latest()->take(5)->get();
        $totalRevenue = Transaction::where('status', 'lunas')->sum('final_price');
        $paidTransactionsCount = Transaction::where('status', 'lunas')->count();
        $pendingTransactionsCount = Transaction::where('status', 'pending')->count();

        return view('admin.dashboard', compact('todayDeposits', 'recentTransactions', 'totalRevenue', 'paidTransactionsCount', 'pendingTransactionsCount'));
    }

    public function user()
    {
        $user = Auth::user();
        $totalDeposited = WasteDeposit::where('user_id', $user->id)->sum('weight_kg');
        $activeVouchersCount = UserVoucher::where('user_id', $user->id)->where('is_used', false)->count();

        return view('user.dashboard', compact('user', 'totalDeposited', 'activeVouchersCount'));
    }
}
