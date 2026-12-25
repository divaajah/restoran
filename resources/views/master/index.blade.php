@extends('layouts.app')

@section('title', $title)
@section('page-title', $title)

@section('content')
    @if (! empty($helpText))
        <div class="mb-4 rounded-lg border border-blue-100 bg-blue-50 px-4 py-3 text-sm text-blue-900">
            {{ $helpText }}
        </div>
    @endif
    <div class="overflow-hidden rounded-xl bg-white shadow-sm" x-data="masterCrud('{{ $primaryKey }}')">
        <div class="flex flex-col gap-4 border-b border-gray-100 p-4 sm:flex-row sm:items-center sm:justify-between">
            <form method="GET" action="{{ route($routePrefix.'.index') }}" class="flex flex-1 items-center gap-2">
                <input type="text" name="q" value="{{ $searchQuery }}" placeholder="Pencarian..."
                    class="w-full max-w-xs rounded-lg border border-gray-300 px-4 py-2 text-sm focus:border-[#1e88e5] focus:outline-none focus:ring-1 focus:ring-[#1e88e5]">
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
                    
                    <!-- Tombol Aktif (Merah) -->
                    <button type="button" @click="confirmBulkDelete()"
                        x-show="selectedIds.length > 0"
                        class="inline-flex items-center gap-2 rounded-lg bg-red-500 px-4 py-2 text-sm font-semibold text-white hover:bg-red-600 transition-colors duration-200">
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                        <span x-text="'Hapus Terpilih (' + selectedIds.length + ')'"></span>
                    </button>

                    <!-- Tombol Non-Aktif (Abu-abu) -->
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
                    Tambah {{ $title }}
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
                        @foreach ($columns as $col)
                            <th class="px-4 py-3 text-left font-medium text-gray-600">{{ $col['label'] }}</th>
                        @endforeach
                        <th class="px-4 py-3 text-center font-medium text-gray-600">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse ($items as $index => $item)
                        <tr class="hover:bg-gray-50">
                            <td class="px-4 py-3 text-center">
                                <input type="checkbox" value="{{ $item->{$primaryKey} }}" x-model="selectedIds" class="rounded border-gray-300 text-[#1e88e5] focus:ring-[#1e88e5]">
                            </td>
                            <td class="px-4 py-3 text-gray-500">{{ $items->firstItem() + $index }}</td>
                            @foreach ($columns as $col)
                                <td class="px-4 py-3 text-gray-800">
                                    @php $val = data_get($item, $col['key']); @endphp
                                    @if ($col['key'] === 'nilai' && isset($item->tipe))
                                        {{ $item->tipe === 'persen' ? number_format($val, 0).'%' : 'Rp '.number_format($val, 0, ',', '.') }}
                                    @elseif ($col['key'] === 'fungsi')
                                        <span class="capitalize">{{ $val }}</span>
                                    @else
                                        {{ $val ?? '-' }}
                                    @endif
                                </td>
                            @endforeach
                            <td class="px-4 py-3">
                                <div class="flex items-center justify-center gap-2">
                                    <button type="button" @click="openEdit(@js($item->toArray()))"
                                        class="inline-flex h-8 w-8 items-center justify-center rounded bg-[#1e88e5] text-white hover:bg-blue-600" title="Edit">
                                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                                    </button>
                                    <form id="delete-{{ $routePrefix }}-{{ $item->{$primaryKey} }}" method="POST"
                                        action="{{ route($routePrefix.'.destroy', $item->{$primaryKey}) }}" class="inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="button" onclick="confirmMasterDelete('delete-{{ $routePrefix }}-{{ $item->{$primaryKey} }}')"
                                            class="inline-flex h-8 w-8 items-center justify-center rounded bg-red-500 text-white hover:bg-red-600" title="Hapus">
                                            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="currentColor" xmlns="http://www.w3.org/2000/svg">
                                                <path fill-rule="evenodd" d="M9 3a1 1 0 00-1 1v1H4a1 1 0 100 2h16a1 1 0 100-2h-4V4a1 1 0 00-1-1H9zM7 9a1 1 0 011-1h8a1 1 0 011 1v9a2 2 0 01-2 2H9a2 2 0 01-2-2V9z" clip-rule="evenodd"/>
                                            </svg>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="{{ count($columns) + 3 }}" class="px-4 py-8 text-center text-gray-400">Belum ada data.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($items->hasPages())
            <div class="border-t border-gray-100 px-4 py-3">{{ $items->links() }}</div>
        @endif

        <div x-show="show" x-cloak class="fixed inset-0 z-50 flex items-center justify-center bg-black/50 p-4" @keydown.escape.window="show = false">
            <div class="max-h-[90vh] w-full max-w-lg overflow-y-auto rounded-xl bg-white p-6 shadow-xl" @click.outside="show = false">
                <h3 class="mb-4 text-lg font-semibold text-gray-800" x-text="isEdit ? 'Edit {{ $title }}' : 'Tambah {{ $title }}'"></h3>
                <form :action="formAction" method="POST" class="space-y-4">
                    @csrf
                    <template x-if="isEdit"><input type="hidden" name="_method" value="PUT"></template>
                    @foreach ($formFields as $field)
                        <div>
                            <label class="mb-1 block text-sm font-medium text-gray-700">{{ $field['label'] }}</label>
                            @if (($field['type'] ?? 'text') === 'select')
                                <select :name="'{{ $field['name'] }}'" x-model="form.{{ $field['name'] }}"
                                    class="w-full rounded-lg border border-gray-300 px-4 py-2 text-sm"
                                    @if (! empty($field['required'])) required @endif>
                                    @foreach ($field['options'] as $optVal => $optLabel)
                                        <option value="{{ $optVal }}">{{ $optLabel }}</option>
                                    @endforeach
                                </select>
                            @elseif (($field['type'] ?? '') === 'textarea')
                                <textarea :name="'{{ $field['name'] }}'" x-model="form.{{ $field['name'] }}"
                                    class="w-full rounded-lg border border-gray-300 px-4 py-2 text-sm" rows="3"></textarea>
                            @else
                                <input :type="'{{ $field['type'] ?? 'text' }}'" :name="'{{ $field['name'] }}'" x-model="form.{{ $field['name'] }}"
                                    class="w-full rounded-lg border border-gray-300 px-4 py-2 text-sm"
                                    @if (! empty($field['required'])) required @endif
                                    @if (! empty($field['step'])) step="{{ $field['step'] }}" @endif>
                            @endif
                        </div>
                    @endforeach
                    <div class="flex justify-end gap-3 pt-2">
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
    function masterCrud(pk) {
        const baseUrl = @json(route($routePrefix.'.index'));
        const fields = @json(collect($formFields)->pluck('name'));

        const emptyForm = () => {
            const f = {};
            fields.forEach(name => f[name] = '');
            return f;
        };

        return {
            show: false,
            isEdit: false,
            itemId: null,
            form: emptyForm(),
            formAction: baseUrl,
            selectedIds: [],
            selectAll: false,
            allIds: @json($items->pluck($primaryKey)->values()),
            bulkDeleteUrl: baseUrl + '/bulk-destroy',

            toggleAll() {
                this.selectedIds = this.selectAll ? [...this.allIds].map(String) : [];
            },

            openCreate() {
                this.isEdit = false;
                this.itemId = null;
                this.form = emptyForm();
                this.formAction = baseUrl;
                this.show = true;
            },
            openEdit(item) {
                this.isEdit = true;
                this.itemId = item[pk];
                this.form = emptyForm();
                fields.forEach(name => {
                    if (item[name] !== undefined && item[name] !== null) {
                        this.form[name] = String(item[name]);
                    }
                });
                this.formAction = baseUrl + '/' + this.itemId;
                this.show = true;
            },
            confirmDelete(formId) {
                Swal.fire({
                    title: 'Hapus data?',
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#1e88e5',
                    cancelButtonColor: '#6b7280',
                    confirmButtonText: 'Ya, hapus',
                    cancelButtonText: 'Batal'
                }).then((r) => { if (r.isConfirmed) document.getElementById(formId).submit(); });
            },
            confirmBulkDelete() {
                Swal.fire({
                    title: 'Hapus ' + this.selectedIds.length + ' data terpilih?',
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#d33',
                    cancelButtonColor: '#6b7280',
                    confirmButtonText: 'Ya, hapus',
                    cancelButtonText: 'Batal'
                }).then((r) => { if (r.isConfirmed) document.getElementById('bulk-delete-form').submit(); });
            }
        };
    }

    function confirmMasterDelete(formId) {
        Swal.fire({
            title: 'Hapus data?',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#1e88e5',
            cancelButtonColor: '#6b7280',
            confirmButtonText: 'Ya, hapus',
            cancelButtonText: 'Batal'
        }).then((r) => { if (r.isConfirmed) document.getElementById(formId).submit(); });
    }
</script>
<style>[x-cloak] { display: none !important; }</style>
@endpush
