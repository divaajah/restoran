@props(['title', 'storeRoute', 'units', 'bahans', 'extraFields' => ''])

<div class="rounded-xl bg-white p-4 shadow-sm sm:p-6" x-data="gudangLines(2)" x-init="initFromBahan(@js($bahans->map(fn($b) => ['id_bahan' => $b->id_bahan, 'nama' => $b->nama_item, 'satuan' => $b->satuan])->values()))">
    <h2 class="mb-4 text-lg font-semibold text-gray-800">{{ $title }}</h2>
    <form method="POST" action="{{ route($storeRoute) }}" class="space-y-4">
        @csrf
        <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
            <div>
                <label class="mb-1 block text-sm font-medium text-gray-700">Tanggal</label>
                <input type="date" name="tanggal" value="{{ old('tanggal', today()->format('Y-m-d')) }}" required class="w-full rounded-lg border px-3 py-2 text-sm">
            </div>
            <div>
                <label class="mb-1 block text-sm font-medium text-gray-700">Outlet</label>
                <select name="id_unit" class="w-full rounded-lg border px-3 py-2 text-sm">
                    <option value="">— Pilih Outlet —</option>
                    @foreach ($units as $u)
                        <option value="{{ $u->id_unit }}" @selected(old('id_unit') == $u->id_unit)>{{ $u->nama_unit }}</option>
                    @endforeach
                </select>
            </div>
            {{ $extraFields }}
        </div>
        <div>
            <label class="mb-1 block text-sm font-medium text-gray-700">Keterangan</label>
            <input type="text" name="keterangan" value="{{ old('keterangan') }}" class="w-full rounded-lg border px-3 py-2 text-sm">
        </div>

        <div class="overflow-x-auto rounded-lg border">
            <table class="min-w-full text-sm">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-3 py-2 text-left">Bahan Baku</th>
                        <th class="px-3 py-2 text-left w-28">Qty</th>
                        <th class="px-3 py-2 w-16"></th>
                    </tr>
                </thead>
                <tbody>
                    <template x-for="(row, idx) in rows" :key="idx">
                        <tr class="border-t">
                            <td class="px-3 py-2">
                                <select :name="'items['+idx+'][id_bahan]'" x-model="row.id_bahan" required class="w-full rounded border px-2 py-1.5 text-sm">
                                    <option value="">— Pilih —</option>
                                    @foreach ($bahans as $b)
                                        <option value="{{ $b->id_bahan }}">{{ $b->nama_item }} ({{ $b->satuan }})</option>
                                    @endforeach
                                </select>
                            </td>
                            <td class="px-3 py-2">
                                <input type="number" step="0.001" min="0.001" :name="row.harga_satuan !== undefined && row.harga_satuan > 0 ? 'items['+idx+'][qty]' : (row.qty_diminta !== undefined ? 'items['+idx+'][qty_diminta]' : 'items['+idx+'][qty]')" x-model="row.qty_diminta || row.qty" class="w-full rounded border px-2 py-1.5 text-sm" required>
                            </td>
                            <td class="px-3 py-2">
                                <button type="button" @click="removeRow(idx)" class="text-red-500 hover:text-red-700">&times;</button>
                            </td>
                        </tr>
                    </template>
                </tbody>
            </table>
        </div>
        <button type="button" @click="addRow(@js($bahans->map(fn($b) => ['id_bahan' => $b->id_bahan])->values()))" class="text-sm font-medium text-[#1565c0] hover:underline">+ Baris</button>

        <div class="flex gap-2 pt-2">
            <a href="{{ url()->previous() }}" class="rounded-lg border px-4 py-2 text-sm">Batal</a>
            <button type="submit" class="rounded-lg bg-[#1565c0] px-6 py-2 text-sm font-semibold text-white hover:bg-blue-800">Simpan Data</button>
        </div>
    </form>
</div>
@include('gudang.partials.form-lines-script')
