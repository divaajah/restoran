@extends('layouts.app')
@section('title', 'Stock Item')
@section('page-title', 'Stock Item')

@section('content')
<div class="overflow-hidden rounded-xl bg-white shadow-sm">
    <div class="flex flex-wrap items-center gap-2 border-b p-4">
        <form method="GET" class="flex flex-1 flex-wrap items-center gap-2">
            <input type="text" name="q" value="{{ request('q') }}" placeholder="Search" class="rounded-lg border px-3 py-2 text-sm">
            <select name="unit" class="rounded-lg border px-3 py-2 text-sm">
                <option value="">Semua Outlet</option>
                @foreach ($units as $u)<option value="{{ $u->id_unit }}" @selected(request('unit') == $u->id_unit)>{{ $u->nama_unit }}</option>@endforeach
            </select>
            <select name="kategori" class="rounded-lg border px-3 py-2 text-sm">
                <option value="">Semua Kategori</option>
                @foreach ($kategoris as $k)<option value="{{ $k->id_kategori }}" @selected(request('kategori') == $k->id_kategori)>{{ $k->nama_kategori }}</option>@endforeach
            </select>
            <button type="submit" class="flex h-9 w-9 items-center justify-center rounded-lg bg-[#1e88e5] text-white">🔍</button>
        </form>
    </div>
    <div class="overflow-x-auto">
        <table class="min-w-full text-sm">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-3 py-2 text-left">Kategori</th><th class="px-3 py-2 text-left">Item</th><th class="px-3 py-2 text-right">Limit</th>
                    <th class="px-3 py-2 text-right">Last</th><th class="px-3 py-2 text-right">In</th><th class="px-3 py-2 text-right">Out</th>
                    <th class="px-3 py-2 text-right">Waste</th><th class="px-3 py-2 text-right">Stock</th><th class="px-3 py-2 text-left">Satuan</th>
                </tr>
            </thead>
            <tbody class="divide-y">
                @forelse ($items as $item)
                    <tr class="hover:bg-gray-50">
                        <td class="px-3 py-2">{{ $item->kategori?->nama_kategori ?? '-' }}</td>
                        <td class="px-3 py-2 font-medium">{{ $item->nama_item }}</td>
                        <td class="px-3 py-2 text-right">{{ number_format($item->limit_qty, 0) }}</td>
                        <td class="px-3 py-2 text-right">{{ number_format($item->last_qty, 0) }}</td>
                        <td class="px-3 py-2 text-right">{{ number_format($item->in_qty, 0) }}</td>
                        <td class="px-3 py-2 text-right">{{ number_format($item->out_qty, 0) }}</td>
                        <td class="px-3 py-2 text-right">{{ number_format($item->waste_qty, 0) }}</td>
                        <td class="px-3 py-2 text-right font-semibold">{{ number_format($item->stock_qty, 0) }}</td>
                        <td class="px-3 py-2">{{ $item->satuan }}</td>
                    </tr>
                @empty
                    <tr><td colspan="9" class="px-4 py-8 text-center text-gray-400">Belum ada data stock.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if ($items->hasPages())<div class="border-t px-4 py-3">{{ $items->links() }}</div>@endif
</div>
@endsection
