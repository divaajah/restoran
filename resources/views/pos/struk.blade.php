<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Struk {{ $transaksi->kode_transaksi }}</title>
    <style>
        * { box-sizing: border-box; }
        body {
            margin: 0;
            padding: 16px 8px;
            background: #eceff1;
            font-family: 'Segoe UI', Tahoma, Arial, sans-serif;
            color: #000;
        }
        .sheet {
            width: 58mm;
            margin: 0 auto 12px;
            padding: 6mm 4mm;
            background: #fff;
            font-size: 11px;
            line-height: 1.45;
        }
        .center { text-align: center; }
        .bold { font-weight: 700; }
        .logo { max-width: 42mm; margin: 0 auto 4px; display: block; }
        .store { font-size: 13px; font-weight: 700; margin-bottom: 2px; }
        .sep { border-top: 1px dashed #000; margin: 6px 0; }
        table { width: 100%; border-collapse: collapse; }
        td { vertical-align: top; padding: 1px 0; }
        .qty { width: 30px; text-align: center; white-space: nowrap; }
        .amount { width: 62px; text-align: right; white-space: nowrap; }
        .note { padding-left: 4px; font-size: 10px; font-style: italic; }
        .thanks { padding: 14mm 4mm; text-align: center; }
        .toolbar {
            width: 58mm;
            margin: 0 auto 14px;
            display: flex;
            gap: 8px;
        }
        .toolbar a, .toolbar button {
            flex: 1;
            padding: 10px 8px;
            border: none;
            border-radius: 6px;
            font-size: 12px;
            font-weight: 700;
            text-align: center;
            text-decoration: none;
            cursor: pointer;
        }
        .btn-print { background: #f9a825; color: #212121; }
        .btn-back { background: #1e88e5; color: #fff; }

        @media print {
            body { background: #fff; padding: 0; }
            .toolbar { display: none !important; }
            .sheet { width: auto; margin: 0; padding: 0 2mm; }
            .page-break { page-break-before: always; }
        }
    </style>
</head>
<body>
    @php
        $logo = file_exists(public_path('logo.png')) ? asset('logo.png') : null;
        $rupiah = fn ($v) => number_format((float) $v, 0, ',', '.').',-';
    @endphp

    <div class="toolbar">
        <button type="button" class="btn-print" onclick="window.print()">Cetak Ulang</button>
        <a class="btn-back" href="{{ route('pos.kasir') }}">Transaksi Baru</a>
    </div>

    {{-- Struk --}}
    <div class="sheet">
        <div class="center">
            @if ($logo)
                <img src="{{ $logo }}" alt="" class="logo">
            @endif
            <div class="store">{{ config('app.name') }}</div>
        </div>

        <div class="sep"></div>

        <table>
            <tr>
                <td>{{ $transaksi->tanggal_transaksi?->format('d M Y') }}</td>
                <td style="text-align:right">{{ $transaksi->tanggal_transaksi?->format('H:i') }}</td>
            </tr>
            <tr>
                <td>Order ID</td>
                <td style="text-align:right">{{ $transaksi->kode_transaksi }}</td>
            </tr>
            <tr>
                <td>Collected By</td>
                <td style="text-align:right">{{ $transaksi->user?->nama ?? '-' }}</td>
            </tr>
            <tr>
                <td>Customer</td>
                <td style="text-align:right">{{ $transaksi->pelanggan?->nama_pelanggan ?? 'Umum' }}</td>
            </tr>
            <tr>
                <td>Line</td>
                <td style="text-align:right">{{ $transaksi->tipe_penjualan }}</td>
            </tr>
        </table>

        <div class="sep"></div>

        <table>
            @foreach ($transaksi->detailTransaksi as $item)
                <tr>
                    <td>{{ strtoupper($item->nama_menu) }}</td>
                    <td class="qty">{{ (int) $item->jumlah }} X</td>
                    <td class="amount">{{ $rupiah($item->subtotal) }}</td>
                </tr>
                @if ($item->catatan_item)
                    <tr>
                        <td colspan="3" class="note">{{ $item->catatan_item }}</td>
                    </tr>
                @endif
            @endforeach
        </table>

        <div class="sep"></div>

        <table>
            <tr>
                <td class="bold">Sub Total</td>
                <td class="amount bold">{{ $rupiah($transaksi->total_harga) }}</td>
            </tr>
            @if ((float) $transaksi->diskon > 0)
                <tr>
                    <td>Diskon</td>
                    <td class="amount">-{{ $rupiah($transaksi->diskon) }}</td>
                </tr>
            @endif
            <tr>
                <td class="bold">Total</td>
                <td class="amount bold">{{ $rupiah($transaksi->total_bayar) }}</td>
            </tr>

            @forelse ($transaksi->pembayarans as $bayar)
                <tr>
                    <td>{{ $bayar->jenis }}</td>
                    <td class="amount">{{ $rupiah($bayar->nominal) }}</td>
                </tr>
                @if ($bayar->nomor_bukti)
                    <tr>
                        <td colspan="2" class="note">Bukti: {{ $bayar->nomor_bukti }}</td>
                    </tr>
                @endif
            @empty
                <tr>
                    <td>{{ ucfirst($transaksi->metode_bayar) }}</td>
                    <td class="amount">{{ $rupiah($transaksi->uang_bayar ?? $transaksi->total_bayar) }}</td>
                </tr>
            @endforelse

            @if ((float) $transaksi->kembalian > 0)
                <tr>
                    <td>Kembali</td>
                    <td class="amount">{{ $rupiah($transaksi->kembalian) }}</td>
                </tr>
            @endif
        </table>
    </div>

    {{-- Slip terima kasih (lembar kedua saat dicetak) --}}
    <div class="sheet page-break">
        <div class="thanks">
            <div>TERIMA KASIH</div>
            <div>{{ $transaksi->tanggal_transaksi?->format('Y-m-d H:i:s') }}</div>
        </div>
    </div>

    <script>
        // Buka dialog cetak otomatis setelah struk tampil
        window.addEventListener('load', function () {
            setTimeout(function () { window.print(); }, 350);
        });
    </script>
</body>
</html>
