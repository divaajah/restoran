@extends('layouts.app')

@section('title', 'Stock Bahan Baku')
@section('page-title', 'Stock Bahan Baku')

@section('content')
    @include('gudang.partials.toolbar', [
        'title' => 'Stock Bahan Baku',
        'indexRoute' => 'gudang.stock-bahan.index',
        'exportRoute' => 'gudang.stock-bahan.export',
        'units' => $units,
        'showKategori' => true,
        'kategoris' => $kategoris,
    ])

    @if (!empty($lowStockCount) && $lowStockCount > 0)
        <div class="mb-4 rounded-xl border border-amber-200 bg-amber-50 px-4 py-3 text-sm text-amber-900">
            <strong>{{ $lowStockCount }} bahan</strong> stoknya menipis. Segera rencanakan pembelian untuk menghindari kekosongan.
        </div>
    @endif

    <div class="overflow-hidden rounded-xl bg-white shadow-sm">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200 text-xs sm:text-sm">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-3 py-2 text-left font-medium text-gray-600">No</th>
                        <th class="px-3 py-2 text-left font-medium text-gray-600">Kategori</th>
                        <th class="px-3 py-2 text-left font-medium text-gray-600">Item</th>
                        <th class="px-3 py-2 text-right font-medium text-gray-600">HPP</th>
                        <th class="px-3 py-2 text-right font-medium text-gray-600">Limit</th>
                        <th class="px-3 py-2 text-right font-medium text-gray-600">Last</th>
                        <th class="px-3 py-2 text-right font-medium text-gray-600">In</th>
                        <th class="px-3 py-2 text-right font-medium text-gray-600">Out</th>
                        <th class="px-3 py-2 text-right font-medium text-gray-600">Waste</th>
                        <th class="px-3 py-2 text-right font-medium text-gray-600">Stock</th>
                        <th class="px-3 py-2 text-left font-medium text-gray-600">Status</th>
                        <th class="px-3 py-2 text-left font-medium text-gray-600">Satuan</th>
                        <th class="px-3 py-2 text-right font-medium text-gray-600">Total HPP</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse ($items as $i => $stok)
                        <tr class="{{ $stok->isBelowLimit() ? 'bg-red-50' : 'hover:bg-gray-50' }}">
                            <td class="px-3 py-2 text-gray-500">{{ $i + 1 }}</td>
                            <td class="px-3 py-2">{{ $stok->bahan?->kategori?->nama_kategori ?? '-' }}</td>
                            <td class="px-3 py-2 font-medium">{{ $stok->bahan?->nama_item }}</td>
                            <td class="px-3 py-2 text-right">{{ number_format($stok->hpp, 0, ',', '.') }}</td>
                            <td class="px-3 py-2 text-right">{{ number_format($stok->limit_stok, 0, ',', '.') }}</td>
                            <td class="px-3 py-2 text-right">{{ number_format($stok->stok_last, 0, ',', '.') }}</td>
                            <td class="px-3 py-2 text-right text-green-700">{{ number_format($stok->qty_masuk, 0, ',', '.') }}</td>
                            <td class="px-3 py-2 text-right text-orange-700">{{ number_format($stok->qty_keluar, 0, ',', '.') }}</td>
                            <td class="px-3 py-2 text-right text-red-600">{{ number_format($stok->qty_waste, 0, ',', '.') }}</td>
                            <td class="px-3 py-2 text-right font-semibold {{ $stok->isBelowLimit() ? 'text-red-700' : '' }}">{{ number_format($stok->qty_stok, 0, ',', '.') }}</td>
                            <td class="px-3 py-2">
                                @if ($stok->qty_stok <= 0)
                                    <span class="inline-flex items-center rounded-full bg-red-100 px-2 py-0.5 text-xs font-semibold text-red-700">Stok Habis</span>
                                @elseif ($stok->isBelowLimit())
                                    <span class="inline-flex items-center rounded-full bg-red-100 px-2 py-0.5 text-xs font-semibold text-red-700">Stok Tipis</span>
                                @else
                                    <span class="inline-flex items-center rounded-full bg-slate-100 px-2 py-0.5 text-xs font-medium text-slate-700">OK</span>
                                @endif
                            </td>
                            <td class="px-3 py-2">{{ $stok->bahan?->satuan }}</td>
                            <td class="px-3 py-2 text-right font-medium">{{ number_format($stok->total_hpp, 0, ',', '.') }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="12" class="px-4 py-8 text-center text-gray-400">Belum ada data stok. Tambah bahan baku di Master.</td></tr>
                    @endforelse
                </tbody>
                @if ($items->isNotEmpty())
                    <tfoot class="bg-gray-100 font-bold">
                        <tr>
                            <td colspan="11" class="px-3 py-2 text-right">TOTAL</td>
                            <td class="px-3 py-2 text-right">{{ number_format($totalHpp, 0, ',', '.') }}</td>
                        </tr>
                    </tfoot>
                @endif
            </table>
        </div>
    </div>
    <p class="mt-2 text-xs text-gray-500">Rumus stok: <strong>Stock = Last + In − Out − Waste</strong>. Baris merah = stok di bawah limit.</p>
@endsection
