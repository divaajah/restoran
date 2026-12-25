@extends('layouts.app')
@section('title', 'Shift')
@section('page-title', 'Shift')

@section('content')
@if ($shift)
<div class="rounded-xl bg-white p-6 shadow-sm">
    <div class="grid grid-cols-1 gap-8 lg:grid-cols-2">
        <!-- Left Column: Payment Summary & Actions -->
        <div>
            <div class="mb-4 flex gap-2">
                <a href="{{ route('pos.shift.cetak') }}" class="rounded bg-[#1e88e5] px-4 py-2 text-sm font-semibold text-white shadow hover:bg-blue-600">
                    <i class="fa fa-print mr-1"></i> Cetak Semua
                </a>
            </div>
            
            <div class="rounded-lg border border-gray-200">
                <table class="w-full text-sm">
                    <thead>
                        <tr class="bg-white border-b border-gray-200">
                            <th colspan="2" class="py-3 text-center font-bold text-gray-800">Penjualan</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($paymentSummary as $payment)
                        <tr class="border-b border-gray-100 bg-white">
                            <td class="py-3 px-4 font-semibold text-gray-700">Bayar {{ $payment->jenis }}</td>
                            <td class="py-3 px-4 text-right">{{ $payment->count }}</td>
                        </tr>
                        <tr class="border-b border-gray-100 bg-white">
                            <td class="py-3 px-4 font-bold text-gray-800">Total Bayar {{ $payment->jenis }}</td>
                            <td class="py-3 px-4 text-right font-bold">Rp {{ number_format($payment->total, 0, ',', '.') }},-</td>
                        </tr>
                        @endforeach
                        <tr class="border-b border-gray-100 bg-white">
                            <td class="py-3 px-4 font-bold text-gray-800">Total Penjualan</td>
                            <td class="py-3 px-4 text-right font-bold">Rp {{ number_format($penjualan, 0, ',', '.') }},-</td>
                        </tr>
                        <tr class="bg-white">
                            <td class="py-3 px-4 font-bold text-gray-800">Total Refund</td>
                            <td class="py-3 px-4 text-right font-bold">Rp {{ number_format($totalRefund, 0, ',', '.') }},-</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Right Column: Shift Info & Close Form -->
        <div>
            <form method="POST" action="{{ route('pos.shift.tutup') }}" class="space-y-3">
                @csrf
                
                <div class="flex items-center gap-3">
                    <label class="w-1/3 shrink-0 text-sm font-bold text-gray-700">Outlet</label>
                    <input type="text" readonly value="{{ $shift->unitUsaha?->nama_unit ?? '-' }}" class="w-full rounded border border-gray-300 bg-gray-50 px-3 py-2 text-sm text-gray-600 focus:outline-none">
                </div>
                
                <div class="flex items-center gap-3">
                    <label class="w-1/3 shrink-0 text-sm font-bold text-gray-700">Kasir</label>
                    <input type="text" readonly value="{{ $shift->user?->nama }}" class="w-full rounded border border-gray-300 bg-gray-50 px-3 py-2 text-sm text-gray-600 focus:outline-none">
                </div>

                <div class="flex items-center gap-3">
                    <label class="w-1/3 shrink-0 text-sm font-bold text-gray-700">Awal Shift</label>
                    <input type="text" readonly value="{{ $shift->waktu_mulai->format('Y-m-d H:i:s') }}" class="w-full rounded border border-gray-300 bg-gray-50 px-3 py-2 text-sm text-gray-600 focus:outline-none">
                </div>

                <div class="flex items-center gap-3">
                    <label class="w-1/3 shrink-0 text-sm font-bold text-gray-700">Saldo Awal</label>
                    <input type="text" readonly value="{{ number_format($shift->saldo_awal, 0, ',', '.') }}" class="w-full rounded border border-gray-300 bg-gray-50 px-3 py-2 text-sm text-gray-600 focus:outline-none">
                </div>

                <div class="flex items-center gap-3">
                    <label class="w-1/3 shrink-0 text-sm font-bold text-gray-700">Keterangan</label>
                    <input type="text" readonly value="{{ $shift->keterangan ?? '-' }}" class="w-full rounded border border-gray-300 bg-gray-50 px-3 py-2 text-sm text-gray-600 focus:outline-none">
                </div>

                <div class="flex items-center gap-3">
                    <label class="w-1/3 shrink-0 text-sm font-bold text-gray-700">Tutup Shift (*)</label>
                    <input type="text" readonly value="{{ now()->format('Y-m-d H:i') }}" class="w-full rounded border border-gray-300 bg-white px-3 py-2 text-sm text-gray-700 focus:outline-none">
                </div>

                <div class="flex items-center gap-3">
                    <label class="w-1/3 shrink-0 text-sm font-bold text-gray-700">Tutup Saldo (*)</label>
                    <input type="number" name="saldo_akhir" required class="w-full rounded border border-gray-300 bg-white px-3 py-2 text-sm text-gray-700 focus:border-blue-500 focus:outline-none focus:ring-1 focus:ring-blue-500" value="{{ $penjualan + $shift->saldo_awal }}">
                </div>

                <div class="flex items-start gap-3">
                    <label class="w-1/3 shrink-0 pt-2 text-sm font-bold text-gray-700">Keterangan</label>
                    <textarea name="keterangan_tutup" placeholder="Keterangan" rows="2" class="w-full rounded border border-gray-300 bg-white px-3 py-2 text-sm text-gray-700 focus:border-blue-500 focus:outline-none focus:ring-1 focus:ring-blue-500"></textarea>
                </div>

                <div class="mt-4 flex justify-end">
                    <button type="submit" class="rounded bg-gray-200 px-6 py-2.5 text-sm font-bold text-gray-700 shadow-sm transition hover:bg-gray-300">
                        Tutup Shift
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@else
<div class="grid grid-cols-1 gap-6 lg:grid-cols-2">
    <div class="rounded-xl bg-white p-6 shadow-sm">
        <h3 class="mb-4 font-semibold text-gray-800">Ringkasan</h3>
        <table class="w-full text-sm">
            <tr class="border-b"><td class="py-2 text-gray-600">Penjualan</td><td class="py-2 text-right font-medium">Rp {{ number_format($penjualan, 0, ',', '.') }},-</td></tr>
            <tr class="border-b"><td class="py-2 text-gray-600">Pesanan</td><td class="py-2 text-right font-medium">Rp {{ number_format($pesanan, 0, ',', '.') }},-</td></tr>
            <tr class="border-b"><td class="py-2 text-gray-600">Total Saldo</td><td class="py-2 text-right font-medium">Rp {{ number_format(($shift?->saldo_awal ?? 0) + $penjualan, 0, ',', '.') }},-</td></tr>
            <tr><td class="py-2 text-gray-600">Kas Kecil</td><td class="py-2 text-right font-medium">Rp {{ number_format($kasKecil, 0, ',', '.') }},-</td></tr>
        </table>
    </div>

    <div class="rounded-xl bg-white p-6 shadow-sm">
        <h3 class="mb-4 font-semibold">Buka Shift Baru</h3>
        <form method="POST" action="{{ route('pos.shift.buka') }}" class="space-y-3">
            @csrf
            <div><label class="text-sm">Outlet</label>
                <select name="id_unit" class="mt-1 w-full rounded border px-3 py-2 text-sm">
                    @foreach ($units as $u)<option value="{{ $u->id_unit }}">{{ $u->nama_unit }}</option>@endforeach
                </select>
            </div>
            <div><label class="text-sm">Saldo Awal</label><input type="number" name="saldo_awal" required class="mt-1 w-full rounded border px-3 py-2 text-sm"></div>
            <div><label class="text-sm">Keterangan</label><textarea name="keterangan" rows="3" class="mt-1 w-full rounded border px-3 py-2 text-sm" placeholder="BCA, Mandiri, dll."></textarea></div>
            <button type="submit" class="w-full rounded-lg bg-[#1e88e5] py-2.5 text-sm font-semibold text-white">Buka Shift</button>
        </form>
    </div>
</div>
@endif
@endsection
