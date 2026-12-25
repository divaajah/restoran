@extends('layouts.app')
@section('title', 'Produksi Item')
@section('page-title', 'Produksi Item')
@section('content')
@include('gudang.partials.toolbar', ['title' => 'Produksi Item', 'indexRoute' => 'gudang.produksi.index', 'createRoute' => 'gudang.produksi.create', 'createLabel' => 'Tambah Produksi', 'units' => $units])
<div class="overflow-hidden rounded-xl bg-white shadow-sm">
    <table class="min-w-full divide-y text-sm">
        <thead class="bg-gray-50"><tr>
            <th class="px-4 py-3 text-left">Tanggal</th><th class="px-4 py-3 text-left">Nomor</th><th class="px-4 py-3 text-left">Kategori</th><th class="px-4 py-3 text-left">Shift</th><th class="px-4 py-3 text-left">Keterangan</th><th class="px-4 py-3 text-center">Aksi</th>
        </tr></thead>
        <tbody class="divide-y">
            @forelse ($items as $row)
                <tr><td class="px-4 py-3">{{ $row->tanggal->format('Y-m-d') }}</td><td class="px-4 py-3 font-medium">{{ $row->nomor }}</td>
                    <td class="px-4 py-3">{{ $row->kategori?->nama_kategori ?? '-' }}</td><td class="px-4 py-3 capitalize">{{ $row->shift }}</td><td class="px-4 py-3">{{ $row->keterangan ?? '-' }}</td>
                    <td class="px-4 py-3 text-center">
                        <div class="flex items-center justify-center gap-2">
                            <a href="{{ route('gudang.produksi.edit', $row->id_produksi) }}" class="text-sm font-medium text-blue-600 hover:text-blue-800">Edit</a>
                            <form id="delete-produksi-{{ $row->id_produksi }}" method="POST" action="{{ route('gudang.produksi.destroy', $row->id_produksi) }}" class="inline">
                                @csrf
                                @method('DELETE')
                                <button type="button" onclick="confirmDeleteProduksi('delete-produksi-{{ $row->id_produksi }}')" class="text-sm font-medium text-red-600 hover:text-red-800">Hapus</button>
                            </form>
                        </div>
                    </td>
                </tr>
            @empty
                <tr><td colspan="6" class="py-8 text-center text-gray-400">Belum ada data.</td></tr>
            @endforelse
        </tbody>
    </table>
    @if ($items->hasPages())<div class="border-t px-4 py-3">{{ $items->links() }}</div>@endif
</div>
</div>
@endsection

@push('scripts')
<script>
    function confirmDeleteProduksi(formId) {
        Swal.fire({
            title: 'Hapus data produksi?',
            text: 'Data yang dihapus akan otomatis mengembalikan stok barang yang sebelumnya dikeluarkan.',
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
