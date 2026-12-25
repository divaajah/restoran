@extends('layouts.app')

@section('title', 'Daftar Transaksi')
@section('page-title', 'Daftar Transaksi')

@section('content')
    <div class="mb-6 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <form method="GET" action="{{ route('transaksi.index') }}" class="flex flex-wrap items-center gap-3">
            <div>
                <input type="text" name="search" id="search" value="{{ request('search') }}"
                    placeholder="Cari transaksi..."
                    class="rounded-lg border border-gray-300 px-3 py-2 text-sm" style="width: 250px;">
            </div>
            <button type="submit" class="rounded-lg bg-orange-500 px-4 py-2 text-sm font-medium text-white hover:bg-orange-600">Cari</button>
            <a href="{{ route('transaksi.export', request()->query()) }}" class="rounded-lg bg-blue-600 px-4 py-2 text-sm font-medium text-white hover:bg-blue-700">
                Export PDF
            </a>
        </form>
    </div>

    <div class="overflow-hidden rounded-xl bg-white shadow-sm">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200 text-sm">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-4 py-3 text-left font-medium text-gray-600">Kode</th>
                        <th class="px-4 py-3 text-left font-medium text-gray-600">Kasir</th>
                        <th class="px-4 py-3 text-left font-medium text-gray-600">Tanggal</th>
                        <th class="px-4 py-3 text-right font-medium text-gray-600">Total Bayar</th>
                        <th class="px-4 py-3 text-left font-medium text-gray-600">Metode</th>
                        <th class="px-4 py-3 text-left font-medium text-gray-600">Status</th>
                        <th class="px-4 py-3 text-center font-medium text-gray-600">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse ($transaksis as $trx)
                        <tr>
                            <td class="px-4 py-3 font-mono text-gray-800">{{ $trx->kode_transaksi }}</td>
                            <td class="px-4 py-3 text-gray-600">{{ $trx->user?->nama ?? '-' }}</td>
                            <td class="px-4 py-3 text-gray-600">{{ $trx->tanggal_transaksi->format('d/m/Y H:i') }}</td>
                            <td class="px-4 py-3 text-right font-medium text-orange-600">Rp {{ number_format($trx->total_bayar, 0, ',', '.') }}</td>
                            <td class="px-4 py-3 capitalize text-gray-600">{{ $trx->metode_bayar }}</td>
                            <td class="px-4 py-3">
                                @php
                                    $badge = match ($trx->status) {
                                        'selesai' => 'bg-green-100 text-green-700',
                                        'pending' => 'bg-yellow-100 text-yellow-700',
                                        'dibatalkan' => 'bg-red-100 text-red-700',
                                        default => 'bg-gray-100 text-gray-600',
                                    };
                                @endphp
                                <span class="rounded-full px-2 py-1 text-xs font-medium {{ $badge }}">{{ ucfirst($trx->status) }}</span>
                            </td>
                            <td class="px-4 py-3 text-center">
                                <div class="flex items-center justify-center gap-2">
                                    <a href="{{ route('transaksi.show', $trx->id_transaksi) }}" class="text-sm font-medium text-blue-600 hover:text-blue-800">Lihat</a>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-4 py-8 text-center text-gray-400">Belum ada transaksi.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if ($transaksis->hasPages())
            <div class="border-t border-gray-100 px-4 py-3">
                {{ $transaksis->links() }}
            </div>
        @endif
    </div>
@endsection

