@extends('layouts.app')

@section('title', 'Absensi')
@section('page-title', 'Absensi')

@section('content')
    <div class="overflow-hidden rounded-xl bg-white shadow-sm">
        <div class="flex flex-col gap-4 border-b border-gray-100 p-4 lg:flex-row lg:items-center lg:justify-between">
            <button type="button" onclick="document.getElementById('modal-absensi').classList.remove('hidden')"
                class="inline-flex items-center gap-2 rounded-lg bg-[#1565c0] px-4 py-2 text-sm font-semibold text-white hover:bg-blue-800">
                + Absensi
            </button>
            <form method="GET" action="{{ route('hr.absensi.index') }}" class="flex flex-wrap items-center gap-2">
                <select name="unit" class="rounded-lg border border-gray-300 px-3 py-2 text-sm">
                    <option value="">Semua Outlet</option>
                    @foreach ($units as $unit)
                        <option value="{{ $unit->id_unit }}" @selected(request('unit') == $unit->id_unit)>{{ $unit->nama_unit }}</option>
                    @endforeach
                </select>
                <input type="date" name="tanggal" value="{{ request('tanggal') }}"
                    class="rounded-lg border border-gray-300 px-3 py-2 text-sm">
                <input type="text" name="q" value="{{ request('q') }}" placeholder="Search"
                    class="w-40 rounded-lg border border-gray-300 px-4 py-2 text-sm">
                <button type="submit" class="flex h-10 w-10 items-center justify-center rounded-lg bg-[#1e88e5] text-white hover:bg-blue-600" title="Cari">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                </button>
            </form>
        </div>

        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200 text-sm">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-4 py-3 text-left font-medium text-gray-600">No</th>
                        <th class="px-4 py-3 text-left font-medium text-gray-600">Foto</th>
                        <th class="px-4 py-3 text-left font-medium text-gray-600">Tanggal</th>
                        <th class="px-4 py-3 text-left font-medium text-gray-600">User</th>
                        <th class="px-4 py-3 text-left font-medium text-gray-600">Jam Masuk</th>
                        <th class="px-4 py-3 text-left font-medium text-gray-600">Jam Keluar</th>
                        <th class="px-4 py-3 text-left font-medium text-gray-600">Telat</th>
                        <th class="px-4 py-3 text-left font-medium text-gray-600">Status</th>
                        <th class="px-4 py-3 text-center font-medium text-gray-600">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse ($absensis as $index => $absensi)
                        <tr class="hover:bg-gray-50">
                            <td class="px-4 py-3 text-gray-500">{{ $absensis->firstItem() + $index }}</td>
                            <td class="px-4 py-3">
                                <img src="{{ $absensi->foto_url }}" alt="" class="h-10 w-10 rounded border object-cover">
                            </td>
                            <td class="px-4 py-3 text-gray-800">{{ $absensi->tanggal->format('Y-m-d') }}</td>
                            <td class="px-4 py-3 font-medium text-gray-900">{{ $absensi->pegawai?->nama_pegawai ?? '-' }}</td>
                            <td class="px-4 py-3 text-gray-700">{{ $absensi->jam_masuk ? substr($absensi->jam_masuk, 0, 8) : '-' }}</td>
                            <td class="px-4 py-3 text-gray-700">{{ $absensi->jam_keluar ? substr($absensi->jam_keluar, 0, 8) : '-' }}</td>
                            <td class="px-4 py-3 text-gray-700">{{ $absensi->telat_label }}</td>
                            <td class="px-4 py-3">
                                <span @class([
                                    'rounded-full px-2 py-1 text-xs font-medium',
                                    'bg-green-100 text-green-700' => $absensi->status === 'accepted',
                                    'bg-yellow-100 text-yellow-700' => $absensi->status === 'pending',
                                    'bg-red-100 text-red-700' => $absensi->status === 'rejected',
                                ])>{{ ucfirst($absensi->status) }}</span>
                            </td>
                            <td class="px-4 py-3 text-center">
                                <form id="delete-absensi-{{ $absensi->id_absensi }}" method="POST" action="{{ route('hr.absensi.destroy', $absensi->id_absensi) }}" class="inline">
                                    @csrf @method('DELETE')
                                    <button type="button" onclick="confirmDelete('delete-absensi-{{ $absensi->id_absensi }}')"
                                        class="inline-flex h-8 w-8 items-center justify-center rounded bg-red-500 text-white hover:bg-red-600">
                                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="9" class="px-4 py-8 text-center text-gray-400">Belum ada data absensi.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($absensis->hasPages())
            <div class="border-t border-gray-100 px-4 py-3">{{ $absensis->links() }}</div>
        @endif
    </div>

    <div id="modal-absensi" class="fixed inset-0 z-50 hidden items-center justify-center bg-black/50 p-4">
        <div class="w-full max-w-md rounded-xl bg-white p-6 shadow-xl">
            <h3 class="mb-4 text-lg font-semibold text-gray-800">Tambah Absensi</h3>
            <form method="POST" action="{{ route('hr.absensi.store') }}" class="space-y-4">
                @csrf
                <div>
                    <label class="mb-1 block text-sm font-medium text-gray-700">Pegawai</label>
                    <select name="id_pegawai" required class="w-full rounded-lg border border-gray-300 px-4 py-2 text-sm">
                        <option value="">- Pilih Pegawai -</option>
                        @foreach ($pegawais as $p)
                            <option value="{{ $p->id_pegawai }}">{{ $p->nama_pegawai }} ({{ $p->no_pegawai }})</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="mb-1 block text-sm font-medium text-gray-700">Tanggal</label>
                    <input type="date" name="tanggal" value="{{ date('Y-m-d') }}" required class="w-full rounded-lg border border-gray-300 px-4 py-2 text-sm">
                </div>
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="mb-1 block text-sm font-medium text-gray-700">Jam Masuk</label>
                        <input type="time" name="jam_masuk" class="w-full rounded-lg border border-gray-300 px-4 py-2 text-sm">
                    </div>
                    <div>
                        <label class="mb-1 block text-sm font-medium text-gray-700">Jam Keluar</label>
                        <input type="time" name="jam_keluar" class="w-full rounded-lg border border-gray-300 px-4 py-2 text-sm">
                    </div>
                </div>
                <div>
                    <label class="mb-1 block text-sm font-medium text-gray-700">Status</label>
                    <select name="status" class="w-full rounded-lg border border-gray-300 px-4 py-2 text-sm">
                        <option value="accepted">Accepted</option>
                        <option value="pending">Pending</option>
                        <option value="rejected">Rejected</option>
                    </select>
                </div>
                <div class="flex justify-end gap-3">
                    <button type="button" onclick="document.getElementById('modal-absensi').classList.add('hidden')" class="rounded-lg border border-gray-300 px-4 py-2 text-sm">Batal</button>
                    <button type="submit" class="rounded-lg bg-[#1e88e5] px-4 py-2 text-sm font-semibold text-white">Simpan</button>
                </div>
            </form>
        </div>
    </div>
@endsection

@push('scripts')
<script>
    function confirmDelete(id) {
        Swal.fire({ title: 'Hapus absensi?', icon: 'warning', showCancelButton: true, confirmButtonColor: '#1e88e5', confirmButtonText: 'Ya, hapus', cancelButtonText: 'Batal' })
            .then(r => { if (r.isConfirmed) document.getElementById(id).submit(); });
    }
</script>
@endpush
