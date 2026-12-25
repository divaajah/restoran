@extends('layouts.app')
@section('title', 'Kas Kecil')
@section('page-title', 'Kas Kecil')

@section('content')
<div class="grid grid-cols-1 gap-6 lg:grid-cols-2">
    <div class="rounded-xl bg-white p-6 shadow-sm">
        <h3 class="mb-4 font-semibold">Input Transaksi</h3>
        <form method="POST" action="{{ route('pos.kas-kecil.store') }}" class="space-y-3">
            @csrf
            <div><label class="text-sm">Bank</label>
                <select name="bank" class="mt-1 w-full rounded border px-3 py-2 text-sm">
                    <option value="">- Pilih Bank -</option>
                    @foreach ($banks as $b)<option value="{{ $b->nama_bank }}">{{ $b->nama_bank }}</option>@endforeach
                    <option value="Tunai">Tunai</option>
                </select>
            </div>
            <div><label class="text-sm">Akun</label><input type="text" name="akun" placeholder="Bahan / Operasional" class="mt-1 w-full rounded border px-3 py-2 text-sm"></div>
            <div><label class="text-sm">Nama Transaksi</label><input type="text" name="nama_transaksi" required class="mt-1 w-full rounded border px-3 py-2 text-sm"></div>
            <div><label class="text-sm">Nominal</label><input type="number" name="nominal" required class="mt-1 w-full rounded border px-3 py-2 text-sm"></div>
            <div><label class="text-sm">Keterangan</label><input type="text" name="keterangan" class="mt-1 w-full rounded border px-3 py-2 text-sm"></div>
            <button type="submit" class="flex w-full items-center justify-center gap-2 rounded-lg bg-[#1565c0] py-2.5 text-sm font-semibold text-white">
                 Save Data
            </button>
        </form>
    </div>
    <div class="rounded-xl bg-white shadow-sm">
        <div class="flex items-center justify-between border-b p-4">
            <form method="GET" class="flex gap-2">
                <select name="unit" onchange="this.form.submit()" class="rounded border px-2 py-1 text-sm">
                    <option value="">Semua Outlet</option>
                    @foreach ($units as $u)<option value="{{ $u->id_unit }}" @selected(request('unit') == $u->id_unit)>{{ $u->nama_unit }}</option>@endforeach
                </select>
            </form>
        </div>
        <div class="overflow-x-auto">
            <table class="min-w-full text-sm">
                <thead class="bg-gray-50"><tr>
                    <th class="px-3 py-2 text-left">No</th><th class="px-3 py-2 text-left">Transaksi</th><th class="px-3 py-2 text-left">Bank</th>
                    <th class="px-3 py-2 text-left">Akun</th><th class="px-3 py-2 text-right">Nominal</th><th class="px-3 py-2 text-left">Keterangan</th><th class="px-3 py-2 text-center">Aksi</th>
                </tr></thead>
                <tbody class="divide-y">
                    @foreach ($items as $i => $row)
                        <tr><td class="px-3 py-2">{{ $items->firstItem() + $i }}</td><td class="px-3 py-2">{{ $row->nama_transaksi }}</td>
                            <td class="px-3 py-2">{{ $row->bank ?? '-' }}</td><td class="px-3 py-2">{{ $row->akun ?? '-' }}</td>
                            <td class="px-3 py-2 text-right">{{ number_format($row->nominal, 0, ',', '.') }}</td><td class="px-3 py-2">{{ $row->keterangan ?? '-' }}</td>
                            <td class="px-3 py-2 text-center">
                                <form method="POST" action="{{ route('pos.kas-kecil.destroy', $row->id_kas_kecil) }}" class="inline" onsubmit="return confirm('Hapus kas kecil ini?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-sm font-semibold text-red-600 hover:text-red-800">Hapus</button>
                                </form>
                            </td></tr>
                    @endforeach
                    <tr class="bg-gray-50 font-bold"><td colspan="4" class="px-3 py-2">SALDO</td><td class="px-3 py-2 text-right">{{ number_format($saldo, 0, ',', '.') }},-</td><td></td></tr>
                </tbody>
            </table>
        </div>
        @if ($items->hasPages())<div class="border-t px-4 py-2">{{ $items->links() }}</div>@endif
    </div>
</div>
@endsection
