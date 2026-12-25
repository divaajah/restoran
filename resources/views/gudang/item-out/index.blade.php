@extends('layouts.app')
@section('title', 'Item Out')
@section('page-title', 'Item Out')
@section('content')
@include('gudang.partials.toolbar', ['title' => 'Item Out', 'indexRoute' => 'gudang.item-out.index', 'createRoute' => 'gudang.item-out.create', 'createLabel' => 'Tambah Item Out', 'units' => $units])
<div class="overflow-hidden rounded-xl bg-white shadow-sm">
    <table class="min-w-full text-sm"><thead class="bg-gray-50"><tr>
        <th class="px-4 py-3 text-left">Outlet</th><th class="px-4 py-3 text-left">Tanggal</th><th class="px-4 py-3 text-left">Nomor</th><th class="px-4 py-3 text-left">Keterangan</th><th class="px-4 py-3 text-center">Aksi</th>
    </tr></thead><tbody class="divide-y">
        @forelse($items as $row)<tr>
            <td class="px-4 py-3">{{ $row->unit?->nama_unit ?? 'Gudang' }}</td><td class="px-4 py-3">{{ $row->tanggal->format('Y-m-d') }}</td><td class="px-4 py-3 font-medium">{{ $row->nomor }}</td><td class="px-4 py-3">{{ $row->keterangan ?? '-' }}</td>
            <td class="px-4 py-3 text-center">
                <div class="flex items-center justify-center gap-2">
                    <a href="{{ route('gudang.item-out.edit', $row->id_item_out) }}" class="text-sm font-medium text-blue-600 hover:text-blue-800">Edit</a>
                    <form id="delete-itemout-{{ $row->id_item_out }}" method="POST" action="{{ route('gudang.item-out.destroy', $row->id_item_out) }}" class="inline">
                        @csrf
                        @method('DELETE')
                        <button type="button" onclick="confirmDeleteItemOut('delete-itemout-{{ $row->id_item_out }}')" class="text-sm font-medium text-red-600 hover:text-red-800">Hapus</button>
                    </form>
                </div>
            </td>
        </tr>
        @empty<tr><td colspan="5" class="py-8 text-center text-gray-400">Belum ada data.</td></tr>@endforelse
    </tbody></table>
    @if($items->hasPages())<div class="border-t px-4 py-3">{{ $items->links() }}</div>@endif
</div>
</div>
@endsection

@push('scripts')
<script>
    function confirmDeleteItemOut(formId) {
        Swal.fire({
            title: 'Hapus data Item Out?',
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
