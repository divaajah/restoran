<?php

namespace Database\Seeders;

use App\Models\Kategori;
use App\Models\Menu;
use Illuminate\Database\Seeder;

class MenuSeeder extends Seeder
{
    public function run(): void
    {
        $kategoriMap = Kategori::pluck('id_kategori', 'nama_kategori');

        $menus = [
            ['kode_menu' => 'M01', 'nama_menu' => 'Nasi Goreng Spesial', 'kategori' => 'Makanan Utama', 'harga' => 25000],
            ['kode_menu' => 'M02', 'nama_menu' => 'Mie Ayam Bakso', 'kategori' => 'Makanan Utama', 'harga' => 20000],
            ['kode_menu' => 'M03', 'nama_menu' => 'Ayam Bakar', 'kategori' => 'Makanan Utama', 'harga' => 30000],
            ['kode_menu' => 'M04', 'nama_menu' => 'Es Teh Manis', 'kategori' => 'Minuman', 'harga' => 5000],
            ['kode_menu' => 'M05', 'nama_menu' => 'Es Jeruk', 'kategori' => 'Minuman', 'harga' => 7000],
            ['kode_menu' => 'M06', 'nama_menu' => 'Jus Alpukat', 'kategori' => 'Minuman', 'harga' => 15000],
            ['kode_menu' => 'M07', 'nama_menu' => 'Tempe Goreng', 'kategori' => 'Lauk', 'harga' => 5000],
            ['kode_menu' => 'M08', 'nama_menu' => 'Tahu Goreng', 'kategori' => 'Lauk', 'harga' => 5000],
            ['kode_menu' => 'M09', 'nama_menu' => 'Kerupuk', 'kategori' => 'Pelengkap', 'harga' => 3000],
            ['kode_menu' => 'M10', 'nama_menu' => 'Sambal Extra', 'kategori' => 'Pelengkap', 'harga' => 3000],
            ['kode_menu' => 'M11', 'nama_menu' => 'Air Mineral 600 Ml', 'kategori' => 'Minuman', 'harga' => 6000],
            ['kode_menu' => 'M12', 'nama_menu' => 'Ikan Bakar Bawal', 'kategori' => 'Makanan Utama', 'harga' => 85000],
            ['kode_menu' => 'M13', 'nama_menu' => 'Udang Bakar', 'kategori' => 'Makanan Utama', 'harga' => 95000],
        ];

        foreach ($menus as $menu) {
            Menu::query()->firstOrCreate(
                ['kode_menu' => $menu['kode_menu']],
                [
                    'id_kategori' => $kategoriMap[$menu['kategori']] ?? null,
                    'nama_menu' => $menu['nama_menu'],
                    'harga' => $menu['harga'],
                    'status' => 'tersedia',
                ]
            );
        }
    }
}
