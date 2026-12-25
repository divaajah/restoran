<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Pembelian Bahan Baku</title>
    <style>
        body { font-family: Georgia, 'Times New Roman', serif; font-size: 11px; color: #333; margin: 24px; }
        h1 { font-size: 20px; margin: 0 0 4px 0; color: #ea580c; }
        h2 { font-size: 13px; margin: 18px 0 8px 0; border-bottom: 1px solid #ccc; padding-bottom: 4px; }
        .meta { font-size: 10px; color: #666; margin-bottom: 16px; }
        table { width: 100%; border-collapse: collapse; margin-top: 6px; }
        th, td { border: 1px solid #ddd; padding: 4px 6px; text-align: left; }
        th { background: #f3f4f6; font-size: 10px; }
        .text-right { text-align: right; }
        .text-center { text-align: center; }
        .footer { margin-top: 24px; font-size: 10px; color: #888; border-top: 1px solid #eee; padding-top: 8px; }
    </style>
</head>
<body>
    <h1>Restoran App</h1>
    <p class="meta">
        <strong>Laporan Pembelian Bahan Baku</strong><br>
        @if ($request->filled('unit'))
            Outlet ID: {{ $request->unit }}<br>
        @else
            Semua Outlet<br>
        @endif
        @if ($request->filled('q'))
            Pencarian: "{{ $request->q }}"<br>
        @endif
        Tanggal cetak: {{ $generatedAt->format('d/m/Y H:i') }}
    </p>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Tanggal</th>
                <th>Nomor Bukti</th>
                <th>Outlet</th>
                <th>Supplier</th>
                <th class="text-right">Total</th>
                <th>Pembayaran</th>
                <th>Keterangan</th>
            </tr>
        </thead>
        <tbody>
            @php $totalPembelian = 0; @endphp
            @forelse ($items as $i => $row)
                @php $totalPembelian += $row->total; @endphp
                <tr>
                    <td>{{ $i + 1 }}</td>
                    <td>{{ $row->tanggal->format('d/m/Y') }}</td>
                    <td>{{ $row->nomor }}</td>
                    <td>{{ $row->unit?->nama_unit ?? '-' }}</td>
                    <td>{{ $row->supplier?->nama_supplier ?? '-' }}</td>
                    <td class="text-right">{{ number_format($row->total, 0, ',', '.') }}</td>
                    <td>{{ ucfirst($row->pembayaran) }}</td>
                    <td>{{ $row->keterangan ?? '-' }}</td>
                </tr>
            @empty
                <tr><td colspan="8" class="text-center">Belum ada data pembelian bahan baku.</td></tr>
            @endforelse
        </tbody>
        @if ($items->isNotEmpty())
        <tfoot>
            <tr>
                <td colspan="5" class="text-right"><strong>TOTAL</strong></td>
                <td class="text-right"><strong>{{ number_format($totalPembelian, 0, ',', '.') }}</strong></td>
                <td colspan="2"></td>
            </tr>
        </tfoot>
        @endif
    </table>

    <div class="footer">
        Dicetak oleh: {{ $generatedBy }} | Digenerate pada {{ $generatedAt->format('d/m/Y H:i:s') }}
    </div>
</body>
</html>
