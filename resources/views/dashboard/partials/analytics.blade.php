@php
    $isOutletUser = in_array($role, ['manajer', 'kasir'], true);
    $isManajer = $role === 'manajer';
    $trends = $trends ?? ['transaksi' => [], 'penjualan' => [], 'delta_transaksi' => null, 'delta_penjualan' => null, 'delta_penjualan_bulan' => null];

    $rupiahSingkat = function ($nilai) {
        $nilai = (float) $nilai;
        if ($nilai >= 1_000_000_000) {
            return 'Rp '.rtrim(rtrim(number_format($nilai / 1_000_000_000, 1, ',', '.'), '0'), ',').' M';
        }
        if ($nilai >= 1_000_000) {
            return 'Rp '.rtrim(rtrim(number_format($nilai / 1_000_000, 1, ',', '.'), '0'), ',').' jt';
        }
        return 'Rp '.number_format($nilai, 0, ',', '.');
    };

    // Kartu KPI: 4 kartu utama bergaya sparkline
    $cards = [
        [
            'label' => 'Penjualan Hari Ini',
            'value' => $rupiahSingkat($summary['total_penjualan_hari_ini']),
            'delta' => $trends['delta_penjualan'],
            'delta_note' => '',
            'icon' => 'money',
            'tone' => 'blue',
            'series' => $trends['penjualan'],
        ],
        [
            'label' => 'Transaksi Hari Ini',
            'value' => number_format($summary['total_transaksi_hari_ini'], 0, ',', '.'),
            'delta' => $trends['delta_transaksi'],
            'delta_note' => '',
            'icon' => 'receipt',
            'tone' => 'emerald',
            'series' => $trends['transaksi'],
        ],
        [
            'label' => 'Penjualan Bulan Ini',
            'value' => $rupiahSingkat($summary['total_penjualan_bulan_ini']),
            'delta' => $trends['delta_penjualan_bulan'],
            'delta_note' => '',
            'icon' => 'chart',
            'tone' => 'amber',
            'series' => $trends['penjualan'],
        ],
        [
            'label' => 'Menu Aktif',
            'value' => number_format($summary['total_menu_aktif'], 0, ',', '.'),
            'delta' => null,
            'delta_note' => $summary['total_menu_habis'].' menu habis',
            'icon' => 'menu',
            'tone' => 'rose',
            'series' => [],
        ],
    ];

    $tones = [
        'blue' => ['bg' => 'bg-brand-50', 'text' => 'text-brand-600', 'chart' => '#2563eb'],
        'emerald' => ['bg' => 'bg-emerald-50', 'text' => 'text-emerald-600', 'chart' => '#10b981'],
        'amber' => ['bg' => 'bg-amber-50', 'text' => 'text-amber-600', 'chart' => '#f59e0b'],
        'rose' => ['bg' => 'bg-rose-50', 'text' => 'text-rose-600', 'chart' => '#f43f5e'],
    ];

    $cardIcons = [
        'money' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 9v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>',
        'receipt' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M9 14h6m-6-4h6m-8 11l1.5-1.5L10 21l2-2 2 2 1.5-1.5L17 21V5a2 2 0 00-2-2H9a2 2 0 00-2 2v16z"/>',
        'chart' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"/>',
        'menu' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M3 6h18M3 12h18M3 18h12"/>',
    ];
@endphp

@if ($isOutletUser && $outletUnits->isNotEmpty())
    <div class="card mb-6 flex flex-wrap items-center gap-x-6 gap-y-3 px-5 py-4">
        <p class="text-xs font-bold uppercase tracking-wider text-slate-400">Unit Usaha / Outlet</p>
        <div class="flex flex-wrap gap-2">
            @foreach ($outletUnits as $unit)
                <span class="pill bg-brand-50 text-brand-700">
                    {{ $unit->nama_unit }}
                    @if ($unit->pivot?->jabatan)
                        <span class="font-normal text-brand-500">&middot; {{ $unit->pivot->jabatan }}</span>
                    @endif
                </span>
            @endforeach
        </div>
    </div>
@endif

{{-- Kartu KPI --}}
<div class="mb-6 grid grid-cols-1 gap-5 sm:grid-cols-2 xl:grid-cols-4">
    @foreach ($cards as $i => $card)
        @php
            $tone = $tones[$card['tone']];
            // Sparkline hanya ditampilkan bila ada data (agar tidak menyisakan ruang kosong).
            $hasSpark = ! empty($card['series']) && max($card['series']) > 0;
        @endphp
        <div class="card overflow-hidden transition hover:shadow-card-hover">
            <div class="px-5 pt-5 {{ $hasSpark ? '' : 'pb-5' }}">
                <div class="flex items-start justify-between">
                    <p class="text-sm font-medium text-slate-500">{{ $card['label'] }}</p>
                    <span class="flex h-9 w-9 items-center justify-center rounded-lg {{ $tone['bg'] }} {{ $tone['text'] }}">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">{!! $cardIcons[$card['icon']] !!}</svg>
                    </span>
                </div>

                <p class="mt-2.5 text-[26px] font-bold leading-tight tracking-tight text-slate-900">{{ $card['value'] }}</p>

                <div class="mt-1.5 flex items-center gap-1.5 text-xs">
                    @if (! is_null($card['delta']))
                        @php $naik = $card['delta'] >= 0; @endphp
                        <span class="inline-flex items-center gap-0.5 font-semibold {{ $naik ? 'text-emerald-600' : 'text-rose-600' }}">
                            <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5"
                                    d="{{ $naik ? 'M5 15l7-7 7 7' : 'M19 9l-7 7-7-7' }}"/>
                            </svg>
                            {{ number_format(abs($card['delta']), 1, ',', '.') }}%
                        </span>
                    @endif
                    <span class="text-slate-400">{{ $card['delta_note'] }}</span>
                </div>
            </div>

            @if ($hasSpark)
                <div class="mt-3 -mb-1" id="spark-{{ $i }}"
                    data-series="{{ json_encode(array_map('floatval', $card['series'])) }}"
                    data-color="{{ $tone['chart'] }}"></div>
            @endif
        </div>
    @endforeach
</div>

{{-- Grafik utama + panel samping --}}
<div class="mb-6 grid grid-cols-1 gap-5 xl:grid-cols-3">
    <div class="card card-pad xl:col-span-2">
        <div class="mb-1 flex items-start justify-between">
            <div>
                <h2 class="text-base font-semibold text-slate-900">Tren Penjualan</h2>
                <p class="mt-0.5 text-sm text-slate-500">Total penjualan harian selama 7 hari terakhir.</p>
            </div>
            <span class="pill bg-slate-100 text-slate-600">7 hari</span>
        </div>
        <div id="salesChart" class="-mx-2"></div>
    </div>

    <div class="card flex flex-col">
        <div class="flex items-center justify-between border-b border-slate-100 px-5 py-4">
            <div>
                <h2 class="text-base font-semibold text-slate-900">Aktivitas Terbaru</h2>
                <p class="mt-0.5 text-sm text-slate-500">5 transaksi terakhir.</p>
            </div>
            <a href="{{ route('transaksi.index') }}" class="btn-ghost !px-2.5 !py-1.5 text-xs">Lihat semua</a>
        </div>

        <ul class="divide-y divide-slate-100">
            @forelse ($recentTransactions as $trx)
                <li class="flex items-start gap-3 px-5 py-3.5">
                    <img src="{{ $trx->user?->foto_profil_url ?? 'https://ui-avatars.com/api/?name='.urlencode($trx->user?->nama ?? 'U').'&background=e2e8f0&color=475569' }}"
                        alt="" class="mt-0.5 h-9 w-9 flex-shrink-0 rounded-full object-cover">
                    <div class="min-w-0 flex-1">
                        <p class="text-sm text-slate-700">
                            <span class="font-semibold text-slate-900">{{ $trx->user?->nama ?? 'Sistem' }}</span>
                            @if ($trx->status === 'dibatalkan')
                                membatalkan
                            @elseif ($trx->status === 'pending')
                                membuka
                            @else
                                menyelesaikan
                            @endif
                            <a href="{{ route('transaksi.show', $trx->id_transaksi) }}" class="font-medium text-brand-600 hover:underline">{{ $trx->kode_transaksi }}</a>
                        </p>
                        <div class="mt-1 flex items-center gap-2">
                            <span class="text-xs font-semibold text-slate-700">Rp {{ number_format($trx->total_bayar, 0, ',', '.') }}</span>
                            <span class="text-xs text-slate-400">&middot; {{ $trx->tanggal_transaksi?->diffForHumans() }}</span>
                        </div>
                    </div>
                    <span @class([
                        'pill flex-shrink-0',
                        'bg-emerald-50 text-emerald-700' => $trx->status === 'selesai',
                        'bg-amber-50 text-amber-700' => $trx->status === 'pending',
                        'bg-rose-50 text-rose-700' => $trx->status === 'dibatalkan',
                    ])>{{ ucfirst($trx->status) }}</span>
                </li>
            @empty
                <li class="px-5 py-10 text-center text-sm text-slate-400">Belum ada transaksi.</li>
            @endforelse
        </ul>

        <div class="mt-auto grid grid-cols-2 divide-x divide-slate-100 border-t border-slate-100">
            <div class="px-5 py-3.5">
                <p class="text-xs text-slate-500">Transaksi pending</p>
                <p class="mt-0.5 text-lg font-bold text-amber-600">{{ number_format($summary['transaksi_pending'], 0, ',', '.') }}</p>
            </div>
            <div class="px-5 py-3.5">
                <p class="text-xs text-slate-500">Batal hari ini</p>
                <p class="mt-0.5 text-lg font-bold text-rose-600">{{ number_format($summary['transaksi_dibatalkan_hari_ini'], 0, ',', '.') }}</p>
            </div>
        </div>
    </div>
</div>

{{-- Menu terlaris + pintasan --}}
<div class="grid grid-cols-1 gap-5 xl:grid-cols-3">
    <div class="card xl:col-span-2">
        <div class="border-b border-slate-100 px-5 py-4">
            <h2 class="text-base font-semibold text-slate-900">Top 5 Menu Terlaris</h2>
            <p class="mt-0.5 text-sm text-slate-500">Berdasarkan jumlah item terjual.</p>
        </div>
        <div class="overflow-x-auto">
            <table class="min-w-full text-sm">
                <thead>
                    <tr class="border-b border-slate-100 bg-slate-50/70 text-xs uppercase tracking-wide text-slate-500">
                        <th class="px-5 py-3 text-left font-semibold">Menu</th>
                        <th class="px-5 py-3 text-right font-semibold">Terjual</th>
                        <th class="px-5 py-3 text-right font-semibold">Pendapatan</th>
                        <th class="w-32 px-5 py-3 text-left font-semibold">Porsi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @php $maxTerjual = collect($topMenus)->max('total_terjual') ?: 1; @endphp
                    @forelse ($topMenus as $menu)
                        <tr class="transition hover:bg-slate-50/60">
                            <td class="px-5 py-3.5 font-medium text-slate-800">{{ $menu['nama_menu'] }}</td>
                            <td class="px-5 py-3.5 text-right text-slate-600">{{ number_format($menu['total_terjual'], 0, ',', '.') }}</td>
                            <td class="px-5 py-3.5 text-right font-semibold text-slate-800">Rp {{ number_format($menu['total_pendapatan'], 0, ',', '.') }}</td>
                            <td class="px-5 py-3.5">
                                <div class="h-1.5 w-full overflow-hidden rounded-full bg-slate-100">
                                    <div class="h-full rounded-full bg-brand-500" style="width: {{ max(4, round($menu['total_terjual'] / $maxTerjual * 100)) }}%"></div>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="4" class="px-5 py-10 text-center text-slate-400">Belum ada data penjualan.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="space-y-5">
        @if ($isOutletUser)
            <a href="{{ route('pos.laporan.penjualan') }}" class="card card-pad flex items-center gap-4 transition hover:shadow-card-hover">
                <span class="flex h-11 w-11 flex-shrink-0 items-center justify-center rounded-lg bg-brand-50 text-brand-600">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M9 17v-2m3 2v-4m3 4v-6m2 5H7a2 2 0 01-2-2V7a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                </span>
                <span class="min-w-0">
                    <span class="block font-semibold text-slate-900">Laporan Penjualan</span>
                    <span class="block text-sm text-slate-500">Pantau penjualan POS &amp; export PDF</span>
                </span>
            </a>

            @if ($isManajer)
                <a href="{{ route('laporan.index') }}" class="card card-pad flex items-center gap-4 transition hover:shadow-card-hover">
                    <span class="flex h-11 w-11 flex-shrink-0 items-center justify-center rounded-lg bg-brand-50 text-brand-600">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M9 17v-2m3 2v-4m3 4v-6m2 5H7a2 2 0 01-2-2V7a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                    </span>
                    <span class="min-w-0">
                        <span class="block font-semibold text-slate-900">Laporan Outlet</span>
                        <span class="block text-sm text-slate-500">Pantau performa outlet &amp; export PDF</span>
                    </span>
                </a>

                <a href="{{ route('analisis.index') }}" class="card card-pad flex items-center gap-4 transition hover:shadow-card-hover">
                    <span class="flex h-11 w-11 flex-shrink-0 items-center justify-center rounded-lg bg-amber-50 text-amber-600">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M11 3.055A9.001 9.001 0 1020.945 13H11V3.055z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M20.488 9H15V3.512A9.025 9.025 0 0120.488 9z"/></svg>
                    </span>
                    <span class="min-w-0">
                        <span class="block font-semibold text-slate-900">Analisis Apriori</span>
                        <span class="block text-sm text-slate-500">Rekomendasi paket menu terlaris</span>
                    </span>
                </a>
            @endif
        @endif

        <a href="{{ route('pos.kasir') }}" class="card card-pad flex items-center gap-4 transition hover:shadow-card-hover">
            <span class="flex h-11 w-11 flex-shrink-0 items-center justify-center rounded-lg bg-emerald-50 text-emerald-600">
                <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
            </span>
            <span class="min-w-0">
                <span class="block font-semibold text-slate-900">Kasir POS</span>
                <span class="block text-sm text-slate-500">Mulai transaksi baru</span>
            </span>
        </a>
    </div>
</div>

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const rupiah = (val) => 'Rp ' + new Intl.NumberFormat('id-ID').format(Math.round(val));

        // Sparkline pada kartu KPI
        document.querySelectorAll('[id^="spark-"]').forEach(function (el) {
            const series = JSON.parse(el.dataset.series || '[]');
            const color = el.dataset.color || '#2563eb';

            new ApexCharts(el, {
                chart: { type: 'area', height: 64, sparkline: { enabled: true }, animations: { enabled: false } },
                series: [{ name: 'Nilai', data: series }],
                colors: [color],
                stroke: { curve: 'smooth', width: 2 },
                fill: {
                    type: 'gradient',
                    gradient: { shadeIntensity: 1, opacityFrom: 0.35, opacityTo: 0.02, stops: [0, 100] },
                },
                tooltip: {
                    fixed: { enabled: false },
                    x: { show: false },
                    y: { title: { formatter: () => '' }, formatter: (val) => rupiah(val) },
                    marker: { show: false },
                },
            }).render();
        });

        // Grafik tren penjualan 7 hari
        const main = document.querySelector('#salesChart');
        if (! main) return;

        new ApexCharts(main, {
            chart: { type: 'area', height: 320, toolbar: { show: false }, fontFamily: 'inherit' },
            series: [{ name: 'Penjualan', data: @json($chartData['data']) }],
            xaxis: {
                categories: @json($chartData['labels']),
                axisBorder: { show: false },
                axisTicks: { show: false },
                labels: { style: { colors: '#94a3b8', fontSize: '12px' } },
            },
            yaxis: {
                labels: {
                    style: { colors: '#94a3b8', fontSize: '12px' },
                    formatter: (val) => new Intl.NumberFormat('id-ID', { notation: 'compact', maximumFractionDigits: 1 }).format(val),
                },
            },
            colors: ['#2563eb'],
            stroke: { curve: 'smooth', width: 3 },
            fill: {
                type: 'gradient',
                gradient: { shadeIntensity: 1, opacityFrom: 0.28, opacityTo: 0.02, stops: [0, 100] },
            },
            markers: { size: 0, hover: { size: 6 } },
            dataLabels: { enabled: false },
            grid: { borderColor: '#eef2f7', strokeDashArray: 4, padding: { left: 8, right: 8 } },
            tooltip: { y: { formatter: (val) => rupiah(val) } },
        }).render();
    });
</script>
@endpush
