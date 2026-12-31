<?php

namespace App\Exports;

use App\Models\Transaction;
use App\Models\WasteDeposit;
use Illuminate\Support\Facades\Auth;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithMultipleSheets;

class HistoryExport implements WithMultipleSheets
{
    public function sheets(): array
    {
        return [
            new WasteDepositSheet(),
            new TransactionSheet(),
        ];
    }
}

class WasteDepositSheet implements FromCollection, WithHeadings, WithMapping, \Maatwebsite\Excel\Concerns\WithTitle
{
    public function collection()
    {
        return WasteDeposit::where('user_id', Auth::id())->latest()->get();
    }

    public function headings(): array
    {
        return ['Tanggal', 'Jenis Sampah', 'Berat (Kg)', 'Poin', 'Status'];
    }

    public function map($deposit): array
    {
        return [
            $deposit->created_at->format('d/m/Y H:i'),
            $deposit->waste_type ?? '-',
            $deposit->weight_kg,
            $deposit->points_awarded,
            $deposit->status,
        ];
    }

    public function title(): string
    {
        return 'Riwayat Setoran';
    }
}

class TransactionSheet implements FromCollection, WithHeadings, WithMapping, \Maatwebsite\Excel\Concerns\WithTitle
{
    public function collection()
    {
        return Transaction::with('product')->where('user_id', Auth::id())->latest()->get();
    }

    public function headings(): array
    {
        return ['Tanggal', 'Order ID', 'Produk', 'Harga Asli', 'Diskon', 'Total Bayar', 'Status'];
    }

    public function map($trx): array
    {
        return [
            $trx->created_at->format('d/m/Y H:i'),
            $trx->order_id,
            $trx->product->name ?? '-',
            $trx->original_price,
            $trx->discount_amount,
            $trx->final_price,
            $trx->status,
        ];
    }

    public function title(): string
    {
        return 'Riwayat Belanja';
    }
}
