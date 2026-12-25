@extends('layouts.app')
@section('title', 'Aktivitas POS')
@section('page-title', 'Aktivitas POS')

@section('content')
{{-- Filter & Export Bar --}}
<div class="mb-4 flex flex-wrap items-center justify-between gap-3">
    <form method="GET" class="flex flex-wrap items-center gap-2">
        <input type="date" name="tanggal" value="{{ request('tanggal', date('Y-m-d')) }}"
            class="rounded-lg border border-gray-300 px-3 py-2 text-sm focus:ring-2 focus:ring-blue-400 focus:outline-none">
        <button type="submit"
            class="rounded-lg bg-[#1e88e5] px-4 py-2 text-sm font-semibold text-white hover:bg-blue-700">
            Filter
        </button>
        @if(request('tanggal'))
        <a href="{{ route('pos.aktifitas.index') }}"
            class="rounded-lg border border-gray-300 px-4 py-2 text-sm text-gray-600 hover:bg-gray-50">
            Reset
        </a>
        @endif
    </form>
    <a href="{{ route('pos.aktifitas.export') }}?tanggal={{ request('tanggal', date('Y-m-d')) }}"
        class="flex items-center gap-2 rounded-lg bg-green-600 px-4 py-2 text-sm font-semibold text-white hover:bg-green-700">
        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/>
        </svg>
        Export Excel
    </a>
</div>

{{-- Summary Cards --}}
<div class="mb-4 grid grid-cols-2 gap-3 sm:grid-cols-4">
    <div class="rounded-xl bg-white p-4 shadow-sm">
        <p class="text-xs text-gray-500">Total Transaksi</p>
        <p class="text-2xl font-bold text-gray-800">{{ $aktifitas->count() }}</p>
    </div>
    <div class="rounded-xl bg-white p-4 shadow-sm">
        <p class="text-xs text-gray-500">Total Omzet</p>
        <p class="text-xl font-bold text-green-600">Rp {{ number_format($aktifitas->sum('total_bayar'), 0, ',', '.') }}</p>
    </div>
    <div class="rounded-xl bg-white p-4 shadow-sm">
        <p class="text-xs text-gray-500">Tunai</p>
        <p class="text-xl font-bold text-blue-600">{{ $aktifitas->where('metode_bayar','tunai')->count() }} trx</p>
    </div>
    <div class="rounded-xl bg-white p-4 shadow-sm">
        <p class="text-xs text-gray-500">Non-Tunai</p>
        <p class="text-xl font-bold text-purple-600">{{ $aktifitas->where('metode_bayar','!=','tunai')->count() }} trx</p>
    </div>
</div>

{{-- Tabel Aktivitas --}}
<div class="overflow-hidden rounded-xl bg-white shadow-sm">
    <div class="overflow-x-auto">
        <table class="min-w-full text-sm">
            <thead class="bg-gray-50 text-xs uppercase tracking-wider text-gray-500">
                <tr>
                    <th class="px-4 py-3 text-left">No</th>
                    <th class="px-4 py-3 text-left">Waktu</th>
                    <th class="px-4 py-3 text-left">Kode Transaksi</th>
                    <th class="px-4 py-3 text-left">Kasir</th>
                    <th class="px-4 py-3 text-left">Tipe</th>
                    <th class="px-4 py-3 text-right">Total Bayar</th>
                    <th class="px-4 py-3 text-left">Metode</th>
                    <th class="px-4 py-3 text-center">Status</th>
                    <th class="px-4 py-3 text-center">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse ($aktifitas as $i => $a)
                    <tr class="hover:bg-blue-50 transition-colors">
                        <td class="px-4 py-3 text-gray-400">{{ $i + 1 }}</td>
                        <td class="px-4 py-3 text-gray-600">
                            {{ $a->tanggal_transaksi->format('H:i:s') }}
                            <div class="text-[10px] text-gray-400">{{ $a->tanggal_transaksi->format('d/m/Y') }}</div>
                        </td>
                        <td class="px-4 py-3 font-mono text-xs font-semibold text-gray-800">{{ $a->kode_transaksi }}</td>
                        <td class="px-4 py-3 text-gray-700">{{ $a->user?->nama ?? '-' }}</td>
                        <td class="px-4 py-3 capitalize text-gray-600">{{ $a->tipe_penjualan ?? '-' }}</td>
                        <td class="px-4 py-3 text-right font-semibold text-gray-900">
                            Rp {{ number_format($a->total_bayar, 0, ',', '.') }}
                            @if($a->diskon > 0)
                                <div class="text-[10px] text-red-400">-Rp {{ number_format($a->diskon, 0, ',', '.') }}</div>
                            @endif
                        </td>
                        <td class="px-4 py-3">
                            <span class="rounded-full px-2 py-0.5 text-xs font-semibold
                                {{ $a->metode_bayar === 'tunai' ? 'bg-green-100 text-green-700' : 'bg-blue-100 text-blue-700' }}">
                                {{ ucfirst($a->metode_bayar) }}
                            </span>
                        </td>
                        <td class="px-4 py-3 text-center">
                            <span class="rounded-full px-2 py-0.5 text-xs font-semibold
                                {{ $a->status === 'selesai' ? 'bg-green-100 text-green-700' : ($a->status === 'dibatalkan' ? 'bg-red-100 text-red-700' : 'bg-yellow-100 text-yellow-700') }}">
                                {{ ucfirst($a->status) }}
                            </span>
                        </td>
                        <td class="px-4 py-3">
                            <div class="flex items-center justify-center gap-1">
                                <a href="{{ route('transaksi.show', $a->id_transaksi) }}"
                                    class="flex items-center gap-1 rounded bg-orange-500 px-2.5 py-1.5 text-xs font-semibold text-white hover:bg-orange-600"
                                    title="Lihat & Cetak Struk">
                                    <svg class="h-3 w-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/>
                                    </svg>
                                    Struk
                                </a>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="9" class="px-4 py-12 text-center text-gray-400">
                            <svg class="mx-auto mb-3 h-10 w-10 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                    d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                            </svg>
                            Tidak ada aktivitas pada tanggal ini.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
