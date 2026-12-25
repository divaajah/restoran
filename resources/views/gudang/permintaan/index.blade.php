@extends('layouts.app')
@section('title', 'Permintaan Bahan Baku')
@section('page-title', 'Permintaan Bahan Baku')
@section('content')
@include('gudang.partials.toolbar', ['title' => 'Permintaan Bahan Baku', 'indexRoute' => 'gudang.permintaan.index', 'createRoute' => 'gudang.permintaan.create', 'createLabel' => 'Permintaan Bahan Baku', 'units' => $units])
<div class="overflow-hidden rounded-xl bg-white shadow-sm">
    <div class="overflow-x-auto">
        <table class="min-w-full divide-y text-sm">
            <thead class="bg-gray-50"><tr>
                <th class="px-4 py-3 text-left font-medium text-gray-600">Factory</th>
                <th class="px-4 py-3 text-left font-medium text-gray-600">Nomor</th>
                <th class="px-4 py-3 text-left font-medium text-gray-600">Tanggal</th>
                <th class="px-4 py-3 text-left font-medium text-gray-600">Outlet</th>
                <th class="px-4 py-3 text-left font-medium text-gray-600">PIC</th>
                <th class="px-4 py-3 text-left font-medium text-gray-600">Status</th>
                <th class="px-4 py-3 text-center font-medium text-gray-600">Aksi</th>
            </tr></thead>
            <tbody class="divide-y">
                @forelse ($items as $row)
                    <tr class="hover:bg-gray-50">
                        <td class="px-4 py-3">{{ $row->factory ?? '-' }}</td>
                        <td class="px-4 py-3 font-medium">{{ $row->nomor }}</td>
                        <td class="px-4 py-3">{{ $row->tanggal->format('Y-m-d') }}</td>
                        <td class="px-4 py-3">{{ $row->unit?->nama_unit }}</td>
                        <td class="px-4 py-3">{{ $row->user?->nama }}</td>
                        <td class="px-4 py-3"><span class="rounded bg-gray-100 px-2 py-0.5 text-xs capitalize">{{ $row->status }}</span></td>
                        <td class="px-4 py-3 text-center">
                            @php $status = strtolower(trim($row->status)); @endphp
                            <div class="inline-flex items-center justify-center gap-2">
                                @if ($status === 'pending')
                                    <form action="{{ route('gudang.permintaan.selesai', $row->id_permintaan) }}" method="POST" class="inline-block" onsubmit="return confirm('Selesaikan permintaan ini dan kurangi stok gudang?')">
                                        @csrf
                                        <button type="submit" class="rounded bg-green-600 px-3 py-1 text-xs text-white">Selesai</button>
                                    </form>

                                    <a href="{{ route('gudang.permintaan.edit', $row->id_permintaan) }}" class="rounded bg-[#1e88e5] px-3 py-1 text-xs text-white">Edit</a>

                                    <form action="{{ route('gudang.permintaan.destroy', $row->id_permintaan) }}" method="POST" class="inline-block" onsubmit="return confirm('Hapus permintaan ini?')">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="rounded bg-red-600 px-3 py-1 text-xs text-white">Hapus</button>
                                    </form>
                                @elseif ($status === 'selesai')
                                    <form action="{{ route('gudang.permintaan.destroy', $row->id_permintaan) }}" method="POST" class="inline-block" onsubmit="return confirm('Hapus permintaan selesai ini?')">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="inline-flex items-center gap-2 rounded bg-red-600 px-3 py-1 text-xs text-white">
                                            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="currentColor" xmlns="http://www.w3.org/2000/svg">
                                                <path fill-rule="evenodd" d="M9 3a1 1 0 00-1 1v1H4a1 1 0 100 2h16a1 1 0 100-2h-4V4a1 1 0 00-1-1H9zM7 9a1 1 0 011-1h8a1 1 0 011 1v9a2 2 0 01-2 2H9a2 2 0 01-2-2V9z" clip-rule="evenodd"/>
                                            </svg>
                                            <span>Hapus</span>
                                        </button>
                                    </form>
                                @endif
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="py-8 text-center text-gray-400">Belum ada permintaan.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if ($items->hasPages())<div class="border-t px-4 py-3">{{ $items->links() }}</div>@endif
</div>
@endsection
