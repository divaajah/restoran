@extends('layouts.app')

@section('title', 'Hasil Analisis Apriori')
@section('page-title', 'Hasil Analisis')

@section('content')
    <nav class="no-print mb-4 text-sm text-gray-500">
        <a href="{{ route('analisis.index') }}" class="text-orange-600 hover:text-orange-800">Analisis Apriori</a>
        <span class="mx-2">/</span>
        <span class="text-gray-700">Hasil Analisis #{{ $hasil->id_hasil }}</span>
    </nav>

    <div class="no-print mb-6 flex justify-end">
        <a href="{{ route('analisis.export', $hasil->id_hasil) }}"
            class="inline-flex items-center rounded-lg bg-orange-500 px-4 py-2 text-sm font-semibold text-white hover:bg-orange-600">
            Export PDF
        </a>
    </div>

    <div class="mb-6 grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-4">
        <div class="rounded-xl border-l-4 border-orange-500 bg-white p-5 shadow-sm">
            <p class="text-xs font-medium uppercase text-gray-500">Transaksi Dianalisis</p>
            <p class="mt-2 text-2xl font-bold text-gray-900">{{ $hasil->total_transaksi }}</p>
        </div>
        <div class="rounded-xl border-l-4 border-orange-500 bg-white p-5 shadow-sm">
            <p class="text-xs font-medium uppercase text-gray-500">Parameter</p>
            <p class="mt-2 text-lg font-bold text-orange-600">Support {{ $hasil->min_support }}%</p>
            <p class="text-sm text-gray-600">Confidence {{ $hasil->min_confidence }}%</p>
        </div>
        <div class="rounded-xl border-l-4 border-orange-500 bg-white p-5 shadow-sm">
            <p class="text-xs font-medium uppercase text-gray-500">Frequent Itemsets</p>
            <p class="mt-2 text-2xl font-bold text-gray-900">{{ $hasil->total_itemset }}</p>
        </div>
        <div class="rounded-xl border-l-4 border-orange-500 bg-white p-5 shadow-sm">
            <p class="text-xs font-medium uppercase text-gray-500">Association Rules</p>
            <p class="mt-2 text-2xl font-bold text-gray-900">{{ $hasil->total_rules }}</p>
        </div>
    </div>

    @if ($menuTerlaris->isNotEmpty())
        <div class="mb-6 rounded-xl bg-white p-6 shadow-sm">
            <h2 class="mb-1 text-lg font-semibold text-gray-800">Menu Terlaris (Frequent 1-Itemset)</h2>
            <p class="mb-4 text-xs text-gray-500">Menu yang paling sering muncul dalam transaksi selesai pada periode analisis.</p>
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200 text-sm">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-4 py-3 text-left font-medium text-gray-600">#</th>
                            <th class="px-4 py-3 text-left font-medium text-gray-600">Menu</th>
                            <th class="px-4 py-3 text-center font-medium text-gray-600">Frekuensi</th>
                            <th class="px-4 py-3 text-right font-medium text-gray-600">Support %</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @foreach ($menuTerlaris as $i => $item)
                            <tr class="{{ $i === 0 ? 'bg-orange-50' : '' }}">
                                <td class="px-4 py-3 text-gray-500">{{ $i + 1 }}</td>
                                <td class="px-4 py-3 font-medium text-gray-800">{{ $item->nama_itemset }}</td>
                                <td class="px-4 py-3 text-center">{{ $item->jumlah_muncul }}</td>
                                <td class="px-4 py-3 text-right font-semibold text-orange-600">{{ $item->support_persen }}%</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    @endif

    @if ($topRule)
        <div class="mb-6 rounded-xl border border-orange-200 bg-orange-50 p-5">
            <h3 class="mb-2 font-semibold text-orange-800">Rekomendasi Paket Menu</h3>
            <p class="text-sm text-orange-900">
                Pelanggan yang memesan
                <strong>{{ implode(', ', json_decode($topRule->antecedent, true)) }}</strong>
                cenderung juga memesan
                <strong>{{ implode(', ', json_decode($topRule->consequent, true)) }}</strong>
                (confidence <strong>{{ $topRule->confidence_persen }}%</strong>, lift <strong>{{ $topRule->lift_ratio }}</strong>).
            </p>
        </div>
    @endif

    <div class="mb-6 rounded-xl bg-white p-6 shadow-sm">
        <h2 class="mb-4 text-lg font-semibold text-gray-800">Frequent Itemsets</h2>
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200 text-sm">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-4 py-3 text-left font-medium text-gray-600">Level K</th>
                        <th class="px-4 py-3 text-left font-medium text-gray-600">Itemset</th>
                        <th class="px-4 py-3 text-center font-medium text-gray-600">Frekuensi</th>
                        <th class="px-4 py-3 text-right font-medium text-gray-600">Support %</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse ($hasil->frequentItemsets as $itemset)
                        <tr>
                            <td class="px-4 py-3">
                                <span class="rounded bg-orange-100 px-2 py-1 text-xs font-medium text-orange-700">L{{ $itemset->level_k }}</span>
                            </td>
                            <td class="px-4 py-3 text-gray-800">{{ $itemset->nama_itemset }}</td>
                            <td class="px-4 py-3 text-center text-gray-700">{{ $itemset->jumlah_muncul }}</td>
                            <td class="px-4 py-3 text-right font-medium text-orange-600">{{ $itemset->support_persen }}%</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="px-4 py-6 text-center text-gray-400">Tidak ada frequent itemset.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="rounded-xl bg-white p-6 shadow-sm">
        <h2 class="mb-4 text-lg font-semibold text-gray-800">Association Rules</h2>
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200 text-sm">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-4 py-3 text-left font-medium text-gray-600">IF (Antecedent)</th>
                        <th class="px-4 py-3 text-center font-medium text-gray-600"></th>
                        <th class="px-4 py-3 text-left font-medium text-gray-600">THEN (Consequent)</th>
                        <th class="px-4 py-3 text-right font-medium text-gray-600">Support %</th>
                        <th class="px-4 py-3 text-right font-medium text-gray-600">Confidence %</th>
                        <th class="px-4 py-3 text-center font-medium text-gray-600">Lift</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse ($hasil->associationRules as $rule)
                        @php
                            $lift = (float) $rule->lift_ratio;
                            $liftBadge = $lift > 1
                                ? 'bg-green-100 text-green-700'
                                : ($lift == 1 ? 'bg-yellow-100 text-yellow-700' : 'bg-red-100 text-red-700');
                        @endphp
                        <tr>
                            <td class="px-4 py-3 text-gray-800">{{ implode(', ', json_decode($rule->antecedent, true)) }}</td>
                            <td class="px-4 py-3 text-center text-orange-500 font-bold">→</td>
                            <td class="px-4 py-3 text-gray-800">{{ implode(', ', json_decode($rule->consequent, true)) }}</td>
                            <td class="px-4 py-3 text-right text-gray-700">{{ $rule->support_persen }}%</td>
                            <td class="px-4 py-3 text-right font-medium text-gray-900">{{ $rule->confidence_persen }}%</td>
                            <td class="px-4 py-3 text-center">
                                <span class="rounded-full px-2 py-1 text-xs font-semibold {{ $liftBadge }}">{{ $rule->lift_ratio }}</span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-4 py-6 text-center text-gray-400">Tidak ada association rules yang memenuhi threshold.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <p class="no-print mt-4 text-xs text-gray-400">
        Session: {{ $hasil->session_id ?? ('#'.$hasil->id_hasil) }}
        | Periode: {{ $hasil->tanggal_mulai->format('d/m/Y') }} – {{ $hasil->tanggal_selesai->format('d/m/Y') }}
        | Diproses: {{ $hasil->created_at?->format('d/m/Y H:i') }} oleh {{ $hasil->user?->nama }}
    </p>
@endsection
