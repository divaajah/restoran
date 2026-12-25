@extends('layouts.app')

@section('title', 'Laporan Shift')
@section('page-title', 'Laporan Shift')

@section('content')
    <div class="mb-6">
        <form method="GET" action="{{ route('pos.laporan.shift') }}" class="flex flex-wrap items-end gap-3">
            <div>
                <label for="tanggal_mulai" class="mb-1 block text-xs font-medium text-gray-600">Tanggal Mulai</label>
                <input type="date" name="tanggal_mulai" id="tanggal_mulai"
                    value="{{ request('tanggal_mulai') }}"
                    class="rounded-lg border border-gray-300 px-3 py-2 text-sm">
            </div>
            <div>
                <label for="tanggal_selesai" class="mb-1 block text-xs font-medium text-gray-600">Tanggal Selesai</label>
                <input type="date" name="tanggal_selesai" id="tanggal_selesai"
                    value="{{ request('tanggal_selesai') }}"
                    class="rounded-lg border border-gray-300 px-3 py-2 text-sm">
            </div>
            <button type="submit" class="rounded-lg bg-orange-500 px-4 py-2 text-sm font-medium text-white hover:bg-orange-600">Filter</button>
            
            <a href="{{ route('pos.laporan.shift.export', request()->query()) }}" class="rounded-lg bg-blue-600 px-4 py-2 text-sm font-medium text-white hover:bg-blue-700">
                Export PDF
            </a>
        </form>
    </div>

    <div class="overflow-hidden rounded-xl bg-white shadow-sm">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200 text-sm">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-4 py-3 text-left font-medium text-gray-600">Kasir</th>
                        <th class="px-4 py-3 text-left font-medium text-gray-600">Unit</th>
                        <th class="px-4 py-3 text-left font-medium text-gray-600">Mulai</th>
                        <th class="px-4 py-3 text-left font-medium text-gray-600">Selesai</th>
                        <th class="px-4 py-3 text-right font-medium text-gray-600">Saldo Awal</th>
                        <th class="px-4 py-3 text-right font-medium text-gray-600">Penjualan</th>
                        <th class="px-4 py-3 text-right font-medium text-gray-600">Saldo Akhir</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse ($shifts as $shift)
                        <tr>
                            <td class="px-4 py-3 font-medium text-gray-800">{{ $shift->user?->nama ?? '-' }}</td>
                            <td class="px-4 py-3 text-gray-600">{{ $shift->unitUsaha?->nama_unit ?? '-' }}</td>
                            <td class="px-4 py-3 text-gray-600">{{ $shift->waktu_mulai?->format('d/m/Y H:i') }}</td>
                            <td class="px-4 py-3 text-gray-600">{{ $shift->waktu_selesai?->format('d/m/Y H:i') }}</td>
                            <td class="px-4 py-3 text-right text-gray-700">Rp {{ number_format($shift->saldo_awal, 0, ',', '.') }}</td>
                            <td class="px-4 py-3 text-right font-medium text-orange-600">Rp {{ number_format($shift->penjualan ?? 0, 0, ',', '.') }}</td>
                            <td class="px-4 py-3 text-right text-gray-700">Rp {{ number_format($shift->saldo_akhir ?? 0, 0, ',', '.') }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-4 py-8 text-center text-gray-400">Belum ada riwayat shift yang ditutup.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if ($shifts->hasPages())
            <div class="border-t border-gray-100 px-4 py-3">{{ $shifts->links() }}</div>
        @endif
    </div>
@endsection
