@extends('layouts.app')
@section('title', 'Pembelian Bahan Baku')
@section('page-title', 'Pembelian Bahan Baku')
@section('content')
@include('gudang.partials.toolbar', ['title' => 'Pembelian Bahan Baku', 'indexRoute' => 'gudang.pembelian.index', 'exportRoute' => 'gudang.pembelian.export', 'createRoute' => 'gudang.pembelian.create', 'createLabel' => 'Pembelian', 'units' => $units])
<div class="overflow-hidden rounded-xl bg-white shadow-sm">
    <table class="min-w-full text-sm"><thead class="bg-gray-50"><tr>
        <th class="px-4 py-3 text-left">Outlet</th><th class="px-4 py-3 text-left">Tanggal</th><th class="px-4 py-3 text-left">Nomor</th>
        <th class="px-4 py-3 text-right">Total</th><th class="px-4 py-3 text-left">Pembayaran</th><th class="px-4 py-3 text-left">Keterangan</th>
        <th class="px-4 py-3 text-center">Aksi</th>
    </tr></thead><tbody class="divide-y">
        @forelse($items as $row)<tr>
            <td class="px-4 py-3">{{ $row->unit?->nama_unit ?? '-' }}</td><td class="px-4 py-3">{{ $row->tanggal->format('Y-m-d') }}</td><td class="px-4 py-3 font-medium">{{ $row->nomor }}</td>
            <td class="px-4 py-3 text-right">{{ number_format($row->total, 0, ',', '.') }}</td><td class="px-4 py-3">{{ $row->pembayaran }}</td><td class="px-4 py-3">{{ $row->keterangan ?? '-' }}</td>
            <td class="px-4 py-3 text-center">
                <div class="flex items-center justify-center gap-2">
                    <a href="{{ route('gudang.pembelian.edit', $row->id_pembelian) }}" class="text-sm font-medium text-blue-600 hover:text-blue-800">Edit</a>
                    <form id="delete-pembelian-{{ $row->id_pembelian }}" method="POST" action="{{ route('gudang.pembelian.destroy', $row->id_pembelian) }}" class="inline">
                        @csrf
                        @method('DELETE')
                        <button type="button" onclick="confirmDeletePembelian('delete-pembelian-{{ $row->id_pembelian }}')" class="text-sm font-medium text-red-600 hover:text-red-800">Hapus</button>
                    </form>
                </div>
            </td>
        </tr>@empty<tr><td colspan="7" class="py-8 text-center text-gray-400">Belum ada data.</td></tr>@endforelse
    </tbody></table>
    @if($items->hasPages())<div class="border-t px-4 py-3">{{ $items->links() }}</div>@endif
</div>
</div>
@endsection

@push('scripts')
<script>
    function confirmDeletePembelian(formId) {
        Swal.fire({
            title: 'Hapus data pembelian?',
            text: 'Data yang dihapus akan otomatis mengurangi stok barang yang sebelumnya sudah ditambahkan.',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#6b7280',
            confirmButtonText: 'Ya, hapus',
            cancelButtonText: 'Batal'
        }).then((result) => {
            if (result.isConfirmed) {
                document.getElementById(formId).submit();
            }
        });
    }
</script>
@endpush
