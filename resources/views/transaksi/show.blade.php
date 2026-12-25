@extends('layouts.app')

@section('title', 'Detail Transaksi')
@section('page-title', 'Detail Transaksi')

@section('content')
    <div class="no-print mb-4 flex gap-3">
        <button type="button" onclick="window.print()" class="rounded-lg bg-orange-500 px-4 py-2 text-sm font-semibold text-white hover:bg-orange-600">
            Cetak
        </button>
        <a href="{{ route('transaksi.index') }}" class="rounded-lg border border-gray-300 px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50">
            Kembali
        </a>
    </div>

    <div id="receipt" class="mx-auto max-w-lg rounded-xl bg-white p-8 shadow-sm print:shadow-none">
        <div class="border-b border-dashed border-gray-300 pb-4 text-center">
            <h1 class="text-xl font-bold text-gray-900">{{ config('app.name') }}</h1>
            <p class="mt-1 text-sm text-gray-500">Struk Transaksi</p>
        </div>

        <div class="border-b border-dashed border-gray-300 py-4 text-sm">
            <div class="flex justify-between py-1">
                <span class="text-gray-500">Kode</span>
                <span class="font-mono font-medium text-gray-900">{{ $transaksi->kode_transaksi }}</span>
            </div>
            <div class="flex justify-between py-1">
                <span class="text-gray-500">Tanggal</span>
                <span class="text-gray-900">{{ $transaksi->tanggal_transaksi->format('d/m/Y H:i') }}</span>
            </div>
            <div class="flex justify-between py-1">
                <span class="text-gray-500">Kasir</span>
                <span class="text-gray-900">{{ $transaksi->user?->nama ?? '-' }}</span>
            </div>
            <div class="flex justify-between py-1">
                <span class="text-gray-500">Status</span>
                @php
                    $badge = match ($transaksi->status) {
                        'selesai' => 'text-green-600',
                        'pending' => 'text-yellow-600',
                        'dibatalkan' => 'text-red-600',
                        default => 'text-gray-600',
                    };
                @endphp
                <span class="font-medium capitalize {{ $badge }}">{{ $transaksi->status }}</span>
            </div>
        </div>

        <table class="mt-4 w-full text-sm">
            <thead>
                <tr class="border-b border-gray-200 text-left text-gray-500">
                    <th class="pb-2">Menu</th>
                    <th class="pb-2 text-right">Harga</th>
                    <th class="pb-2 text-center">Qty</th>
                    <th class="pb-2 text-right">Subtotal</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @foreach ($transaksi->detailTransaksi as $detail)
                    <tr>
                        <td class="py-2 text-gray-900">{{ $detail->nama_menu }}</td>
                        <td class="py-2 text-right text-gray-600">{{ number_format($detail->harga_satuan, 0, ',', '.') }}</td>
                        <td class="py-2 text-center text-gray-600">{{ $detail->jumlah }}</td>
                        <td class="py-2 text-right font-medium text-gray-900">{{ number_format($detail->subtotal, 0, ',', '.') }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <div class="mt-4 border-t border-dashed border-gray-300 pt-4 text-sm">
            @if ($transaksi->diskon > 0)
                <div class="flex justify-between py-1">
                    <span class="text-gray-500">Diskon</span>
                    <span class="text-gray-900">Rp {{ number_format($transaksi->diskon, 0, ',', '.') }}</span>
                </div>
            @endif
            <div class="flex justify-between py-1 text-base font-bold">
                <span class="text-gray-800">Total Bayar</span>
                <span class="text-orange-600">Rp {{ number_format($transaksi->total_bayar, 0, ',', '.') }}</span>
            </div>
            <div class="flex justify-between py-1">
                <span class="text-gray-500">Metode Bayar</span>
                <span class="capitalize text-gray-900">{{ $transaksi->metode_bayar }}</span>
            </div>
            @if ($transaksi->metode_bayar === 'tunai')
                <div class="flex justify-between py-1">
                    <span class="text-gray-500">Uang Bayar</span>
                    <span class="text-gray-900">Rp {{ number_format($transaksi->uang_bayar, 0, ',', '.') }}</span>
                </div>
                <div class="flex justify-between py-1">
                    <span class="text-gray-500">Kembalian</span>
                    <span class="text-gray-900">Rp {{ number_format($transaksi->kembalian, 0, ',', '.') }}</span>
                </div>
            @endif
            @if ($transaksi->catatan)
                <div class="mt-2 rounded bg-gray-50 p-2 text-gray-600">
                    <span class="font-medium">Catatan:</span> {{ $transaksi->catatan }}
                </div>
            @endif
        </div>

        <p class="mt-6 text-center text-xs text-gray-400">Terima kasih atas kunjungan Anda</p>
    </div>
@endsection

@push('scripts')
<style>
    @media print {
        aside,
        header,
        .no-print,
        nav {
            display: none !important;
        }

        body {
            background: #fff !important;
        }

        main {
            padding: 0 !important;
        }

        #receipt {
            box-shadow: none !important;
            max-width: 100% !important;
            margin: 0 !important;
        }
    }
</style>
@endpush
