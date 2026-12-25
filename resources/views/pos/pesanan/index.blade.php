@extends('layouts.app')
@section('title', 'Pesanan')
@section('page-title', 'Pesanan')

@section('content')
<div class="overflow-hidden rounded-xl bg-white shadow-sm">
    <div class="flex flex-wrap items-center gap-2 border-b p-4">
        <button type="button" onclick="showModalPesanan()"
            class="inline-flex itemst-center gap-2 rounded-lg bg-[#1565c0] px-4 py-2 text-sm font-semibold text-white"> <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg> Pesanan</button>
        <form method="GET" class="ml-auto flex flex-wrap items-center gap-2">
            <select name="unit" class="rounded-lg border px-3 py-2 text-sm">
                <option value="">Semua Outlet</option>
                @foreach ($units as $u)
                    <option value="{{ $u->id_unit }}" @selected(request('unit') == $u->id_unit)>{{ $u->nama_unit }}</option>
                @endforeach
            </select>
            <input type="text" name="q" value="{{ request('q') }}" placeholder="Search" class="rounded-lg border px-3 py-2 text-sm">
            <button type="submit" class="flex h-9 w-9 items-center justify-center rounded-lg bg-[#1e88e5] text-white">
                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
            </button>
        </form>
    </div>
    <div class="overflow-x-auto">
        <table class="min-w-full text-sm">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-4 py-3 text-left font-medium text-gray-600">No Nota</th>
                    <th class="px-4 py-3 text-left font-medium text-gray-600">Customer</th>
                    <th class="px-4 py-3 text-left font-medium text-gray-600">Tanggal Pesan</th>
                    <th class="px-4 py-3 text-right font-medium text-gray-600">Tagihan</th>
                    <th class="px-4 py-3 text-left font-medium text-gray-600">Keterangan</th>
                    <th class="px-4 py-3 text-center font-medium text-gray-600">Status</th>
                    <th class="px-4 py-3 text-center font-medium text-gray-600">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y">
                @forelse ($pesanans as $p)
                    <tr class="hover:bg-gray-50">
                        <td class="px-4 py-3 font-mono text-xs">{{ $p->kode_pesanan }}</td>
                        <td class="px-4 py-3">{{ $p->customer ?? '-' }}</td>
                        <td class="px-4 py-3">{{ $p->tanggal_pesan->format('Y-m-d') }}</td>
                        <td class="px-4 py-3 text-right">{{ number_format($p->tagihan, 0, ',', '.') }},-</td>
                        <td class="px-4 py-3 text-gray-500">{{ $p->keterangan ?? '-' }}</td>
                        <td class="px-4 py-3 text-center">
                            <span class="rounded px-2 py-0.5 text-xs {{ $p->status === 'done' ? 'bg-green-100 text-green-700' : 'bg-yellow-100 text-yellow-700' }}">{{ $p->status }}</span>
                        </td>
                        <td class="px-4 py-3">
                            <div class="flex justify-center gap-2">
                                @if ($p->status !== 'done')
                                    <form method="POST" action="{{ route('pos.pesanan.done', $p->id_pesanan) }}">@csrf @method('PATCH')
                                        <button type="submit" class="h-8 w-8 rounded bg-green-500 text-white flex items-center justify-center" title="Selesai">✓</button>
                                    </form>
                                    <a href="{{ route('pos.kasir') }}" class="inline-flex h-8 w-8 items-center justify-center rounded bg-[#1e88e5] text-white" title="Edit Pesanan">✎</a>
                                @endif
                                <button type="button" onclick="showDetail('{{ $p->kode_pesanan }}', '{{ addslashes($p->customer ?? '-') }}', '{{ $p->tanggal_pesan->format('Y-m-d') }}', '{{ $p->unitUsaha->nama_unit ?? '-' }}', '{{ number_format($p->tagihan, 0, ',', '.') }}', '{{ $p->status }}', '{{ addslashes($p->keterangan ?? '-') }}')" class="inline-flex h-8 px-3 items-center justify-center rounded text-white text-xs font-semibold hover:opacity-80" style="background-color: #6b7280;" title="Detail Pesanan">
                                    Detail
                                </button>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="px-4 py-8 text-center text-gray-400">Belum ada pesanan.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if ($pesanans->hasPages())<div class="border-t px-4 py-3">{{ $pesanans->links() }}</div>@endif
</div>

<div id="modal-pesanan" class="fixed inset-0 z-[9999] hidden items-center justify-center p-4 transition-opacity" style="background-color: rgba(0,0,0,0.5);">
    <div class="w-full max-w-md rounded-xl bg-white p-6 shadow-xl">
        <h3 class="mb-4 font-semibold">Tambah Pesanan</h3>
        <form method="POST" action="{{ route('pos.pesanan.store') }}" class="space-y-3">
            @csrf
            <div><label class="text-sm">Customer / Meja</label><input type="text" name="customer" required class="mt-1 w-full rounded border px-3 py-2 text-sm"></div>
            <div><label class="text-sm">Tagihan</label><input type="number" name="tagihan" required min="0" class="mt-1 w-full rounded border px-3 py-2 text-sm"></div>
            <div><label class="text-sm">Outlet</label>
                <select name="id_unit" class="mt-1 w-full rounded border px-3 py-2 text-sm">
                    <option value="">- Pilih -</option>
                    @foreach ($units as $u)<option value="{{ $u->id_unit }}">{{ $u->nama_unit }}</option>@endforeach
                </select>
            </div>
            <div><label class="text-sm">Keterangan</label><input type="text" name="keterangan" class="mt-1 w-full rounded border px-3 py-2 text-sm"></div>
            <div class="flex gap-2 pt-2">
                <button type="button" onclick="hideModalPesanan()" class="flex-1 rounded border py-2 text-sm">Batal</button>
                <button type="submit" class="flex-1 rounded bg-[#1565c0] py-2 text-sm font-semibold text-white">Simpan</button>
            </div>
        </form>
    </div>
</div>

<div id="modal-detail" class="fixed inset-0 z-[9999] hidden items-center justify-center p-4 transition-opacity" style="background-color: rgba(0,0,0,0.5);">
    <div class="w-full max-w-md rounded-xl bg-white p-6 shadow-xl flex flex-col max-h-screen">
        <h3 class="mb-4 font-semibold text-lg border-b pb-2 flex-shrink-0">Detail Pesanan</h3>
        <div class="space-y-4 text-sm mt-4 overflow-y-auto pr-2 pb-2">
            <div class="flex justify-between border-b pb-2">
                <span class="text-gray-500">Kode Pesanan</span>
                <span id="det-kode" class="font-medium font-mono text-gray-800"></span>
            </div>
            <div class="flex justify-between border-b pb-2">
                <span class="text-gray-500">Customer</span>
                <span id="det-customer" class="font-medium text-gray-800"></span>
            </div>
            <div class="flex justify-between border-b pb-2">
                <span class="text-gray-500">Tanggal Pesan</span>
                <span id="det-tanggal" class="font-medium text-gray-800"></span>
            </div>
            <div class="flex justify-between border-b pb-2">
                <span class="text-gray-500">Outlet</span>
                <span id="det-outlet" class="font-medium text-gray-800"></span>
            </div>
            <div class="flex justify-between border-b pb-2">
                <span class="text-gray-500">Tagihan</span>
                <span id="det-tagihan" class="font-medium text-gray-800"></span>
            </div>
            <div class="flex justify-between border-b pb-2">
                <span class="text-gray-500">Status</span>
                <span id="det-status" class="font-medium uppercase"></span>
            </div>
            <div class="flex flex-col gap-1">
                <span class="text-gray-500">Keterangan</span>
                <div id="det-keterangan" class="font-medium text-gray-800 p-2 bg-gray-50 rounded min-h-[3rem]"></div>
            </div>
            <div class="pt-4 text-right flex-shrink-0">
                <button type="button" onclick="hideDetail()" class="rounded-lg px-6 py-2 text-sm font-semibold text-white hover:opacity-80 transition" style="background-color: #6b7280;">Tutup</button>
            </div>
        </div>
    </div>
</div>

<script>
function showModalPesanan() {
    const modal = document.getElementById('modal-pesanan');
    document.body.appendChild(modal); // Pindahkan ke body agar tidak terpengaruh CSS parent
    modal.classList.remove('hidden');
    modal.classList.add('flex');
}

function hideModalPesanan() {
    const modal = document.getElementById('modal-pesanan');
    modal.classList.add('hidden');
    modal.classList.remove('flex');
}

function showDetail(kode, customer, tanggal, outlet, tagihan, status, keterangan) {
    document.getElementById('det-kode').textContent = kode;
    document.getElementById('det-customer').textContent = customer;
    document.getElementById('det-tanggal').textContent = tanggal;
    document.getElementById('det-outlet').textContent = outlet;
    document.getElementById('det-tagihan').textContent = 'Rp ' + tagihan + ',-';
    
    const statusEl = document.getElementById('det-status');
    statusEl.textContent = status;
    statusEl.className = 'font-medium uppercase rounded px-2 py-0.5 text-xs ' + 
        (status === 'done' ? 'bg-green-100 text-green-700' : 'bg-yellow-100 text-yellow-700');
        
    document.getElementById('det-keterangan').textContent = keterangan;
    
    const modal = document.getElementById('modal-detail');
    document.body.appendChild(modal); // Pindahkan ke body
    modal.classList.remove('hidden');
    modal.classList.add('flex');
}

function hideDetail() {
    const modal = document.getElementById('modal-detail');
    modal.classList.add('hidden');
    modal.classList.remove('flex');
}
</script>
@endsection
