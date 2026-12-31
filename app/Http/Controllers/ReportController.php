<?php

namespace App\Http\Controllers;

use App\Exports\HistoryExport;
use App\Models\Transaction;
use App\Models\WasteDeposit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Maatwebsite\Excel\Facades\Excel;
use Barryvdh\DomPDF\Facade\Pdf;

class ReportController extends Controller
{
    public function index()
    {
        $userId = Auth::id();

        $deposits = WasteDeposit::where('user_id', $userId)
            ->latest()
            ->get();

        $transactions = Transaction::with('product')
            ->where('user_id', $userId)
            ->latest()
            ->get();

        return view('user.reports.index', compact('deposits', 'transactions'));
    }

    public function exportExcel()
    {
        return Excel::download(new HistoryExport, 'riwayat-transaksi.xlsx');
    }

    public function exportPdf()
    {
        $userId = Auth::id();
        $deposits = WasteDeposit::where('user_id', $userId)->latest()->get();
        $transactions = Transaction::with('product')->where('user_id', $userId)->latest()->get();
        $user = Auth::user();

        $pdf = Pdf::loadView('user.reports.pdf', compact('deposits', 'transactions', 'user'));
        return $pdf->download('riwayat-transaksi.pdf');
    }
}
