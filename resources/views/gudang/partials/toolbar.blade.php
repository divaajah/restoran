@props([
    'title',
    'indexRoute',
    'createRoute' => null,
    'createLabel' => null,
    'exportRoute' => null,
    'units' => collect(),
    'showKategori' => false,
    'kategoris' => collect(),
])

<div class="mb-4 flex flex-col gap-3 rounded-xl bg-white p-4 shadow-sm">
    <div class="flex flex-col gap-3 lg:flex-row lg:items-center lg:justify-between">
        <h2 class="text-lg font-semibold text-gray-800">{{ $title }}</h2>
        <div class="flex flex-wrap items-end gap-2">
            <form method="GET" action="{{ route($indexRoute) }}" class="flex flex-wrap items-end gap-2">
                <input type="text" name="q" value="{{ request('q') }}" placeholder="Search"
                    class="w-full min-w-[140px] rounded-lg border border-gray-300 px-3 py-2 text-sm sm:w-40">
                @if ($units->isNotEmpty())
                    <select name="unit" class="rounded-lg border border-gray-300 px-3 py-2 text-sm">
                        <option value="">Semua Outlet</option>
                        @foreach ($units as $u)
                            <option value="{{ $u->id_unit }}" @selected(request('unit') == $u->id_unit)>{{ $u->nama_unit }}</option>
                        @endforeach
                    </select>
                @endif
                @if ($showKategori && $kategoris->isNotEmpty())
                    <select name="kategori" class="rounded-lg border border-gray-300 px-3 py-2 text-sm">
                        <option value="">Semua Kategori</option>
                        @foreach ($kategoris as $k)
                            <option value="{{ $k->id_kategori }}" @selected(request('kategori') == $k->id_kategori)>{{ $k->nama_kategori }}</option>
                        @endforeach
                    </select>
                @endif
                <input type="date" name="tanggal" value="{{ request('tanggal', today()->format('Y-m-d')) }}"
                    class="rounded-lg border border-gray-300 px-3 py-2 text-sm">
                <button type="submit" class="flex h-10 w-10 items-center justify-center rounded-lg bg-[#1565c0] text-white hover:bg-blue-800" title="Cari">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                </button>
            </form>
            @if ($exportRoute)
                <a href="{{ route($exportRoute, request()->query()) }}"
                    style="background-color: #ea580c; color: white;"
                    class="inline-flex h-10 items-center gap-1 rounded-lg px-4 py-2 text-sm font-semibold shadow-sm hover:opacity-90">
                    Export PDF
                </a>
            @endif
            @if ($createRoute)
                <a href="{{ route($createRoute) }}"
                    class="inline-flex h-10 items-center gap-1 rounded-lg bg-[#1565c0] px-4 py-2 text-sm font-semibold text-white hover:bg-blue-800">
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                    {{ $createLabel ?? 'Tambah' }}
                </a>
            @endif
        </div>
    </div>
</div>
