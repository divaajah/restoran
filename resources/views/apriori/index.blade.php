@extends('layouts.app')

@section('title', 'Analisis Apriori')
@section('page-title', 'Analisis Apriori')

@section('content')
    <div class="mb-8 rounded-xl bg-white p-6 shadow-sm" x-data="{ loading: false, minSupport: {{ old('min_support', 20) }}, minConfidence: {{ old('min_confidence', 50) }} }">
        <h2 class="mb-2 text-lg font-semibold text-gray-800">Parameter Analisis</h2>
        <p class="mb-4 text-sm text-gray-500">
            Analisis membutuhkan minimal <strong>5 transaksi selesai</strong> dalam periode yang dipilih.
            Menu terlaris dihitung dari frequent 1-itemset (support), rekomendasi paket dari association rules (confidence &amp; lift).
        </p>

        <form method="POST" action="{{ route('analisis.proses') }}" @submit="loading = true" class="space-y-5">
            @csrf

            <div class="grid grid-cols-1 gap-6 md:grid-cols-2">
                <div>
                    <label class="mb-2 flex justify-between text-sm font-medium text-gray-700">
                        <span>Minimum Support</span>
                        <span class="font-bold text-orange-600" x-text="minSupport + '%'"></span>
                    </label>
                    <input type="range" name="min_support" min="5" max="100" step="1" x-model.number="minSupport"
                        class="w-full accent-orange-500">
                    @error('min_support')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
                </div>

                <div>
                    <label class="mb-2 flex justify-between text-sm font-medium text-gray-700">
                        <span>Minimum Confidence</span>
                        <span class="font-bold text-orange-600" x-text="minConfidence + '%'"></span>
                    </label>
                    <input type="range" name="min_confidence" min="5" max="100" step="1" x-model.number="minConfidence"
                        class="w-full accent-orange-500">
                    @error('min_confidence')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
                </div>

                <div>
                    <label for="tanggal_mulai" class="mb-1 block text-sm font-medium text-gray-700">Tanggal Mulai</label>
                    <input type="date" name="tanggal_mulai" id="tanggal_mulai" value="{{ old('tanggal_mulai', '2024-01-01') }}" required
                        class="w-full rounded-lg border border-gray-300 px-4 py-2 text-sm">
                    @error('tanggal_mulai')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
                </div>

                <div>
                    <label for="tanggal_selesai" class="mb-1 block text-sm font-medium text-gray-700">Tanggal Selesai</label>
                    <input type="date" name="tanggal_selesai" id="tanggal_selesai" value="{{ old('tanggal_selesai', '2024-12-31') }}" required
                        class="w-full rounded-lg border border-gray-300 px-4 py-2 text-sm">
                    <p class="mt-1 text-xs text-gray-400">Pastikan periode sesuai data transaksi selesai di sistem.</p>
                    @error('tanggal_selesai')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
                </div>
            </div>

            <button type="submit" :disabled="loading"
                class="inline-flex items-center gap-2 rounded-lg bg-orange-500 px-6 py-2.5 text-sm font-semibold text-white hover:bg-orange-600 disabled:cursor-not-allowed disabled:opacity-60">
                <svg x-show="loading" class="h-4 w-4 animate-spin" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"></path>
                </svg>
                <span x-text="loading ? 'Memproses...' : 'Proses Analisis'"></span>
            </button>
        </form>
    </div>

    <div class="rounded-xl bg-white shadow-sm">
        <div class="border-b border-gray-100 px-6 py-4">
            <h2 class="text-lg font-semibold text-gray-800">Riwayat Analisis</h2>
        </div>
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200 text-sm">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-4 py-3 text-left font-medium text-gray-600">Tanggal</th>
                        <th class="px-4 py-3 text-left font-medium text-gray-600">Periode</th>
                        <th class="px-4 py-3 text-center font-medium text-gray-600">Support / Confidence</th>
                        <th class="px-4 py-3 text-center font-medium text-gray-600">Transaksi</th>
                        <th class="px-4 py-3 text-center font-medium text-gray-600">Rules</th>
                        <th class="px-4 py-3 text-left font-medium text-gray-600">Oleh</th>
                        <th class="px-4 py-3 text-center font-medium text-gray-600">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse ($riwayat as $item)
                        <tr>
                            <td class="px-4 py-3 text-gray-600">{{ $item->created_at?->format('d/m/Y H:i') }}</td>
                            <td class="px-4 py-3 text-gray-800">{{ $item->tanggal_mulai->format('d/m/Y') }} – {{ $item->tanggal_selesai->format('d/m/Y') }}</td>
                            <td class="px-4 py-3 text-center text-gray-700">{{ $item->min_support }}% / {{ $item->min_confidence }}%</td>
                            <td class="px-4 py-3 text-center">{{ $item->total_transaksi }}</td>
                            <td class="px-4 py-3 text-center font-medium text-orange-600">{{ $item->total_rules }}</td>
                            <td class="px-4 py-3 text-gray-600">{{ $item->user?->nama ?? '-' }}</td>
                            <td class="px-4 py-3 text-center">
                                <a href="{{ route('analisis.show', $item->id_hasil) }}" class="mr-2 text-blue-600 hover:text-blue-800">Lihat</a>
                                <a href="{{ route('analisis.export', $item->id_hasil) }}" class="text-orange-600 hover:text-orange-800">Export</a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-4 py-8 text-center text-gray-400">Belum ada riwayat analisis.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if ($riwayat->hasPages())
            <div class="border-t border-gray-100 px-4 py-3">{{ $riwayat->links() }}</div>
        @endif
    </div>
@endsection
