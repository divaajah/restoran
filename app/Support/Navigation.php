<?php

namespace App\Support;

/**
 * Sumber tunggal struktur menu aplikasi.
 * Dipakai oleh sidebar dan command palette (pencarian ⌘K) di topbar.
 */
class Navigation
{
    /**
     * Semua section menu, sudah difilter sesuai role.
     */
    public static function sections(string $role): array
    {
        return collect(self::definition())
            ->filter(fn ($section) => in_array($role, $section['roles'], true))
            ->map(function (array $section) use ($role) {
                $items = collect($section['items'])
                    ->filter(fn ($item) => in_array($role, $item['roles'] ?? [], true))
                    ->map(function (array $item) use ($role) {
                        if (! empty($item['children'])) {
                            $item['children'] = collect($item['children'])
                                ->filter(fn ($child) => in_array($role, $child['roles'] ?? [], true))
                                ->values()
                                ->all();
                        }

                        return $item;
                    })
                    ->reject(fn ($item) => array_key_exists('children', $item) && $item['children'] === [])
                    ->values()
                    ->all();

                $section['items'] = $items;

                return $section;
            })
            ->reject(fn ($section) => $section['items'] === [])
            ->values()
            ->all();
    }

    /**
     * Daftar halaman datar untuk pencarian: [['label', 'url', 'group'], ...]
     */
    public static function searchable(string $role): array
    {
        $rows = [];

        foreach (self::sections($role) as $section) {
            foreach ($section['items'] as $item) {
                if (! empty($item['children'])) {
                    foreach ($item['children'] as $child) {
                        $rows[] = [
                            'label' => $child['label'],
                            'url' => $child['url'],
                            'group' => $item['label'],
                        ];
                    }

                    continue;
                }

                if (! empty($item['url'])) {
                    $rows[] = [
                        'label' => $item['label'],
                        'url' => $item['url'],
                        'group' => $section['title'],
                    ];
                }
            }
        }

        return $rows;
    }

    /**
     * Apakah salah satu pattern cocok dengan route yang sedang aktif.
     */
    public static function matches(array $patterns, ?string $currentRoute): bool
    {
        if (! $currentRoute) {
            return false;
        }

        foreach ($patterns as $pattern) {
            if (str_ends_with($pattern, '.*')) {
                if (str_starts_with($currentRoute, substr($pattern, 0, -1))) {
                    return true;
                }
            } elseif ($currentRoute === $pattern) {
                return true;
            }
        }

        return false;
    }

    /**
     * Apakah ada child yang aktif (dipakai untuk auto-expand submenu).
     */
    public static function hasActiveChild(array $children, ?string $currentRoute): bool
    {
        foreach ($children as $child) {
            if (self::matches($child['patterns'] ?? [], $currentRoute)) {
                return true;
            }
        }

        return false;
    }

    /**
     * Definisi mentah menu.
     */
    private static function definition(): array
    {
        $posChildren = [
            ['label' => 'Kasir', 'url' => route('pos.kasir'), 'patterns' => ['pos.kasir', 'pos.store', 'pos.pelanggan.store'], 'roles' => ['manajer', 'kasir']],
            ['label' => 'Pesanan', 'url' => route('pos.pesanan.index'), 'patterns' => ['pos.pesanan.index', 'pos.pesanan.store', 'pos.pesanan.done'], 'roles' => ['manajer', 'kasir']],
            ['label' => 'Aktifitas', 'url' => route('pos.aktifitas.index'), 'patterns' => ['pos.aktifitas.index'], 'roles' => ['manajer', 'kasir']],
            ['label' => 'Shift', 'url' => route('pos.shift.index'), 'patterns' => ['pos.shift.index', 'pos.shift.buka', 'pos.shift.tutup'], 'roles' => ['manajer', 'kasir']],
            ['label' => 'Kas Kecil', 'url' => route('pos.kas-kecil.index'), 'patterns' => ['pos.kas-kecil.index', 'pos.kas-kecil.store'], 'roles' => ['manajer', 'kasir']],
        ];

        $posLaporanChildren = [
            ['label' => 'Penjualan', 'url' => route('pos.laporan.penjualan'), 'patterns' => ['pos.laporan.penjualan', 'pos.laporan.penjualan.export'], 'roles' => ['manajer', 'kasir']],
            ['label' => 'Laporan Shift', 'url' => route('pos.laporan.shift'), 'patterns' => ['pos.laporan.shift'], 'roles' => ['manajer', 'kasir']],
            ['label' => 'Riwayat', 'url' => route('pos.laporan.riwayat'), 'patterns' => ['pos.laporan.riwayat', 'transaksi.index', 'transaksi.show', 'transaksi.void'], 'roles' => ['manajer', 'kasir']],
        ];

        $outletChildren = [
            ['label' => 'Permintaan Bahan Baku', 'url' => route('gudang.permintaan.index'), 'patterns' => ['gudang.permintaan.*'], 'roles' => ['manajer', 'gudang']],
        ];

        $produksiChildren = [
            ['label' => 'Produksi Item', 'url' => route('gudang.produksi.index'), 'patterns' => ['gudang.produksi.*'], 'roles' => ['manajer', 'gudang']],
            ['label' => 'Item Out', 'url' => route('gudang.item-out.index'), 'patterns' => ['gudang.item-out.*'], 'roles' => ['manajer', 'gudang']],
        ];

        $stockChildren = [
            ['label' => 'Stock Bahan Baku', 'url' => route('gudang.stock-bahan.index'), 'patterns' => ['gudang.stock-bahan.*'], 'roles' => ['manajer', 'gudang']],
            ['label' => 'Pembelian Bahan Baku', 'url' => route('gudang.pembelian.index'), 'patterns' => ['gudang.pembelian.*'], 'roles' => ['manajer', 'gudang']],
        ];

        $masterChildren = [
            ['label' => 'Bank', 'url' => route('master.bank.index'), 'patterns' => ['master.bank.index', 'master.bank.store', 'master.bank.update', 'master.bank.destroy'], 'roles' => ['manajer']],
            ['label' => 'Tipe Penjualan', 'url' => route('master.tipe-penjualan.index'), 'patterns' => ['master.tipe-penjualan.index', 'master.tipe-penjualan.store', 'master.tipe-penjualan.update', 'master.tipe-penjualan.destroy'], 'roles' => ['manajer']],
            ['label' => 'Item Menu', 'url' => route('menu.index'), 'patterns' => ['menu.index', 'menu.create', 'menu.edit', 'menu.store', 'menu.update', 'menu.destroy'], 'roles' => ['manajer']],
            ['label' => 'Diskon', 'url' => route('master.diskon.index'), 'patterns' => ['master.diskon.index', 'master.diskon.store', 'master.diskon.update', 'master.diskon.destroy'], 'roles' => ['manajer']],
        ];

        $patternsOf = fn (array $children) => collect($children)->pluck('patterns')->flatten()->all();

        return [
            [
                'title' => 'Utama',
                'roles' => ['manajer', 'kasir', 'gudang'],
                'items' => [
                    ['label' => 'Dashboard', 'url' => route('dashboard'), 'icon' => 'home', 'patterns' => ['dashboard'], 'roles' => ['manajer', 'kasir', 'gudang']],
                ],
            ],
            [
                'title' => 'Outlet',
                'roles' => ['manajer', 'gudang'],
                'items' => [
                    [
                        'label' => 'Outlet',
                        'icon' => 'store',
                        'patterns' => $patternsOf($outletChildren),
                        'roles' => ['manajer', 'gudang'],
                        'children' => $outletChildren,
                    ],
                ],
            ],
            [
                'title' => 'Gudang',
                'roles' => ['manajer', 'gudang'],
                'items' => [
                    [
                        'label' => 'Produksi',
                        'icon' => 'cog',
                        'patterns' => $patternsOf($produksiChildren),
                        'roles' => ['manajer', 'gudang'],
                        'children' => $produksiChildren,
                    ],
                    [
                        'label' => 'Stock',
                        'icon' => 'layers',
                        'patterns' => $patternsOf($stockChildren),
                        'roles' => ['manajer', 'gudang'],
                        'children' => $stockChildren,
                    ],
                    ['label' => 'Bahan Baku', 'url' => route('master.bahan-baku.index'), 'icon' => 'database', 'patterns' => ['master.bahan-baku.*'], 'roles' => ['manajer', 'gudang']],
                    ['label' => 'Kategori Bahan', 'url' => route('kategori.index'), 'icon' => 'tag', 'patterns' => ['kategori.index', 'kategori.store', 'kategori.update', 'kategori.destroy'], 'roles' => ['manajer', 'gudang']],
                    ['label' => 'Supplier', 'url' => route('gudang.supplier.index'), 'icon' => 'truck', 'patterns' => ['gudang.supplier.*'], 'roles' => ['manajer', 'gudang']],
                ],
            ],
            [
                'title' => 'Master Data',
                'roles' => ['manajer'],
                'items' => [
                    [
                        'label' => 'Master',
                        'icon' => 'database',
                        'patterns' => $patternsOf($masterChildren),
                        'roles' => ['manajer'],
                        'children' => $masterChildren,
                    ],
                ],
            ],
            [
                'title' => 'Penjualan',
                'roles' => ['manajer', 'kasir'],
                'items' => [
                    [
                        'label' => 'POS',
                        'icon' => 'monitor',
                        'patterns' => $patternsOf($posChildren),
                        'roles' => ['manajer', 'kasir'],
                        'children' => $posChildren,
                    ],
                    [
                        'label' => 'POS Laporan',
                        'icon' => 'book',
                        'patterns' => $patternsOf($posLaporanChildren),
                        'roles' => ['manajer', 'kasir'],
                        'children' => $posLaporanChildren,
                    ],
                ],
            ],
            [
                'title' => 'Laporan & Analisis',
                'roles' => ['manajer'],
                'items' => [
                    ['label' => 'Analisis Apriori', 'url' => route('analisis.index'), 'icon' => 'chart', 'patterns' => ['analisis.index', 'analisis.proses', 'analisis.show', 'analisis.export'], 'roles' => ['manajer']],
                ],
            ],
            [
                'title' => 'Sistem',
                'roles' => ['manajer'],
                'items' => [
                    ['label' => 'Pengaturan', 'url' => route('users.index'), 'icon' => 'cog', 'patterns' => ['users.index', 'users.create', 'users.edit'], 'roles' => ['manajer']],
                ],
            ],
            [
                'title' => 'Akun',
                'roles' => ['manajer', 'kasir', 'gudang'],
                'items' => [
                    ['label' => 'Profil Saya', 'url' => route('profile.index'), 'icon' => 'user', 'patterns' => ['profile.index', 'profile.update', 'profile.foto', 'profile.qr.download'], 'roles' => ['manajer', 'kasir', 'gudang']],
                ],
            ],
        ];
    }
}
