<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Daftar Transaksi</title>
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
    </style>
</head>
<body>
    <h1>Restoran App</h1>
    <p class="meta">
        <strong>Daftar Transaksi</strong><br>
        @if ($request->filled('search'))
            Pencarian: "{{ $request->search }}"<br>
        @endif
        Tanggal cetak: {{ $generatedAt->format('d/m/Y H:i') }}
    </p>

    <table>
        <thead>
            <tr>
                <th>Kode</th>
                <th>Kasir</th>
                <th>Tanggal</th>
                <th class="text-right">Total Bayar</th>
                <th>Metode</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($transaksis as $trx)
                <tr>
                    <td>{{ $trx->kode_transaksi }}</td>
                    <td>{{ $trx->user?->nama ?? '-' }}</td>
                    <td>{{ $trx->tanggal_transaksi->format('d/m/Y H:i') }}</td>
                    <td class="text-right">Rp {{ number_format($trx->total_bayar, 0, ',', '.') }}</td>
                    <td>{{ ucfirst($trx->metode_bayar) }}</td>
                    <td>{{ ucfirst($trx->status) }}</td>
                </tr>
            @empty
                <tr><td colspan="6" class="text-center">Tidak ada transaksi.</td></tr>
            @endforelse
        </tbody>
    </table>

    <div class="footer">
        Dibuat oleh: {{ $generatedBy }} | Digenerate pada {{ $generatedAt->format('d/m/Y H:i:s') }}
    </div>
</body>
</html>
