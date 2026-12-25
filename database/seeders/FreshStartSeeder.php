<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

/**
 * FreshStartSeeder
 * Mengosongkan semua data lalu membuat satu akun manajer default.
 * Gunakan: php artisan db:seed --class=FreshStartSeeder
 */
class FreshStartSeeder extends Seeder
{
    public function run(): void
    {
        // ── 1. Nonaktifkan foreign key checks ─────────────────────────────
        DB::statement('SET FOREIGN_KEY_CHECKS=0');

        // ── 2. Truncate semua tabel (child → parent) ──────────────────────
        $tables = [
            // Apriori
            'tb_association_rules',
            'tb_frequent_itemset',
            'tb_hasil_apriori',

            // Transaksi POS
            'tb_detail_transaksi',
            'tb_transaksi',
            'tb_pelanggan',

            // POS Operasional
            'tb_kas_kecil',
            'tb_shift',
            'tb_pesanan',

            // Gudang – produksi & item out
            'tb_produksi_detail',
            'tb_produksi',
            'tb_item_out_detail',
            'tb_item_out',

            // Gudang – pembelian & permintaan
            'tb_pembelian_bahan_detail',
            'tb_pembelian_bahan',
            'tb_permintaan_bahan_detail',
            'tb_permintaan_bahan',

            // Gudang – stok & bahan baku
            'tb_stok_bahan',
            'tb_bahan_baku',

            // Master
            'tb_supplier',
            'tb_diskon',
            'tb_tipe_penjualan',
            'tb_bank',
            'tb_menu',
            'tb_kategori',

            // Unit usaha & pivot
            'tb_user_unit_usaha',
            'tb_unit_usaha',

            // Users (akan dibuat ulang 1 akun manajer)
            'tb_users',
        ];

        foreach ($tables as $table) {
            DB::table($table)->truncate();
            $this->command->line("  ✓ Truncated <info>{$table}</info>");
        }

        // ── 3. Aktifkan kembali foreign key checks ────────────────────────
        DB::statement('SET FOREIGN_KEY_CHECKS=1');

        // ── 4. Buat akun manajer default ──────────────────────────────────
        DB::table('tb_users')->insert([
            'nama'       => 'Manajer',
            'email'      => 'manajer@restoran.com',
            'password'   => Hash::make('password123'),
            'role'       => 'manajer',
            'status'     => 1,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $this->command->newLine();
        $this->command->info('✅ Database berhasil dikosongkan!');
        $this->command->newLine();
        $this->command->line('  Akun manajer default:');
        $this->command->line('  Email    : <comment>manajer@restoran.com</comment>');
        $this->command->line('  Password : <comment>password123</comment>');
        $this->command->warn('  ⚠️  Segera ganti password setelah login pertama!');
        $this->command->newLine();
    }
}
