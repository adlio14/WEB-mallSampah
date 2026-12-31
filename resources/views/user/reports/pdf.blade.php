<!DOCTYPE html>
<html>
<head>
    <title>Riwayat Aktivitas MallSampah</title>
    <style>
        body { font-family: sans-serif; font-size: 12px; color: #333; }
        .header { text-align: center; margin-bottom: 30px; border-bottom: 2px solid #10b981; padding-bottom: 10px; }
        .title { font-size: 20px; font-bold; color: #065f46; }
        table { width: 100%; border-collapse: collapse; margin-bottom: 20px; }
        th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
        th { bg-color: #f9fafb; font-weight: bold; }
        .section-title { font-size: 16px; font-bold; margin: 20px 0 10px 0; color: #047857; }
        .footer { text-align: right; margin-top: 30px; font-style: italic; }
    </style>
</head>
<body>
    <div class="header">
        <div class="title">Riwayat Aktivitas MallSampah</div>
        <p>User: {{ $user->name }} ({{ $user->email }})</p>
        <p>Tanggal Cetak: {{ date('d M Y, H:i') }}</p>
    </div>

    <div class="section-title">Riwayat Setoran Sampah</div>
    <table>
        <thead>
            <tr>
                <th>Tanggal</th>
                <th>Jenis</th>
                <th>Berat (Kg)</th>
                <th>Poin</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @foreach($deposits as $deposit)
            <tr>
                <td>{{ $deposit->created_at->format('d/m/Y') }}</td>
                <td>{{ $deposit->waste_type ?? '-' }}</td>
                <td>{{ $deposit->weight_kg }}</td>
                <td>{{ $deposit->points_awarded }}</td>
                <td>{{ $deposit->status }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <div class="section-title">Riwayat Belanja Produk</div>
    <table>
        <thead>
            <tr>
                <th>Tanggal</th>
                <th>Produk</th>
                <th>Harga</th>
                <th>Diskon</th>
                <th>Total</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @foreach($transactions as $trx)
            <tr>
                <td>{{ $trx->created_at->format('d/m/Y') }}</td>
                <td>{{ $trx->product->name ?? '-' }}</td>
                <td>Rp {{ number_format($trx->original_price, 0, ',', '.') }}</td>
                <td>Rp {{ number_format($trx->discount_amount, 0, ',', '.') }}</td>
                <td>Rp {{ number_format($trx->final_price, 0, ',', '.') }}</td>
                <td>{{ $trx->status }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <div class="footer">
        Dicetak otomatis oleh Sistem MallSampah
    </div>
</body>
</html>
