@extends('layouts.app')

@section('title', 'Pegawai')
@section('page-title', 'Pegawai')

@section('content')
    <div class="overflow-hidden rounded-xl bg-white shadow-sm" x-data="pegawaiModal()">
        <div class="flex flex-col gap-4 border-b border-gray-100 p-4 lg:flex-row lg:items-center lg:justify-between">
            <button type="button" @click="openCreate()"
                class="inline-flex items-center gap-2 rounded-lg bg-[#1565c0] px-4 py-2 text-sm font-semibold text-white hover:bg-blue-800">
                + Pegawai
            </button>
            <form method="GET" action="{{ route('hr.pegawai.index') }}" class="flex flex-wrap items-center gap-2">
                <select name="unit" class="rounded-lg border border-gray-300 px-3 py-2 text-sm">
                    <option value="">Semua Outlet</option>
                    @foreach ($units as $unit)
                        <option value="{{ $unit->id_unit }}" @selected(request('unit') == $unit->id_unit)>{{ $unit->nama_unit }}</option>
                    @endforeach
                </select>
                <input type="text" name="q" value="{{ request('q') }}" placeholder="Search"
                    class="w-48 rounded-lg border border-gray-300 px-4 py-2 text-sm">
                <button type="submit" class="flex h-10 w-10 items-center justify-center rounded-lg bg-[#1e88e5] text-white hover:bg-blue-600">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                </button>
            </form>
        </div>

        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200 text-sm">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-4 py-3 text-left font-medium text-gray-600">No</th>
                        <th class="px-4 py-3 text-left font-medium text-gray-600">No Pegawai</th>
                        <th class="px-4 py-3 text-left font-medium text-gray-600">Pegawai</th>
                        <th class="px-4 py-3 text-left font-medium text-gray-600">Jabatan</th>
                        <th class="px-4 py-3 text-left font-medium text-gray-600">Alamat</th>
                        <th class="px-4 py-3 text-left font-medium text-gray-600">No. Hp</th>
                        <th class="px-4 py-3 text-left font-medium text-gray-600">Keterangan</th>
                        <th class="px-4 py-3 text-center font-medium text-gray-600">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse ($pegawais as $index => $pegawai)
                        <tr class="hover:bg-gray-50">
                            <td class="px-4 py-3 text-gray-500">{{ $pegawais->firstItem() + $index }}</td>
                            <td class="px-4 py-3 font-mono text-gray-700">{{ $pegawai->no_pegawai }}</td>
                            <td class="px-4 py-3">
                                <div class="flex items-center gap-2">
                                    <img src="{{ $pegawai->foto_url }}" alt="" class="h-8 w-8 rounded-full object-cover">
                                    <span class="font-medium text-gray-900">{{ $pegawai->nama_pegawai }}</span>
                                </div>
                            </td>
                            <td class="px-4 py-3 text-gray-700">{{ $pegawai->jabatan ?? '-' }}</td>
                            <td class="max-w-xs truncate px-4 py-3 text-gray-600" title="{{ $pegawai->alamat }}">{{ $pegawai->alamat ?? '-' }}</td>
                            <td class="px-4 py-3 text-gray-700">{{ $pegawai->no_hp ?? '-' }}</td>
                            <td class="px-4 py-3 text-gray-600">{{ $pegawai->keterangan ?? '-' }}</td>
                            <td class="px-4 py-3">
                                <div class="flex items-center justify-center gap-2">
                                    <button type="button" @click="openEdit(@js($pegawai->toArray()))"
                                        class="inline-flex h-8 w-8 items-center justify-center rounded bg-[#1e88e5] text-white hover:bg-blue-600">
                                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                                    </button>
                                    <form id="delete-pegawai-{{ $pegawai->id_pegawai }}" method="POST" action="{{ route('hr.pegawai.destroy', $pegawai->id_pegawai) }}" class="inline">
                                        @csrf @method('DELETE')
                                        <button type="button" onclick="confirmDelete('delete-pegawai-{{ $pegawai->id_pegawai }}')"
                                            class="inline-flex h-8 w-8 items-center justify-center rounded bg-red-500 text-white hover:bg-red-600">
                                            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="8" class="px-4 py-8 text-center text-gray-400">Belum ada data pegawai.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($pegawais->hasPages())
            <div class="border-t border-gray-100 px-4 py-3">{{ $pegawais->links() }}</div>
        @endif

        <div x-show="show" x-cloak class="fixed inset-0 z-50 flex items-center justify-center bg-black/50 p-4" @keydown.escape.window="show = false">
            <div class="max-h-[90vh] w-full max-w-lg overflow-y-auto rounded-xl bg-white p-6 shadow-xl" @click.outside="show = false">
                <h3 class="mb-4 text-lg font-semibold text-gray-800" x-text="isEdit ? 'Edit Pegawai' : 'Tambah Pegawai'"></h3>
                <form :action="formAction" method="POST" enctype="multipart/form-data" class="space-y-4">
                    @csrf
                    <template x-if="isEdit"><input type="hidden" name="_method" value="PUT"></template>
                    <div>
                        <label class="mb-1 block text-sm font-medium text-gray-700">Outlet</label>
                        <select name="id_unit" x-model="form.id_unit" class="w-full rounded-lg border border-gray-300 px-4 py-2 text-sm">
                            <option value="">- Pilih Outlet -</option>
                            @foreach ($units as $unit)
                                <option value="{{ $unit->id_unit }}">{{ $unit->nama_unit }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="mb-1 block text-sm font-medium text-gray-700">No Pegawai</label>
                        <input type="text" name="no_pegawai" x-model="form.no_pegawai" required class="w-full rounded-lg border border-gray-300 px-4 py-2 text-sm">
                    </div>
                    <div>
                        <label class="mb-1 block text-sm font-medium text-gray-700">Nama Pegawai</label>
                        <input type="text" name="nama_pegawai" x-model="form.nama_pegawai" required class="w-full rounded-lg border border-gray-300 px-4 py-2 text-sm">
                    </div>
                    <div>
                        <label class="mb-1 block text-sm font-medium text-gray-700">Jabatan</label>
                        <input type="text" name="jabatan" x-model="form.jabatan" class="w-full rounded-lg border border-gray-300 px-4 py-2 text-sm">
                    </div>
                    <div>
                        <label class="mb-1 block text-sm font-medium text-gray-700">Alamat</label>
                        <textarea name="alamat" x-model="form.alamat" rows="2" class="w-full rounded-lg border border-gray-300 px-4 py-2 text-sm"></textarea>
                    </div>
                    <div>
                        <label class="mb-1 block text-sm font-medium text-gray-700">No. Hp</label>
                        <input type="text" name="no_hp" x-model="form.no_hp" class="w-full rounded-lg border border-gray-300 px-4 py-2 text-sm">
                    </div>
                    <div>
                        <label class="mb-1 block text-sm font-medium text-gray-700">Keterangan</label>
                        <input type="text" name="keterangan" x-model="form.keterangan" class="w-full rounded-lg border border-gray-300 px-4 py-2 text-sm">
                    </div>
                    <div>
                        <label class="mb-1 block text-sm font-medium text-gray-700">Foto</label>
                        <input type="file" name="foto" accept="image/*" class="w-full text-sm">
                    </div>
                    <div class="flex justify-end gap-3">
                        <button type="button" @click="show = false" class="rounded-lg border border-gray-300 px-4 py-2 text-sm">Batal</button>
                        <button type="submit" class="rounded-lg bg-[#1e88e5] px-4 py-2 text-sm font-semibold text-white">Simpan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script>
    function pegawaiModal() {
        return {
            show: false,
            isEdit: false,
            form: { id_unit: '', no_pegawai: '', nama_pegawai: '', jabatan: '', alamat: '', no_hp: '', keterangan: '' },
            formAction: '{{ route('hr.pegawai.store') }}',
            openCreate() {
                this.isEdit = false;
                this.form = { id_unit: '', no_pegawai: '', nama_pegawai: '', jabatan: '', alamat: '', no_hp: '', keterangan: '' };
                this.formAction = '{{ route('hr.pegawai.store') }}';
                this.show = true;
            },
            openEdit(item) {
                this.isEdit = true;
                this.form = {
                    id_unit: item.id_unit ? String(item.id_unit) : '',
                    no_pegawai: item.no_pegawai || '',
                    nama_pegawai: item.nama_pegawai || '',
                    jabatan: item.jabatan || '',
                    alamat: item.alamat || '',
                    no_hp: item.no_hp || '',
                    keterangan: item.keterangan || '',
                };
                this.formAction = '{{ url('/hr/pegawai') }}/' + item.id_pegawai;
                this.show = true;
            }
        };
    }
    function confirmDelete(id) {
        Swal.fire({ title: 'Hapus data?', icon: 'warning', showCancelButton: true, confirmButtonColor: '#1e88e5', confirmButtonText: 'Ya, hapus', cancelButtonText: 'Batal' })
            .then(r => { if (r.isConfirmed) document.getElementById(id).submit(); });
    }
</script>
<style>[x-cloak] { display: none !important; }</style>
@endpush
