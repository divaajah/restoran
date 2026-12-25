@extends('layouts.app')
@section('title', $title)
@section('page-title', $title)
@section('content')
@include('gudang.partials.toolbar', ['title' => $title, 'indexRoute' => request()->route()->getName(), 'createRoute' => $createRoute, 'createLabel' => '+ Stock Opname', 'units' => $units])
<div class="overflow-hidden rounded-xl bg-white shadow-sm">
    <table class="min-w-full text-sm"><thead class="bg-gray-50"><tr>
        <th class="px-4 py-3 text-left">Outlet</th><th class="px-4 py-3 text-left">Tanggal</th><th class="px-4 py-3 text-left">No</th><th class="px-4 py-3 text-left">PIC</th><th class="px-4 py-3 text-left">Keterangan</th>
    </tr></thead><tbody class="divide-y">
        @forelse($items as $row)<tr>
            <td class="px-4 py-3">{{ $row->unit?->nama_unit ?? '-' }}</td><td class="px-4 py-3">{{ $row->tanggal->format('Y-m-d') }}</td>
            <td class="px-4 py-3 font-medium">{{ $row->nomor }}</td><td class="px-4 py-3">{{ $row->user?->nama }}</td><td class="px-4 py-3">{{ $row->keterangan ?? '-' }}</td>
        </tr>@empty<tr><td colspan="5" class="py-8 text-center text-gray-400">Belum ada data.</td></tr>@endforelse
    </tbody></table>
    @if($items->hasPages())<div class="border-t px-4 py-3">{{ $items->links() }}</div>@endif
</div>
@endsection
