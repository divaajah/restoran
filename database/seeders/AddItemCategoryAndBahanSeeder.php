<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Kategori;
use App\Models\BahanBaku;

class AddItemCategoryAndBahanSeeder extends Seeder
{
    public function run()
    {
        $kategori = Kategori::firstOrCreate(
            ['nama_kategori' => 'Item'],
            ['fungsi' => 'item', 'deskripsi' => 'Kategori untuk item', 'status' => 1]
        );

        BahanBaku::firstOrCreate(
            ['nama_item' => 'Contoh Item'],
            [
                'id_kategori' => $kategori->id_kategori,
                'satuan' => 'pcs',
                'pembelian' => 'Semua',
                'lokasi' => 'Gudang',
                'tipe_transaksi' => 'Penjualan',
                'status' => 1,
            ]
        );
    }
}
