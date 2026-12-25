<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Ringkasan Shift Saat Ini</title>
    <style>
        body { font-family: Georgia, 'Times New Roman', serif; font-size: 11px; color: #333; margin: 24px; }
        h1 { font-size: 20px; margin: 0 0 4px 0; color: #ea580c; }
        h2 { font-size: 13px; margin: 18px 0 8px 0; border-bottom: 1px solid #ccc; padding-bottom: 4px; }
        .meta { font-size: 10px; color: #666; margin-bottom: 16px; }
        table { width: 100%; border-collapse: collapse; margin-top: 6px; }
        th, td { border: 1px solid #ddd; padding: 6px 8px; text-align: left; }
        th { background: #f3f4f6; font-size: 10px; }
        .text-right { text-align: right; }
        .text-center { text-align: center; }
        .footer { margin-top: 24px; font-size: 10px; color: #888; border-top: 1px solid #eee; padding-top: 8px; }
        .summary { width: 50%; border: none; margin-bottom: 20px; }
        .summary td { border: none; padding: 4px; font-size: 11px; }
        .summary td:first-child { font-weight: bold; width: 120px; }
    </style>
</head>
<body>
    <h1>Restoran App</h1>
    <p class="meta">
        <strong>Ringkasan Shift</strong><br>
        Tanggal cetak: {{ $generatedAt->format('d/m/Y H:i') }}
    </p>

    <table class="summary">
        <tr>
            <td>Outlet</td>
            <td>: {{ $shift->unitUsaha?->nama_unit ?? '-' }}</td>
        </tr>
        <tr>
            <td>Kasir</td>
            <td>: {{ $shift->user?->nama ?? '-' }}</td>
        </tr>
        <tr>
            <td>Awal Shift</td>
            <td>: {{ $shift->waktu_mulai->format('d/m/Y H:i:s') }}</td>
        </tr>
        <tr>
            <td>Status</td>
            <td>: {{ ucfirst($shift->status) }}</td>
        </tr>
    </table>

    <h2>Keuangan</h2>
    <table>
        <tbody>
            <tr>
                <td><strong>Saldo Awal</strong></td>
                <td class="text-right">Rp {{ number_format($shift->saldo_awal, 0, ',', '.') }}</td>
            </tr>
            @foreach ($paymentSummary as $payment)
            <tr>
                <td>Bayar {{ ucfirst($payment->jenis) }} ({{ $payment->count }}x)</td>
                <td class="text-right">Rp {{ number_format($payment->total, 0, ',', '.') }}</td>
            </tr>
            @endforeach
            <tr>
                <td><strong>Total Penjualan</strong></td>
                <td class="text-right"><strong>Rp {{ number_format($penjualan, 0, ',', '.') }}</strong></td>
            </tr>
            <tr>
                <td>Total Refund / Batal</td>
                <td class="text-right">Rp {{ number_format($totalRefund, 0, ',', '.') }}</td>
            </tr>
        </tbody>
    </table>

    <h2>Item Terjual (Selama Shift)</h2>
    <table>
        <thead>
            <tr>
                <th>Nama Item</th>
                <th class="text-center">Qty</th>
                <th class="text-right">Total</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($itemsSold as $item)
                <tr>
                    <td>{{ $item->nama_menu }}</td>
                    <td class="text-center">{{ number_format($item->qty, 0, ',', '.') }}</td>
                    <td class="text-right">Rp {{ number_format($item->total, 0, ',', '.') }}</td>
                </tr>
            @empty
                <tr><td colspan="3" class="text-center">Belum ada item terjual di shift ini.</td></tr>
            @endforelse
        </tbody>
    </table>

    <div class="footer">
        Dicetak oleh: {{ $generatedBy }} | Digenerate pada {{ $generatedAt->format('d/m/Y H:i:s') }}
    </div>
</body>
</html>
