@extends('layouts.app')

@section('title', 'Item Menu')
@section('page-title', 'Item Menu')

@section('content')
    <div class="mb-4 rounded-lg border border-blue-100 bg-blue-50 px-4 py-3 text-sm text-blue-900">
        Perubahan di halaman ini langsung tampil di <strong>POS Kasir</strong> (kategori & item dengan status <em>Tersedia</em>).
        Kelola kategori di <a href="{{ route('kategori.index') }}" class="font-semibold underline">Master → Kategori</a> (pilih fungsi <em>Menu</em>).
    </div>
    <div class="mb-6 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <form method="GET" action="{{ route('menu.index') }}" class="flex flex-wrap items-end gap-3">
            <div>
                <label for="kategori" class="mb-1 block text-xs font-medium text-gray-600">Kategori</label>
                <select name="kategori" id="kategori" class="rounded-lg border border-gray-300 px-3 py-2 text-sm">
                    <option value="">Semua Kategori</option>
                    @foreach ($kategoris as $kat)
                        <option value="{{ $kat->id_kategori }}" @selected(request('kategori') == $kat->id_kategori)>{{ $kat->nama_kategori }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label for="status" class="mb-1 block text-xs font-medium text-gray-600">Status</label>
                <select name="status" id="status" class="rounded-lg border border-gray-300 px-3 py-2 text-sm">
                    <option value="">Semua Status</option>
                    <option value="tersedia" @selected(request('status') === 'tersedia')>Tersedia</option>
                    <option value="habis" @selected(request('status') === 'habis')>Habis</option>
                    <option value="nonaktif" @selected(request('status') === 'nonaktif')>Nonaktif</option>
                </select>
            </div>
            <button type="submit" class="rounded-lg bg-orange-500 px-4 py-2 text-sm font-medium text-white hover:bg-orange-600">Filter</button>
        </form>
        <a href="{{ route('menu.create') }}" class="inline-flex items-center justify-center rounded-lg bg-[#1565c0] px-4 py-2 text-sm font-semibold text-white shadow-sm hover:bg-blue-800">
            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
            Tambah Item menu
        </a>
    </div>

    <div class="overflow-hidden rounded-xl bg-white shadow-sm">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200 text-sm">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-4 py-3 text-left font-medium text-gray-600">Foto</th>
                        <th class="px-4 py-3 text-left font-medium text-gray-600">Kode</th>
                        <th class="px-4 py-3 text-left font-medium text-gray-600">Nama</th>
                        <th class="px-4 py-3 text-left font-medium text-gray-600">Kategori</th>
                        <th class="px-4 py-3 text-left font-medium text-gray-600">Satuan</th>
                        <th class="px-4 py-3 text-right font-medium text-gray-600">Harga</th>
                        <th class="px-4 py-3 text-left font-medium text-gray-600">Status</th>
                        <th class="px-4 py-3 text-center font-medium text-gray-600">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse ($menus as $menu)
                        <tr>
                            <td class="px-4 py-3">
                                @if ($menu->foto)
                                    <img src="{{ asset('storage/'.$menu->foto) }}" alt="{{ $menu->nama_menu }}" class="h-10 w-10 rounded-lg object-cover">
                                @else
                                    <div class="flex h-10 w-10 items-center justify-center rounded-lg bg-gray-100 text-xs text-gray-400">N/A</div>
                                @endif
                            </td>
                            <td class="px-4 py-3 font-mono text-gray-700">{{ $menu->kode_menu }}</td>
                            <td class="px-4 py-3 font-medium text-gray-900">{{ $menu->nama_menu }}</td>
                            <td class="px-4 py-3 text-gray-600">{{ $menu->kategori?->nama_kategori ?? '-' }}</td>
                            <td class="px-4 py-3 text-gray-600">{{ $menu->satuan ?? 'Porsi' }}</td>
                            <td class="px-4 py-3 text-right font-medium text-orange-600">Rp {{ number_format($menu->harga, 0, ',', '.') }}</td>
                            <td class="px-4 py-3">
                                @php
                                    $badge = match ($menu->status) {
                                        'tersedia' => 'bg-green-100 text-green-700',
                                        'habis' => 'bg-yellow-100 text-yellow-700',
                                        default => 'bg-gray-100 text-gray-600',
                                    };
                                @endphp
                                <span class="rounded-full px-2 py-1 text-xs font-medium {{ $badge }}">{{ ucfirst($menu->status) }}</span>
                            </td>
                            <td class="px-4 py-3 text-center">
                                <div class="flex items-center justify-center gap-2">
                                    <a href="{{ route('menu.edit', $menu) }}" class="text-sm font-medium text-blue-600 hover:text-blue-800">Edit</a>
                                    <form id="delete-menu-{{ $menu->id_menu }}" method="POST" action="{{ route('menu.destroy', $menu) }}" class="inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="button" onclick="confirmDeleteMenu('delete-menu-{{ $menu->id_menu }}')" class="text-sm font-medium text-red-600 hover:text-red-800">Hapus</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="px-4 py-8 text-center text-gray-400">Belum ada data menu.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if ($menus->hasPages())
            <div class="border-t border-gray-100 px-4 py-3">
                {{ $menus->links() }}
            </div>
        @endif
    </div>
@endsection

@push('scripts')
<script>
    function confirmDeleteMenu(formId) {
        Swal.fire({
            title: 'Hapus menu?',
            text: 'Data menu akan dihapus permanen.',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#f97316',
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
