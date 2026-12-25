@extends('layouts.app')

@section('title', 'Kategori')
@section('page-title', 'Kategori')

@section('content')
    <div class="overflow-hidden rounded-xl bg-white shadow-sm" x-data="kategoriModal()">
        <div class="flex flex-col gap-4 border-b border-gray-100 p-4 sm:flex-row sm:items-center sm:justify-between">
            <form method="GET" action="{{ route('kategori.index') }}" class="flex items-center gap-2">
                <input type="text" name="q" value="{{ request('q') }}" placeholder="Pencarian..."
                    class="w-full max-w-xs rounded-lg border border-gray-300 px-4 py-2 text-sm">
                <button type="submit" class="flex h-10 w-10 items-center justify-center rounded-lg bg-[#1e88e5] text-white hover:bg-blue-600">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                </button>
            </form>
            <div class="flex items-center gap-2">
                <form method="POST" :action="bulkDeleteUrl" id="bulk-delete-form" class="inline-block">
                    @csrf
                    <template x-for="id in selectedIds" :key="id">
                        <input type="hidden" name="ids[]" :value="id">
                    </template>
                    
                    <button type="button" @click="confirmBulkDelete()"
                        x-show="selectedIds.length > 0"
                        class="inline-flex items-center gap-2 rounded-lg bg-red-500 px-4 py-2 text-sm font-semibold text-white hover:bg-red-600 transition-colors duration-200">
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                        <span x-text="'Hapus Terpilih (' + selectedIds.length + ')'"></span>
                    </button>

                    <button type="button" disabled
                        x-show="selectedIds.length === 0"
                        class="inline-flex items-center gap-2 rounded-lg bg-gray-200 px-4 py-2 text-sm font-semibold text-gray-400 cursor-not-allowed transition-colors duration-200">
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                        <span>Hapus Terpilih</span>
                    </button>
                </form>
                <button type="button" @click="openCreate()"
                    class="inline-flex items-center gap-2 rounded-lg bg-[#1565c0] px-4 py-2 text-sm font-semibold text-white hover:bg-blue-800">
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                    Tambah Kategori
                </button>
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200 text-sm">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-4 py-3 text-center w-10">
                            <input type="checkbox" x-model="selectAll" @change="toggleAll" class="rounded border-gray-300 text-[#1e88e5] focus:ring-[#1e88e5]">
                        </th>
                        <th class="px-4 py-3 text-left font-medium text-gray-600">No</th>
                        <th class="px-4 py-3 text-left font-medium text-gray-600">Kategori</th>
                        <th class="px-4 py-3 text-left font-medium text-gray-600">Fungsi</th>
                        <th class="px-4 py-3 text-left font-medium text-gray-600">Keterangan</th>
                        <th class="px-4 py-3 text-center font-medium text-gray-600">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse ($kategoris as $index => $kategori)
                        <tr class="hover:bg-gray-50">
                            <td class="px-4 py-3 text-center">
                                <input type="checkbox" value="{{ $kategori->id_kategori }}" x-model="selectedIds" class="rounded border-gray-300 text-[#1e88e5] focus:ring-[#1e88e5]">
                            </td>
                            <td class="px-4 py-3 text-gray-500">{{ $kategoris->firstItem() + $index }}</td>
                            <td class="px-4 py-3 font-medium text-gray-900">{{ $kategori->nama_kategori }}</td>
                            <td class="px-4 py-3 capitalize text-gray-700">{{ $kategori->fungsi ?? 'menu' }}</td>
                            <td class="px-4 py-3 text-gray-600">{{ $kategori->deskripsi ?? '-' }}</td>
                            <td class="px-4 py-3">
                                <div class="flex items-center justify-center gap-2">
                                    <button type="button"
                                        @click="openEdit({{ $kategori->id_kategori }}, @js($kategori->nama_kategori), @js($kategori->fungsi ?? 'menu'), @js($kategori->deskripsi ?? ''))"
                                        class="inline-flex h-8 w-8 items-center justify-center rounded bg-[#1e88e5] text-white hover:bg-blue-600">
                                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                                    </button>
                                    <form id="delete-kategori-{{ $kategori->id_kategori }}" method="POST" action="{{ route('kategori.destroy', $kategori) }}" class="inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="button" onclick="confirmDeleteKategori('delete-kategori-{{ $kategori->id_kategori }}')"
                                            class="inline-flex h-8 w-8 items-center justify-center rounded bg-red-500 text-white hover:bg-red-600">
                                            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-4 py-8 text-center text-gray-400">Belum ada kategori.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($kategoris->hasPages())
            <div class="border-t border-gray-100 px-4 py-3">{{ $kategoris->links() }}</div>
        @endif

        <div x-show="show" x-cloak class="fixed inset-0 z-50 flex items-center justify-center bg-black/50 p-4" @keydown.escape.window="show = false">
            <div class="w-full max-w-md rounded-xl bg-white p-6 shadow-xl" @click.outside="show = false">
                <h3 class="mb-4 text-lg font-semibold text-gray-800" x-text="isEdit ? 'Edit Kategori' : 'Tambah Kategori'"></h3>
                <form :action="formAction" method="POST" class="space-y-4">
                    @csrf
                    <template x-if="isEdit"><input type="hidden" name="_method" value="PUT"></template>
                    <div>
                        <label class="mb-1 block text-sm font-medium text-gray-700">Kategori</label>
                        <input type="text" name="nama_kategori" x-model="nama" required class="w-full rounded-lg border border-gray-300 px-4 py-2">
                    </div>
                    <div>
                        <label class="mb-1 block text-sm font-medium text-gray-700">Fungsi</label>
                        <select name="fungsi" x-model="fungsi" required class="w-full rounded-lg border border-gray-300 px-4 py-2">
                            <option value="menu">Menu</option>
                            <option value="bahan">Bahan</option>
                            <option value="umum">Umum</option>
                            <option value="item">Item</option>
                            <option value="tipe_paket">Tipe Paket</option>
                        </select>
                    </div>
                    <div>
                        <label class="mb-1 block text-sm font-medium text-gray-700">Keterangan</label>
                        <input type="text" name="deskripsi" x-model="deskripsi" class="w-full rounded-lg border border-gray-300 px-4 py-2">
                    </div>
                    <div class="flex justify-end gap-3">
                        <button type="button" @click="show = false" class="rounded-lg border border-gray-300 px-4 py-2 text-sm text-gray-700">Batal</button>
                        <button type="submit" class="rounded-lg bg-[#1e88e5] px-4 py-2 text-sm font-semibold text-white hover:bg-blue-600">Simpan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script>
    function kategoriModal() {
        return {
            show: false,
            isEdit: false,
            nama: '',
            fungsi: 'menu',
            deskripsi: '',
            formAction: '{{ route('kategori.store') }}',
            selectedIds: [],
            selectAll: false,
            allIds: @json($kategoris->pluck('id_kategori')->values()),
            bulkDeleteUrl: '{{ route('kategori.bulk-destroy') }}',
            toggleAll() {
                this.selectedIds = this.selectAll ? [...this.allIds].map(String) : [];
            },
            confirmBulkDelete() {
                Swal.fire({
                    title: 'Hapus ' + this.selectedIds.length + ' data terpilih?',
                    text: 'Kategori yang masih memiliki menu tidak dapat dihapus.',
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#d33',
                    cancelButtonColor: '#6b7280',
                    confirmButtonText: 'Ya, hapus',
                    cancelButtonText: 'Batal'
                }).then((r) => { if (r.isConfirmed) document.getElementById('bulk-delete-form').submit(); });
            },
            openCreate() {
                this.isEdit = false;
                this.nama = '';
                this.fungsi = 'menu';
                this.deskripsi = '';
                this.formAction = '{{ route('kategori.store') }}';
                this.show = true;
            },
            openEdit(id, nama, fungsi, deskripsi) {
                this.isEdit = true;
                this.nama = nama;
                this.fungsi = fungsi;
                this.deskripsi = deskripsi;
                this.formAction = '{{ url('/kategori') }}/' + id;
                this.show = true;
            }
        };
    }

    function confirmDeleteKategori(formId) {
        Swal.fire({
            title: 'Hapus kategori?',
            text: 'Kategori yang masih memiliki menu tidak dapat dihapus.',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#1e88e5',
            cancelButtonColor: '#6b7280',
            confirmButtonText: 'Ya, hapus',
            cancelButtonText: 'Batal'
        }).then((result) => {
            if (result.isConfirmed) document.getElementById(formId).submit();
        });
    }
</script>
<style>[x-cloak] { display: none !important; }</style>
@endpush
