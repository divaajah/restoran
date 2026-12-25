@php
    $gudangCards = [
        [
            'label' => 'Stok di Bawah Limit',
            'value' => number_format($stokKritis ?? 0, 0, ',', '.'),
            'note' => 'Perlu pembelian segera',
            'icon' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 9v3m0 3h.01M10.29 3.86L1.82 18a2 2 0 001.71 3h16.94a2 2 0 001.71-3L13.71 3.86a2 2 0 00-3.42 0z"/>',
            'bg' => 'bg-rose-50', 'text' => 'text-rose-600', 'value_class' => 'text-rose-600',
        ],
        [
            'label' => 'Permintaan Pending',
            'value' => number_format($permintaanPending ?? 0, 0, ',', '.'),
            'note' => 'Menunggu approval / penyelesaian',
            'icon' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>',
            'bg' => 'bg-amber-50', 'text' => 'text-amber-600', 'value_class' => 'text-amber-600',
        ],
        [
            'label' => 'Nilai Stok (HPP)',
            'value' => 'Rp '.number_format($totalNilaiStok ?? 0, 0, ',', '.'),
            'note' => 'Total seluruh bahan baku',
            'icon' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 9v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>',
            'bg' => 'bg-brand-50', 'text' => 'text-brand-600', 'value_class' => 'text-slate-900',
        ],
        [
            'label' => 'Item Bahan Aktif',
            'value' => number_format($totalBahan ?? 0, 0, ',', '.'),
            'note' => 'Bahan baku terdaftar',
            'icon' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 3l9 5-9 5-9-5 9-5zm9 9l-9 5-9-5m18 4l-9 5-9-5"/>',
            'bg' => 'bg-emerald-50', 'text' => 'text-emerald-600', 'value_class' => 'text-slate-900',
        ],
    ];

    $gudangShortcuts = [
        [
            'title' => 'Stock Bahan Baku',
            'desc' => 'Lihat stok In/Out/Waste dan peringatan limit',
            'url' => route('gudang.stock-bahan.index'),
            'icon' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 3l9 5-9 5-9-5 9-5zm9 9l-9 5-9-5m18 4l-9 5-9-5"/>',
            'bg' => 'bg-brand-50', 'text' => 'text-brand-600',
        ],
        [
            'title' => 'Permintaan Outlet',
            'desc' => 'Kelola permintaan bahan dari restoran',
            'url' => route('gudang.permintaan.index'),
            'icon' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M3 9l1.5-4.5A1 1 0 015.45 4h13.1a1 1 0 01.95.68L21 9M3 9v10a1 1 0 001 1h16a1 1 0 001-1V9M3 9h18M9 20v-6h6v6"/>',
            'bg' => 'bg-amber-50', 'text' => 'text-amber-600',
        ],
        [
            'title' => 'Pembelian Bahan',
            'desc' => 'Input pembelian — stok masuk otomatis terhitung',
            'url' => route('gudang.pembelian.index'),
            'icon' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"/>',
            'bg' => 'bg-emerald-50', 'text' => 'text-emerald-600',
        ],
        [
            'title' => 'Stock Opname',
            'desc' => 'Sesuaikan stok fisik agar tidak ada selisih',
            'url' => route('gudang.opname-bahan.index'),
            'icon' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>',
            'bg' => 'bg-violet-50', 'text' => 'text-violet-600',
        ],
    ];
@endphp

<div class="mb-6 grid grid-cols-1 gap-5 sm:grid-cols-2 xl:grid-cols-4">
    @foreach ($gudangCards as $card)
        <div class="card card-pad">
            <div class="flex items-start justify-between">
                <p class="text-sm font-medium text-slate-500">{{ $card['label'] }}</p>
                <span class="flex h-9 w-9 items-center justify-center rounded-lg {{ $card['bg'] }} {{ $card['text'] }}">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">{!! $card['icon'] !!}</svg>
                </span>
            </div>
            <p class="mt-2.5 text-[26px] font-bold leading-tight tracking-tight {{ $card['value_class'] }}">{{ $card['value'] }}</p>
            <p class="mt-1 text-xs text-slate-400">{{ $card['note'] }}</p>
        </div>
    @endforeach
</div>

<div class="grid grid-cols-1 gap-5 lg:grid-cols-2">
    @foreach ($gudangShortcuts as $shortcut)
        <a href="{{ $shortcut['url'] }}" class="card card-pad flex items-center gap-4 transition hover:shadow-card-hover">
            <span class="flex h-11 w-11 flex-shrink-0 items-center justify-center rounded-lg {{ $shortcut['bg'] }} {{ $shortcut['text'] }}">
                <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">{!! $shortcut['icon'] !!}</svg>
            </span>
            <span class="min-w-0 flex-1">
                <span class="block font-semibold text-slate-900">{{ $shortcut['title'] }}</span>
                <span class="block text-sm text-slate-500">{{ $shortcut['desc'] }}</span>
            </span>
            <svg class="h-4 w-4 flex-shrink-0 text-slate-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
            </svg>
        </a>
    @endforeach
</div>

<p class="mt-5 rounded-lg border border-slate-200 bg-white px-4 py-3 text-xs text-slate-500">
    Rumus sistem: <strong class="font-semibold text-slate-700">Stock = Last + In &minus; Out &minus; Waste</strong>
</p>
