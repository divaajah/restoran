<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Laporan Penjualan</title>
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
        .summary { margin: 12px 0; }
        .summary td { border: none; padding: 3px 0; }
        .footer { margin-top: 24px; font-size: 10px; color: #888; border-top: 1px solid #eee; padding-top: 8px; }
    </style>
</head>
<body>
    <h1>Restoran App</h1>
    <p class="meta">
        <strong>Laporan Penjualan</strong><br>
        Periode: {{ $tanggalMulai->format('d/m/Y') }} – {{ $tanggalSelesai->format('d/m/Y') }}<br>
        Tanggal cetak: {{ $generatedAt->format('d/m/Y H:i') }}
    </p>

    <table class="summary">
        <tr><td width="180"><strong>Total Transaksi</strong></td><td>{{ number_format($summary['total_transaksi'], 0, ',', '.') }}</td></tr>
        <tr><td><strong>Total Pendapatan</strong></td><td>Rp {{ number_format($summary['total_pendapatan'], 0, ',', '.') }}</td></tr>
        <tr><td><strong>Rata-rata per Transaksi</strong></td><td>Rp {{ number_format($summary['rata_rata_transaksi'], 0, ',', '.') }}</td></tr>
        <tr><td><strong>Total Item Terjual</strong></td><td>{{ number_format($summary['total_item_terjual'], 0, ',', '.') }}</td></tr>
    </table>

    <h2>Top 10 Menu Terlaris</h2>
    <table>
        <thead>
            <tr>
                <th class="text-center">#</th>
                <th>Menu</th>
                <th>Kategori</th>
                <th class="text-center">Terjual</th>
                <th class="text-right">Pendapatan</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($topMenus as $index => $menu)
                <tr>
                    <td class="text-center">{{ $index + 1 }}</td>
                    <td>{{ $menu->nama_menu }}</td>
                    <td>{{ $menu->nama_kategori }}</td>
                    <td class="text-center">{{ number_format($menu->total_terjual, 0, ',', '.') }}</td>
                    <td class="text-right">Rp {{ number_format($menu->total_pendapatan, 0, ',', '.') }}</td>
                </tr>
            @empty
                <tr><td colspan="5" class="text-center">Tidak ada data.</td></tr>
            @endforelse
        </tbody>
    </table>

    <h2>Daftar Transaksi</h2>
    <table>
        <thead>
            <tr>
                <th>Kode</th>
                <th>Tanggal</th>
                <th>Kasir</th>
                <th class="text-right">Total</th>
                <th>Metode</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($transaksis as $trx)
                <tr>
                    <td>{{ $trx->kode_transaksi }}</td>
                    <td>{{ $trx->tanggal_transaksi->format('d/m/Y H:i') }}</td>
                    <td>{{ $trx->user?->nama ?? '-' }}</td>
                    <td class="text-right">Rp {{ number_format($trx->total_bayar, 0, ',', '.') }}</td>
                    <td>{{ ucfirst($trx->metode_bayar) }}</td>
                </tr>
            @empty
                <tr><td colspan="5" class="text-center">Tidak ada transaksi.</td></tr>
            @endforelse
        </tbody>
    </table>

    <div class="footer">
        Dibuat oleh: {{ $generatedBy }} | Digenerate pada {{ $generatedAt->format('d/m/Y H:i:s') }}
    </div>
</body>
</html>
