@extends('layouts.app')
@section('title', isset($item) ? 'Edit Item Out' : 'Tambah Item Out')
@section('page-title', 'Item Out')
@section('content')
@php
    $isEdit = isset($item);
    $action = $isEdit ? route('gudang.item-out.update', $item->id_item_out) : route('gudang.item-out.store');
    
    $initialRows = [];
    if ($isEdit) {
        foreach ($item->details as $d) {
            $initialRows[] = ['id_bahan' => $d->id_bahan, 'qty' => (float) $d->qty];
        }
    } else {
        $initialRows = [['id_bahan' => '', 'qty' => 1]];
    }
@endphp
<div class="rounded-xl bg-white p-4 shadow-sm">
    <form method="POST" action="{{ $action }}" class="space-y-4">
        @csrf
        @if($isEdit) @method('PUT') @endif
        <div class="grid gap-4 sm:grid-cols-2">
            <div><label class="text-sm font-medium">Tanggal</label><input type="date" name="tanggal" value="{{ $isEdit ? $item->tanggal->format('Y-m-d') : today()->format('Y-m-d') }}" required class="mt-1 w-full rounded-lg border px-3 py-2 text-sm"></div>
            <div><label class="text-sm font-medium">Outlet</label><select name="id_unit" class="mt-1 w-full rounded-lg border px-3 py-2 text-sm"><option value="">Gudang Pusat</option>@foreach($units as $u)<option value="{{ $u->id_unit }}" {{ ($isEdit && $item->id_unit == $u->id_unit) ? 'selected' : '' }}>{{ $u->nama_unit }}</option>@endforeach</select></div>
        </div>
        <div class="rounded-xl border border-gray-200 bg-gray-50 p-4">
            <div class="mb-3">
                <p class="text-sm font-semibold">Item Out dari Bahan Baku</p>
                <p class="text-xs text-gray-500">Pilih bahan baku yang akan dipotong stoknya saat disimpan.</p>
            </div>
            @foreach ($initialRows as $i => $row)
                <div class="flex gap-2 border-b py-2">
                    <select name="items[{{ $i }}][id_bahan]" required class="flex-1 rounded border px-2 py-2 text-sm">
                        <option value="">-- Pilih Bahan Baku --</option>
                        @foreach($bahans as $b)
                            <option value="{{ $b->id_bahan }}" {{ $row['id_bahan'] == $b->id_bahan ? 'selected' : '' }}>{{ $b->nama_item }}</option>
                        @endforeach
                    </select>
                    <input type="number" step="0.001" name="items[{{ $i }}][qty]" value="{{ $row['qty'] }}" class="w-28 rounded border px-2 py-2 text-sm">
                </div>
            @endforeach
        </div>
        <input type="text" name="keterangan" value="{{ $isEdit ? $item->keterangan : '' }}" placeholder="Keterangan" class="w-full rounded-lg border px-3 py-2 text-sm">
        <p class="text-xs text-gray-500 mt-2">Stok keluar akan otomatis dipotong setelah disimpan.</p>
        <div class="flex gap-2"><a href="{{ route('gudang.item-out.index') }}" class="rounded-lg border px-4 py-2 text-sm">Batal</a><button class="rounded-lg bg-[#1565c0] px-6 py-2 text-sm font-semibold text-white">Simpan</button></div>
    </form>
</div>
@endsection
