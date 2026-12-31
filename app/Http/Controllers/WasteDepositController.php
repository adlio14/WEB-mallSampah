<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\WasteDeposit;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class WasteDepositController extends Controller
{
    // ==========================================
    // USER METHODS
    // ==========================================
    public function create()
    {
        return view('user.wastes.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'weight_kg' => 'required|numeric|min:0.1',
            'waste_type' => 'required|string|max:255',
        ]);

        WasteDeposit::create([
            'user_id' => Auth::id(),
            'weight_kg' => $request->weight_kg,
            'waste_type' => $request->waste_type,
            'status' => 'pending',
            'points_awarded' => 0,
        ]);

        return redirect()->route('user.wastes.history')->with('success', 'Pengajuan setor sampah berhasil dikirim! Menunggu konfirmasi admin.');
    }

    public function history()
    {
        $deposits = WasteDeposit::where('user_id', Auth::id())
            ->latest()
            ->get();

        return view('user.wastes.history', compact('deposits'));
    }

    // ==========================================
    // ADMIN METHODS
    // ==========================================
    public function indexPending()
    {
        $pendingDeposits = WasteDeposit::with('user')
            ->where('status', 'pending')
            ->oldest()
            ->get();
            
        return view('admin.wastes.index', compact('pendingDeposits'));
    }

    public function confirm(Request $request, WasteDeposit $wasteDeposit)
    {
        $request->validate([
            'actual_weight_kg' => 'required|numeric|min:0.1',
        ]);

        DB::transaction(function () use ($request, $wasteDeposit) {
            $points = floor($request->actual_weight_kg * 500);

            $wasteDeposit->admin_id = Auth::id();
            $wasteDeposit->weight_kg = $request->actual_weight_kg;
            $wasteDeposit->points_awarded = $points;
            $wasteDeposit->status = 'confirmed';
            $wasteDeposit->save();

            $user = $wasteDeposit->user;
            $user->point_balance += $points;
            $user->save();
        });

        return back()->with('success', 'Setoran sampah dikonfirmasi. Poin telah ditambahkan ke saldo User.');
    }

    public function reject(WasteDeposit $wasteDeposit)
    {
        $wasteDeposit->admin_id = Auth::id();
        $wasteDeposit->status = 'rejected';
        $wasteDeposit->save();

        return back()->with('success', 'Pengajuan setor sampah ditolak.');
    }
}
