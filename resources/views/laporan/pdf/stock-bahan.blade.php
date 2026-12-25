<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Stock Bahan Baku</title>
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
        .text-red { color: #dc2626; }
        .text-green { color: #16a34a; }
        .text-orange { color: #ea580c; }
    </style>
</head>
<body>
    <h1>Restoran App</h1>
    <p class="meta">
        <strong>Laporan Stock Bahan Baku</strong><br>
        @if ($request->filled('unit'))
            Outlet ID: {{ $request->unit }}<br>
        @else
            Semua Outlet<br>
        @endif
        @if ($request->filled('kategori'))
            Kategori ID: {{ $request->kategori }}<br>
        @endif
        Tanggal cetak: {{ $generatedAt->format('d/m/Y H:i') }}
    </p>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Kategori</th>
                <th>Item</th>
                <th class="text-right">HPP</th>
                <th class="text-right">Limit</th>
                <th class="text-right">Last</th>
                <th class="text-right">In</th>
                <th class="text-right">Out</th>
                <th class="text-right">Waste</th>
                <th class="text-right">Stock</th>
                <th>Status</th>
                <th>Satuan</th>
                <th class="text-right">Total HPP</th>
            </tr>
        </thead>
        <tbody>
            @php $totalHpp = 0; @endphp
            @forelse ($items as $i => $stok)
                @php $totalHpp += $stok->total_hpp; @endphp
                <tr>
                    <td>{{ $i + 1 }}</td>
                    <td>{{ $stok->bahan?->kategori?->nama_kategori ?? '-' }}</td>
                    <td>{{ $stok->bahan?->nama_item }}</td>
                    <td class="text-right">{{ number_format($stok->hpp, 0, ',', '.') }}</td>
                    <td class="text-right">{{ number_format($stok->limit_stok, 0, ',', '.') }}</td>
                    <td class="text-right">{{ number_format($stok->stok_last, 0, ',', '.') }}</td>
                    <td class="text-right text-green">{{ number_format($stok->qty_masuk, 0, ',', '.') }}</td>
                    <td class="text-right text-orange">{{ number_format($stok->qty_keluar, 0, ',', '.') }}</td>
                    <td class="text-right text-red">{{ number_format($stok->qty_waste, 0, ',', '.') }}</td>
                    <td class="text-right {{ $stok->isBelowLimit() ? 'text-red' : '' }}">
                        <strong>{{ number_format($stok->qty_stok, 0, ',', '.') }}</strong>
                    </td>
                    <td>
                        @if ($stok->qty_stok <= 0)
                            Habis
                        @elseif ($stok->isBelowLimit())
                            Tipis
                        @else
                            OK
                        @endif
                    </td>
                    <td>{{ $stok->bahan?->satuan }}</td>
                    <td class="text-right">{{ number_format($stok->total_hpp, 0, ',', '.') }}</td>
                </tr>
            @empty
                <tr><td colspan="13" class="text-center">Belum ada data stok.</td></tr>
            @endforelse
        </tbody>
        @if ($items->isNotEmpty())
        <tfoot>
            <tr>
                <td colspan="12" class="text-right"><strong>TOTAL HPP</strong></td>
                <td class="text-right"><strong>{{ number_format($totalHpp, 0, ',', '.') }}</strong></td>
            </tr>
        </tfoot>
        @endif
    </table>

    <div class="footer">
        Dicetak oleh: {{ $generatedBy }} | Digenerate pada {{ $generatedAt->format('d/m/Y H:i:s') }}
    </div>
</body>
</html>
