@extends('layouts.app')
@section('title', $title)
@section('page-title', $title)
@section('content')
<div class="rounded-xl bg-white p-4 shadow-sm">
    <form method="POST" action="{{ route($storeRoute) }}" class="space-y-4">@csrf
        <div class="grid gap-4 sm:grid-cols-2">
            <div><label class="text-sm font-medium">Tanggal</label><input type="date" name="tanggal" value="{{ today()->format('Y-m-d') }}" required class="mt-1 w-full rounded-lg border px-3 py-2 text-sm"></div>
            <div><label class="text-sm font-medium">Outlet</label><select name="id_unit" class="mt-1 w-full rounded-lg border px-3 py-2 text-sm"><option value="">—</option>@foreach($units as $u)<option value="{{ $u->id_unit }}">{{ $u->nama_unit }}</option>@endforeach</select></div>
        </div>
        <input type="text" name="keterangan" placeholder="Keterangan" class="w-full rounded-lg border px-3 py-2 text-sm">
        <div class="max-h-96 overflow-y-auto rounded border">
            <table class="min-w-full text-sm">
                <thead class="sticky top-0 bg-gray-50"><tr><th class="px-3 py-2 text-left">Item</th><th class="px-3 py-2 text-right">Sistem</th><th class="px-3 py-2 text-right">Fisik (*)</th></tr></thead>
                <tbody>
                    @if ($tipe === 'bahan')
                        @foreach ($lines as $i => $stok)
                            <tr class="border-t">
                                <td class="px-3 py-2">{{ $stok->bahan?->nama_item }}<input type="hidden" name="lines[{{ $i }}][id_bahan]" value="{{ $stok->id_bahan }}"></td>
                                <td class="px-3 py-2 text-right text-gray-500">{{ number_format($stok->qty_stok, 2) }}</td>
                                <td class="px-3 py-2"><input type="number" step="0.001" name="lines[{{ $i }}][qty_fisik]" value="{{ $stok->qty_stok }}" required class="w-28 rounded border px-2 py-1 text-right"></td>
                            </tr>
                        @endforeach
                    @else
                        @foreach ($lines as $i => $menu)
                            <tr class="border-t">
                                <td class="px-3 py-2">{{ $menu->nama_menu }}<input type="hidden" name="lines[{{ $i }}][id_menu]" value="{{ $menu->id_menu }}"><input type="hidden" name="lines[{{ $i }}][qty_sistem]" value="0"></td>
                                <td class="px-3 py-2 text-right">0</td>
                                <td class="px-3 py-2"><input type="number" step="0.001" name="lines[{{ $i }}][qty_fisik]" value="0" required class="w-28 rounded border px-2 py-1 text-right"></td>
                            </tr>
                        @endforeach
                    @endif
                </tbody>
            </table>
        </div>
        <p class="text-xs text-gray-500">Opname bahan menyesuaikan stok ke qty fisik (menghindari selisih kalkulasi).</p>
        <div class="flex gap-2"><a href="{{ url()->previous() }}" class="rounded-lg border px-4 py-2 text-sm">Batal</a><button class="rounded-lg bg-[#1565c0] px-6 py-2 text-sm font-semibold text-white">Simpan Opname</button></div>
    </form>
</div>
@endsection
