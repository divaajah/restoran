<?php

namespace Database\Seeders;

use App\Models\Kategori;
use Illuminate\Database\Seeder;

class KategoriSeeder extends Seeder
{
    public function run(): void
    {
        $kategoris = [
            ['nama_kategori' => 'Makanan Utama', 'fungsi' => 'menu', 'status' => 1],
            ['nama_kategori' => 'Minuman', 'fungsi' => 'menu', 'status' => 1],
            ['nama_kategori' => 'Lauk', 'fungsi' => 'menu', 'status' => 1],
            ['nama_kategori' => 'Pelengkap', 'fungsi' => 'menu', 'status' => 1],
        ];

        foreach ($kategoris as $kategori) {
            Kategori::query()->firstOrCreate(
                ['nama_kategori' => $kategori['nama_kategori']],
                $kategori
            );
        }
    }
}
