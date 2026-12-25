<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Laporan Shift</title>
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
        <strong>Laporan Shift</strong><br>
        @if ($request->filled('tanggal_mulai') || $request->filled('tanggal_selesai'))
            Periode: {{ $request->tanggal_mulai ? \Carbon\Carbon::parse($request->tanggal_mulai)->format('d/m/Y') : '-' }} 
            – 
            {{ $request->tanggal_selesai ? \Carbon\Carbon::parse($request->tanggal_selesai)->format('d/m/Y') : '-' }}<br>
        @endif
        Tanggal cetak: {{ $generatedAt->format('d/m/Y H:i') }}
    </p>

    <table>
        <thead>
            <tr>
                <th>Kasir</th>
                <th>Unit</th>
                <th>Mulai</th>
                <th>Selesai</th>
                <th class="text-right">Saldo Awal</th>
                <th class="text-right">Penjualan</th>
                <th class="text-right">Saldo Akhir</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($shifts as $shift)
                <tr>
                    <td>{{ $shift->user?->nama ?? '-' }}</td>
                    <td>{{ $shift->unitUsaha?->nama_unit ?? '-' }}</td>
                    <td>{{ $shift->waktu_mulai?->format('d/m/Y H:i') }}</td>
                    <td>{{ $shift->waktu_selesai?->format('d/m/Y H:i') }}</td>
                    <td class="text-right">Rp {{ number_format($shift->saldo_awal, 0, ',', '.') }}</td>
                    <td class="text-right">Rp {{ number_format($shift->penjualan ?? 0, 0, ',', '.') }}</td>
                    <td class="text-right">Rp {{ number_format($shift->saldo_akhir ?? 0, 0, ',', '.') }}</td>
                </tr>
            @empty
                <tr><td colspan="7" class="text-center">Tidak ada data shift.</td></tr>
            @endforelse
        </tbody>
    </table>

    <div class="footer">
        Dibuat oleh: {{ $generatedBy }} | Digenerate pada {{ $generatedAt->format('d/m/Y H:i:s') }}
    </div>
</body>
</html>
