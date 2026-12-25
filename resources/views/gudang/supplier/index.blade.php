@extends('layouts.app')
@section('title', 'Supplier')
@section('page-title', 'Supplier')
@section('content')
<div class="overflow-hidden rounded-xl bg-white shadow-sm" x-data="{ show: false, edit: null }">
    <div class="flex flex-col gap-3 border-b p-4 sm:flex-row sm:items-center sm:justify-between">
        <form method="GET" class="flex gap-2"><input type="text" name="q" value="{{ request('q') }}" placeholder="Search" class="rounded-lg border px-3 py-2 text-sm">
        <button class="rounded-lg bg-[#1565c0] px-3 py-2 text-sm text-white">Cari</button></form>
        <button type="button" @click="show=true; edit=null" class="rounded-lg bg-[#1565c0] px-4 py-2 text-sm font-semibold text-white">+ Supplier</button>
    </div>
    <table class="min-w-full text-sm"><thead class="bg-gray-50"><tr><th class="px-4 py-3 text-left">Nama</th><th class="px-4 py-3 text-left">Telpon</th><th class="px-4 py-3 text-left">Alamat</th><th class="px-4 py-3 text-center">Aksi</th></tr></thead>
        <tbody class="divide-y">@forelse($items as $s)<tr>
            <td class="px-4 py-3 font-medium">{{ $s->nama_supplier }}</td><td class="px-4 py-3">{{ $s->telpon ?? '-' }}</td><td class="px-4 py-3">{{ Str::limit($s->alamat, 40) }}</td>
            <td class="px-4 py-3 text-center">
                <div class="flex items-center justify-center gap-2">
                    <button type="button" @click="show=true; edit=@js($s->toArray())" class="text-[#1e88e5] text-xs">Edit</button>
                    <form method="POST" action="{{ route('gudang.supplier.destroy', $s->id_supplier) }}" class="inline" onsubmit="return confirm('Apakah Anda yakin ingin menghapus supplier ini?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="text-red-500 text-xs">Hapus</button>
                    </form>
                </div>
            </td>
        </tr>@empty<tr><td colspan="4" class="py-8 text-center text-gray-400">Belum ada supplier.</td></tr>@endforelse</tbody></table>
    @if($items->hasPages())<div class="border-t px-4 py-3">{{ $items->links() }}</div>@endif
    <div x-show="show" x-cloak class="fixed inset-0 z-50 flex items-center justify-center bg-black/40 p-4">
        <div class="w-full max-w-md rounded-xl bg-white p-6 shadow-xl" @click.outside="show=false">
            <h3 class="mb-4 font-semibold" x-text="edit ? 'Edit Supplier' : 'Tambah Supplier'"></h3>
            <form method="POST" class="space-y-3" x-bind:action="edit ? '{{ url('/gudang/supplier') }}/' + edit.id_supplier : '{{ route('gudang.supplier.store') }}'">
                @csrf
                <template x-if="edit"><input type="hidden" name="_method" value="PUT"></template>
                <input type="text" name="nama_supplier" placeholder="Nama" required class="w-full rounded border px-3 py-2 text-sm" x-bind:value="edit ? edit.nama_supplier : ''">
                <input type="text" name="telpon" placeholder="Telpon" class="w-full rounded border px-3 py-2 text-sm" x-bind:value="edit ? (edit.telpon || '') : ''">
                <input type="text" name="alamat" placeholder="Alamat" class="w-full rounded border px-3 py-2 text-sm" x-bind:value="edit ? (edit.alamat || '') : ''">
                <div class="flex justify-end gap-2"><button type="button" @click="show=false" class="rounded border px-4 py-2 text-sm">Batal</button><button class="rounded bg-[#1565c0] px-4 py-2 text-sm text-white">Simpan</button></div>
            </form>
        </div>
    </div>
</div>
@endsection
