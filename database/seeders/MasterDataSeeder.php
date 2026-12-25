<?php

namespace Database\Seeders;

use App\Models\Bank;
use App\Models\BahanBaku;
use App\Models\Diskon;
use App\Models\Kategori;
use App\Models\TipePenjualan;
use Illuminate\Database\Seeder;

class MasterDataSeeder extends Seeder
{
    public function run(): void
    {
        // ── Bank / Metode Pembayaran ───────────────────────────────────────
        $banks = [
            ['nama_bank' => 'Tunai',         'fungsi' => 'kasir'],
            ['nama_bank' => 'Qris',          'fungsi' => 'kasir'],
            ['nama_bank' => 'Bank BCA',      'fungsi' => 'kasir'],
            ['nama_bank' => 'Shoopepay',     'fungsi' => 'kasir'],
            ['nama_bank' => 'Bank Mandiri',  'fungsi' => 'kasir'],
            ['nama_bank' => 'Bank BRI',      'fungsi' => 'kasir'],
            ['nama_bank' => 'Gofood',        'fungsi' => 'kasir'],
            ['nama_bank' => 'Grabfood',      'fungsi' => 'kasir'],
            ['nama_bank' => 'Tunai Office',  'fungsi' => 'office'],
        ];
        foreach ($banks as $bank) {
            Bank::query()->firstOrCreate(['nama_bank' => $bank['nama_bank']], $bank);
        }

        // ── Tipe Penjualan ────────────────────────────────────────────────
        $tipePenjualan = [
            ['nama_tipe' => 'Grabfood',    'kategori' => 'Take Away'],
            ['nama_tipe' => 'Gofood',      'kategori' => 'Take Away'],
            ['nama_tipe' => 'ShoopeFood',  'kategori' => 'Take Away'],
            ['nama_tipe' => 'Take Away',   'kategori' => 'Take Away'],
            ['nama_tipe' => 'DINE IN',     'kategori' => 'Dine In'],
        ];
        foreach ($tipePenjualan as $row) {
            TipePenjualan::query()->firstOrCreate(['nama_tipe' => $row['nama_tipe']], $row);
        }

        // ── Diskon ────────────────────────────────────────────────────────
        Diskon::query()->firstOrCreate(
            ['nama_diskon' => 'Diskon Member'],
            ['tipe' => 'persen', 'nilai' => 10, 'keterangan' => 'Diskon khusus member terdaftar']
        );

        // ── Kategori Bahan Baku ───────────────────────────────────────────
        $kategoriBahan = [
            ['nama_kategori' => 'BERAS',        'deskripsi' => 'Bahan baku beras'],
            ['nama_kategori' => 'BOX TAKE AWAY', 'deskripsi' => 'Kemasan take away'],
            ['nama_kategori' => 'BUAH',          'deskripsi' => 'Buah-buahan'],
            ['nama_kategori' => 'BUMBU INSTAN',  'deskripsi' => 'Bumbu instan'],
            ['nama_kategori' => 'SAYURAN',       'deskripsi' => 'Sayuran & bumbu'],
        ];
        foreach ($kategoriBahan as $row) {
            Kategori::query()->firstOrCreate(
                ['nama_kategori' => $row['nama_kategori']],
                ['fungsi' => 'bahan', 'deskripsi' => $row['deskripsi'], 'status' => 1]
            );
        }

        // ── Bahan Baku ────────────────────────────────────────────────────
        $katMap = Kategori::query()->where('fungsi', 'bahan')->pluck('id_kategori', 'nama_kategori');

        $bahanItems = [
            ['nama' => 'BERAS',                'kat' => 'BERAS',        'satuan' => 'Karung'],
            ['nama' => 'Box Take Away Besar',  'kat' => 'BOX TAKE AWAY','satuan' => 'Pcs'],
            ['nama' => 'Box Take Away Kecil',  'kat' => 'BOX TAKE AWAY','satuan' => 'Pcs'],
            ['nama' => 'Alpukat',              'kat' => 'BUAH',         'satuan' => 'Kg'],
            ['nama' => 'Jambu',                'kat' => 'BUAH',         'satuan' => 'Kg'],
            ['nama' => 'Lemon',                'kat' => 'BUAH',         'satuan' => 'Kg'],
            ['nama' => 'Bawang Bombay',        'kat' => 'SAYURAN',      'satuan' => 'Kg'],
            ['nama' => 'Bawang Putih Kupas',   'kat' => 'SAYURAN',      'satuan' => 'Kg'],
            ['nama' => 'Daun Bawang',          'kat' => 'SAYURAN',      'satuan' => 'Kg'],
            ['nama' => 'Minyak Goreng',        'kat' => 'BUMBU INSTAN', 'satuan' => 'Liter'],
        ];

        foreach ($bahanItems as $item) {
            BahanBaku::query()->firstOrCreate(
                ['nama_item' => $item['nama']],
                [
                    'id_kategori'    => $katMap[$item['kat']] ?? null,
                    'satuan'         => $item['satuan'],
                    'pembelian'      => 'Luar Storehouse',
                    'lokasi'         => 'Outlet',
                    'tipe_transaksi' => 'Waste & Reject',
                    'status'         => 1,
                ]
            );
        }
    }
}
