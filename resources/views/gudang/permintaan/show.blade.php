@extends('layouts.app')
@section('title', $permintaan->nomor)
@section('page-title', 'Detail Permintaan')
@section('content')
<div class="mb-4 rounded-xl bg-white p-4 shadow-sm">
    <p><strong>Nomor:</strong> {{ $permintaan->nomor }} | <strong>Outlet:</strong> {{ $permintaan->unit?->nama_unit }} | <strong>Status:</strong> {{ $permintaan->status }}</p>
    <p class="text-sm text-gray-600">{{ $permintaan->keterangan }}</p>
</div>
<div class="overflow-hidden rounded-xl bg-white shadow-sm">
    <table class="min-w-full text-sm">
        <thead class="bg-gray-50"><tr><th class="px-4 py-2 text-left">Bahan</th><th class="px-4 py-2 text-right">Diminta</th><th class="px-4 py-2 text-right">Disetujui</th></tr></thead>
        <tbody>
            @foreach ($permintaan->details as $d)
                <tr class="border-t"><td class="px-4 py-2">{{ $d->bahan?->nama_item }}</td>
                    <td class="px-4 py-2 text-right">{{ (float) $d->qty_diminta }}</td>
                    <td class="px-4 py-2 text-right">{{ (float) $d->qty_disetujui }}</td></tr>
            @endforeach
        </tbody>
    </table>
</div>
@if ($permintaan->status === 'pending')
<form method="POST" action="{{ route('gudang.permintaan.approve', $permintaan->id_permintaan) }}" class="mt-4 rounded-xl bg-white p-4 shadow-sm">
    @csrf
    <h3 class="mb-2 font-semibold">Setujui qty</h3>
    @foreach ($permintaan->details as $d)
        <input type="hidden" name="items[{{ $loop->index }}][id_detail]" value="{{ $d->id_detail }}">
        <div class="mb-2 flex items-center gap-2 text-sm">
            <span class="w-48">{{ $d->bahan?->nama_item }}</span>
            <input type="number" step="0.001" name="items[{{ $loop->index }}][qty_disetujui]" value="{{ (float) $d->qty_diminta }}" class="w-28 rounded border px-2 py-1">
        </div>
    @endforeach
    <button type="submit" class="mt-2 rounded-lg bg-[#1e88e5] px-4 py-2 text-sm text-white">Approve</button>
</form>
@endif
@if ($permintaan->status === 'approved')
<form method="POST" action="{{ route('gudang.permintaan.selesai', $permintaan->id_permintaan) }}" class="mt-4">@csrf
    <button type="submit" class="rounded-lg bg-green-600 px-4 py-2 text-sm text-white" onclick="return confirm('Kurangi stok gudang sesuai qty disetujui?')">Selesaikan & kurangi stok</button>
</form>
@endif
<a href="{{ route('gudang.permintaan.index') }}" class="mt-4 inline-block text-sm text-[#1565c0]">← Kembali</a>
@endsection
