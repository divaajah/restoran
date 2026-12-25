@php
    $kasirCards = [
        [
            'label' => 'Transaksi Hari Ini',
            'value' => number_format($kasirSummary['transaksi_hari_ini'], 0, ',', '.'),
            'note' => 'Transaksi selesai',
            'icon' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M9 14h6m-6-4h6m-8 11l1.5-1.5L10 21l2-2 2 2 1.5-1.5L17 21V5a2 2 0 00-2-2H9a2 2 0 00-2 2v16z"/>',
            'bg' => 'bg-emerald-50',
            'text' => 'text-emerald-600',
        ],
        [
            'label' => 'Penjualan Hari Ini',
            'value' => 'Rp '.number_format($kasirSummary['penjualan_hari_ini'], 0, ',', '.'),
            'note' => 'Total yang dibayarkan',
            'icon' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 9v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>',
            'bg' => 'bg-brand-50',
            'text' => 'text-brand-600',
        ],
    ];

    $kasirShortcuts = [
        [
            'title' => 'Kasir POS',
            'desc' => 'Buat transaksi penjualan baru',
            'url' => route('pos.kasir'),
            'icon' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>',
            'bg' => 'bg-brand-50', 'text' => 'text-brand-600',
        ],
        [
            'title' => 'Pesanan',
            'desc' => 'Pantau pesanan yang sedang berjalan',
            'url' => route('pos.pesanan.index'),
            'icon' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>',
            'bg' => 'bg-amber-50', 'text' => 'text-amber-600',
        ],
        [
            'title' => 'Shift',
            'desc' => 'Buka atau tutup shift kasir',
            'url' => route('pos.shift.index'),
            'icon' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>',
            'bg' => 'bg-emerald-50', 'text' => 'text-emerald-600',
        ],
        [
            'title' => 'Riwayat Transaksi',
            'desc' => 'Cari & lihat detail transaksi lama',
            'url' => route('transaksi.index'),
            'icon' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M4 4v5h5m11 3a8 8 0 11-3.5-6.6L20 8M12 8v4l3 2"/>',
            'bg' => 'bg-slate-100', 'text' => 'text-slate-600',
        ],
    ];
@endphp

<div class="mb-6 grid grid-cols-1 gap-5 sm:grid-cols-2">
    @foreach ($kasirCards as $card)
        <div class="card card-pad">
            <div class="flex items-start justify-between">
                <p class="text-sm font-medium text-slate-500">{{ $card['label'] }}</p>
                <span class="flex h-9 w-9 items-center justify-center rounded-lg {{ $card['bg'] }} {{ $card['text'] }}">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">{!! $card['icon'] !!}</svg>
                </span>
            </div>
            <p class="mt-2.5 text-[26px] font-bold leading-tight tracking-tight text-slate-900">{{ $card['value'] }}</p>
            <p class="mt-1 text-xs text-slate-400">{{ $card['note'] }}</p>
        </div>
    @endforeach
</div>

<div class="grid grid-cols-1 gap-5 sm:grid-cols-2">
    @foreach ($kasirShortcuts as $shortcut)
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
