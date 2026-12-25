@extends('layouts.app')
@section('title', $permintaan ? 'Edit Permintaan' : 'Tambah Permintaan')
@section('page-title', 'Permintaan Bahan Baku')
@section('content')
@if ($bahans->count() <= 1)
    <div class="mb-4 rounded-lg border border-amber-200 bg-amber-50 px-4 py-3 text-sm text-amber-900">
        Daftar bahan masih sedikit. Tambah item baru di
        <a href="{{ route('master.bahan-baku.index') }}" class="font-semibold underline">Gudang → Bahan Baku</a>
        (butuh kategori? buat di <a href="{{ route('kategori.index') }}" class="font-semibold underline">Kategori Bahan</a>, pilih fungsi <em>Bahan</em>).
    </div>
@endif
<div class="mb-4 text-sm text-slate-600">Tersedia {{ $bahans->count() }} bahan aktif untuk dipilih.</div>
@php
    $rows = $permintaan
        ? $permintaan->details->map(fn($d) => ['id_bahan' => $d->id_bahan, 'qty_diminta' => (float) $d->qty_diminta])->toArray()
        : [['id_bahan' => '', 'qty_diminta' => 1]];
@endphp
<div class="rounded-xl bg-white p-4 shadow-sm sm:p-6" x-data="{ rows: @json($rows) }">
    <form method="POST" action="{{ $permintaan ? route('gudang.permintaan.update', $permintaan->id_permintaan) : route('gudang.permintaan.store') }}" class="space-y-4">
        @csrf
        @if($permintaan) @method('PUT') @endif
        <div class="grid gap-4 sm:grid-cols-2">
            <div><label class="mb-1 block text-sm font-medium">Tanggal</label><input type="date" name="tanggal" value="{{ $permintaan ? $permintaan->tanggal->format('Y-m-d') : today()->format('Y-m-d') }}" required class="w-full rounded-lg border px-3 py-2 text-sm"></div>
            <div><label class="mb-1 block text-sm font-medium">Outlet (*)</label>
                <select name="id_unit" required class="w-full rounded-lg border px-3 py-2 text-sm">
                    <option value="">Pilih Outlet</option>
                    @foreach ($units as $u)<option value="{{ $u->id_unit }}" {{ ($permintaan?->id_unit == $u->id_unit) ? 'selected' : '' }}>{{ $u->nama_unit }}</option>@endforeach
                </select>
            </div>
            <div><label class="mb-1 block text-sm font-medium">Factory</label><input type="text" name="factory" value="{{ $permintaan->factory ?? '' }}" class="w-full rounded-lg border px-3 py-2 text-sm"></div>
            <div><label class="mb-1 block text-sm font-medium">Keterangan</label><input type="text" name="keterangan" value="{{ $permintaan->keterangan ?? '' }}" class="w-full rounded-lg border px-3 py-2 text-sm"></div>
        </div>
        @foreach ($rows as $i => $row)
            <div class="flex flex-wrap gap-2 rounded border p-3">
                <select name="items[{{ $i }}][id_bahan]" x-model="rows[{{ $i }}].id_bahan" required class="min-w-[200px] flex-1 rounded border px-2 py-2 text-sm">
                    <option value="">— Bahan —</option>
                    @foreach ($bahans as $b)
                        <option value="{{ $b->id_bahan }}" {{ $row['id_bahan'] == $b->id_bahan ? 'selected' : '' }}>{{ $b->nama_item }}</option>
                    @endforeach
                </select>
                <input type="number" step="0.001" name="items[{{ $i }}][qty_diminta]" x-model="rows[{{ $i }}].qty_diminta" value="{{ $row['qty_diminta'] }}" class="w-28 rounded border px-2 py-2 text-sm" placeholder="Qty">
            </div>
        @endforeach
        <div class="flex gap-2"><a href="{{ route('gudang.permintaan.index') }}" class="rounded-lg border px-4 py-2 text-sm">Batal</a>
        <button type="submit" class="rounded-lg bg-[#1565c0] px-6 py-2 text-sm font-semibold text-white">Simpan</button></div>
    </form>
</div>
@endsection
