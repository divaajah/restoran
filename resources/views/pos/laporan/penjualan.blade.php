@extends('layouts.app')

@section('title', 'Laporan Penjualan POS')
@section('page-title', 'Laporan Penjualan')

@section('content')
    <div class="mb-6 flex flex-col gap-4 lg:flex-row lg:items-end lg:justify-between">
        <form method="GET" action="{{ route('pos.laporan.penjualan') }}" class="flex flex-wrap items-end gap-3">
            <div>
                <label for="tanggal_mulai" class="mb-1 block text-xs font-medium text-gray-600">Tanggal Mulai</label>
                <input type="date" name="tanggal_mulai" id="tanggal_mulai"
                    value="{{ request('tanggal_mulai', $tanggalMulai->format('Y-m-d')) }}"
                    class="rounded-lg border border-gray-300 px-3 py-2 text-sm">
            </div>
            <div>
                <label for="tanggal_selesai" class="mb-1 block text-xs font-medium text-gray-600">Tanggal Selesai</label>
                <input type="date" name="tanggal_selesai" id="tanggal_selesai"
                    value="{{ request('tanggal_selesai', $tanggalSelesai->format('Y-m-d')) }}"
                    class="rounded-lg border border-gray-300 px-3 py-2 text-sm">
            </div>
            <button type="submit" class="rounded-lg bg-orange-500 px-4 py-2 text-sm font-medium text-white hover:bg-orange-600">Tampilkan</button>
        </form>

        <a href="{{ route('pos.laporan.penjualan.export', request()->only(['tanggal_mulai', 'tanggal_selesai'])) }}"
            class="inline-flex items-center justify-center rounded-lg bg-orange-500 px-4 py-2 text-sm font-semibold text-white hover:bg-orange-600">
            Export PDF
        </a>
    </div>

    <div class="mb-6 grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-4">
        <div class="rounded-xl border-l-4 border-orange-500 bg-white p-5 shadow-sm">
            <p class="text-sm text-gray-500">Total Transaksi</p>
            <p class="mt-2 text-2xl font-bold text-gray-900">{{ number_format($summary['total_transaksi'], 0, ',', '.') }}</p>
        </div>
        <div class="rounded-xl border-l-4 border-orange-500 bg-white p-5 shadow-sm">
            <p class="text-sm text-gray-500">Total Pendapatan</p>
            <p class="mt-2 text-2xl font-bold text-orange-600">Rp {{ number_format($summary['total_pendapatan'], 0, ',', '.') }}</p>
        </div>
        <div class="rounded-xl border-l-4 border-orange-500 bg-white p-5 shadow-sm">
            <p class="text-sm text-gray-500">Rata-rata per Transaksi</p>
            <p class="mt-2 text-2xl font-bold text-gray-900">Rp {{ number_format($summary['rata_rata_transaksi'], 0, ',', '.') }}</p>
        </div>
        <div class="rounded-xl border-l-4 border-orange-500 bg-white p-5 shadow-sm">
            <p class="text-sm text-gray-500">Total Item Terjual</p>
            <p class="mt-2 text-2xl font-bold text-gray-900">{{ number_format($summary['total_item_terjual'], 0, ',', '.') }}</p>
        </div>
    </div>

    <div class="mb-6 grid grid-cols-1 gap-6 lg:grid-cols-2">
        <div class="rounded-xl bg-white p-6 shadow-sm">
            <h2 class="mb-4 text-lg font-semibold text-gray-800">Penjualan per Hari</h2>
            <div id="chartByDate"></div>
        </div>
        <div class="rounded-xl bg-white p-6 shadow-sm">
            <h2 class="mb-4 text-lg font-semibold text-gray-800">Metode Pembayaran</h2>
            <div id="chartByPayment"></div>
        </div>
    </div>

    <div class="rounded-xl bg-white p-6 shadow-sm">
        <h2 class="mb-4 text-lg font-semibold text-gray-800">Top 10 Menu Terlaris</h2>
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200 text-sm">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-4 py-3 text-left font-medium text-gray-600">#</th>
                        <th class="px-4 py-3 text-left font-medium text-gray-600">Menu</th>
                        <th class="px-4 py-3 text-left font-medium text-gray-600">Kategori</th>
                        <th class="px-4 py-3 text-center font-medium text-gray-600">Terjual</th>
                        <th class="px-4 py-3 text-right font-medium text-gray-600">Pendapatan</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse ($topMenus as $index => $menu)
                        <tr>
                            <td class="px-4 py-3 text-gray-500">{{ $index + 1 }}</td>
                            <td class="px-4 py-3 font-medium text-gray-900">{{ $menu->nama_menu }}</td>
                            <td class="px-4 py-3 text-gray-600">{{ $menu->nama_kategori }}</td>
                            <td class="px-4 py-3 text-center">{{ number_format($menu->total_terjual, 0, ',', '.') }}</td>
                            <td class="px-4 py-3 text-right font-medium text-orange-600">Rp {{ number_format($menu->total_pendapatan, 0, ',', '.') }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-4 py-8 text-center text-gray-400">Tidak ada data penjualan pada periode ini.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const dateLabels = @json($chartByDate['labels']);
        const dateData = @json($chartByDate['data']);

        if (dateLabels.length > 0) {
            new ApexCharts(document.querySelector('#chartByDate'), {
                chart: { type: 'bar', height: 300, toolbar: { show: false } },
                series: [{ name: 'Penjualan', data: dateData }],
                xaxis: { categories: dateLabels },
                colors: ['#f97316'],
                plotOptions: { bar: { borderRadius: 4 } },
                yaxis: {
                    labels: {
                        formatter: (val) => 'Rp ' + new Intl.NumberFormat('id-ID').format(val)
                    }
                },
                tooltip: {
                    y: { formatter: (val) => 'Rp ' + new Intl.NumberFormat('id-ID').format(val) }
                }
            }).render();
        } else {
            document.querySelector('#chartByDate').innerHTML = '<p class="text-center text-sm text-gray-400 py-12">Tidak ada data.</p>';
        }

        const payLabels = @json($chartByPayment['labels']);
        const payData = @json($chartByPayment['data']);

        if (payLabels.length > 0) {
            new ApexCharts(document.querySelector('#chartByPayment'), {
                chart: { type: 'donut', height: 300 },
                series: payData,
                labels: payLabels,
                colors: ['#f97316', '#fb923c', '#fdba74', '#fed7aa', '#ffedd5'],
                legend: { position: 'bottom' }
            }).render();
        } else {
            document.querySelector('#chartByPayment').innerHTML = '<p class="text-center text-sm text-gray-400 py-12">Tidak ada data.</p>';
        }
    });
</script>
@endpush
