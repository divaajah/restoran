@extends('layouts.app')
@section('title', isset($item) ? 'Edit Pembelian' : 'Tambah Pembelian')
@section('page-title', 'Pembelian Bahan Baku')
@section('content')
@php
    $isEdit = isset($item);
    $action = $isEdit ? route('gudang.pembelian.update', $item->id_pembelian) : route('gudang.pembelian.store');
    
    // Prepare rows for AlpineJS
    $initialRows = [];
    if ($isEdit) {
        foreach ($item->details as $d) {
            $initialRows[] = ['id_bahan' => $d->id_bahan, 'qty' => (float) $d->qty, 'harga_satuan' => (float) $d->harga_satuan];
        }
    } else {
        $initialRows = [['id_bahan' => '', 'qty' => 1, 'harga_satuan' => 0]];
    }
@endphp
<div class="rounded-xl bg-white p-4 shadow-sm" x-data="{ rows: @json($initialRows) }">
    <div class="mb-4 rounded-lg border border-slate-200 bg-slate-50 px-4 py-3 text-sm text-slate-700">
        Pilih barang dari daftar dropdown di bagian detail pembelian. Jika tidak ada row, refresh halaman atau cek apakah ada bahan baku aktif di menu <strong>Gudang → Bahan Baku</strong>.
    </div>
    <div class="mb-4 text-sm text-slate-600">Tersedia {{ $bahans->count() }} bahan aktif di dropdown.</div>
    <form method="POST" action="{{ $action }}" class="space-y-4">
        @csrf
        @if($isEdit) @method('PUT') @endif
        <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
            <div><label class="text-sm font-medium">Tanggal</label><input type="date" name="tanggal" value="{{ $isEdit ? $item->tanggal->format('Y-m-d') : today()->format('Y-m-d') }}" required class="mt-1 w-full rounded-lg border px-3 py-2 text-sm"></div>
            <div><label class="text-sm font-medium">Outlet</label><select name="id_unit" class="mt-1 w-full rounded-lg border px-3 py-2 text-sm"><option value="">—</option>@foreach($units as $u)<option value="{{ $u->id_unit }}" {{ ($isEdit && $item->id_unit == $u->id_unit) ? 'selected' : '' }}>{{ $u->nama_unit }}</option>@endforeach</select></div>
            <div><label class="text-sm font-medium">Supplier</label><select name="id_supplier" class="mt-1 w-full rounded-lg border px-3 py-2 text-sm"><option value="">—</option>@foreach($suppliers as $s)<option value="{{ $s->id_supplier }}" {{ ($isEdit && $item->id_supplier == $s->id_supplier) ? 'selected' : '' }}>{{ $s->nama_supplier }}</option>@endforeach</select></div>
            <div><label class="text-sm font-medium">Pembayaran</label><select name="pembayaran" class="mt-1 w-full rounded-lg border px-3 py-2 text-sm"><option {{ ($isEdit && $item->pembayaran == 'Tunai') ? 'selected' : '' }}>Tunai</option><option {{ ($isEdit && $item->pembayaran == 'Transfer') ? 'selected' : '' }}>Transfer</option><option {{ ($isEdit && $item->pembayaran == 'Kredit') ? 'selected' : '' }}>Kredit</option></select></div>
            <div><label class="text-sm font-medium">Diskon</label><input type="number" name="diskon" value="{{ $isEdit ? (float) $item->diskon : 0 }}" class="mt-1 w-full rounded-lg border px-3 py-2 text-sm"></div>
            <div><label class="text-sm font-medium">Biaya</label><input type="number" name="biaya" value="{{ $isEdit ? (float) $item->biaya : 0 }}" class="mt-1 w-full rounded-lg border px-3 py-2 text-sm"></div>
        </div>
        @foreach ($initialRows as $i => $row)
            <div class="grid gap-2 border-b py-2 sm:grid-cols-4">
                <select name="items[{{ $i }}][id_bahan]" x-model="rows[{{ $i }}].id_bahan" required class="rounded border px-2 py-2 text-sm sm:col-span-2">
                    <option value="">-- Pilih Bahan --</option>
                    @foreach($bahans as $b)
                        <option value="{{ $b->id_bahan }}" {{ $row['id_bahan'] == $b->id_bahan ? 'selected' : '' }}>{{ $b->nama_item }}</option>
                    @endforeach
                </select>
                <input type="number" step="0.001" name="items[{{ $i }}][qty]" x-model="rows[{{ $i }}].qty" value="{{ $row['qty'] }}" placeholder="Qty" class="rounded border px-2 py-2 text-sm">
                <input type="number" name="items[{{ $i }}][harga_satuan]" x-model="rows[{{ $i }}].harga_satuan" value="{{ $row['harga_satuan'] }}" placeholder="Harga" class="rounded border px-2 py-2 text-sm">
            </div>
        @endforeach
        <p class="text-xs text-gray-500 mt-2">Stok <strong>In</strong> dan HPP rata-rata otomatis terupdate setelah simpan.</p>
        <div class="flex gap-2"><a href="{{ route('gudang.pembelian.index') }}" class="rounded-lg border px-4 py-2 text-sm">Batal</a><button class="rounded-lg bg-[#1565c0] px-6 py-2 text-sm font-semibold text-white">Simpan</button></div>
    </form>
</div>
@endsection
