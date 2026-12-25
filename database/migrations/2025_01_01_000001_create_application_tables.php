<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Migration terkonsolidasi — semua tabel aplikasi.
 *
 * Urutan pembuatan mengikuti dependency foreign key:
 *   tb_unit_usaha → tb_users → tb_kategori → tb_menu
 *   → tb_pelanggan → tb_bank, tb_tipe_penjualan, tb_diskon
 *   → tb_bahan_baku → tb_transaksi → tb_detail_transaksi
 *   → tb_supplier → tb_stok_bahan
 *   → tb_permintaan_bahan → tb_permintaan_bahan_detail
 *   → tb_produksi → tb_produksi_detail
 *   → tb_item_out → tb_item_out_detail
 *   → tb_pembelian_bahan → tb_pembelian_bahan_detail
 *   → tb_shift → tb_kas_kecil → tb_pesanan
 *   → tb_hasil_apriori → tb_frequent_itemset → tb_association_rules
 *   → tb_user_unit_usaha (pivot)
 */
return new class extends Migration
{
    public function up(): void
    {
        // ── 1. Unit Usaha ─────────────────────────────────────────────────
        Schema::create('tb_unit_usaha', function (Blueprint $table) {
            $table->increments('id_unit');
            $table->string('nama_unit', 150);
            $table->text('deskripsi')->nullable();
            $table->tinyInteger('status')->default(1);
            $table->timestamps();
        });

        // ── 2. Users ──────────────────────────────────────────────────────
        Schema::create('tb_users', function (Blueprint $table) {
            $table->increments('id_user');
            $table->string('username', 50)->nullable()->unique();
            $table->string('nama', 100);
            $table->string('jabatan', 100)->nullable();
            $table->text('alamat')->nullable();
            $table->string('telpon', 20)->nullable();
            $table->date('tanggal_masuk')->nullable();
            $table->text('keterangan')->nullable();
            $table->string('email', 100)->unique();
            $table->string('password', 255);
            $table->enum('role', ['manajer', 'kasir', 'gudang'])->default('kasir');
            $table->string('foto', 255)->nullable();
            $table->string('foto_profil', 255)->nullable();
            $table->tinyInteger('status')->default(1);
            $table->string('remember_token', 100)->nullable();
            $table->timestamps();
        });

        // ── 3. Pivot: User ↔ Unit Usaha ───────────────────────────────────
        Schema::create('tb_user_unit_usaha', function (Blueprint $table) {
            $table->increments('id');
            $table->unsignedInteger('id_user');
            $table->unsignedInteger('id_unit');
            $table->string('jabatan', 100)->nullable();
            $table->timestamps();

            $table->unique(['id_user', 'id_unit']);
            $table->foreign('id_user')->references('id_user')->on('tb_users')->cascadeOnDelete();
            $table->foreign('id_unit')->references('id_unit')->on('tb_unit_usaha')->cascadeOnDelete();
        });

        // ── 4. Kategori ───────────────────────────────────────────────────
        Schema::create('tb_kategori', function (Blueprint $table) {
            $table->increments('id_kategori');
            $table->string('nama_kategori', 100);
            $table->string('fungsi', 50)->default('menu'); // 'menu' | 'bahan'
            $table->text('deskripsi')->nullable();
            $table->tinyInteger('status')->default(1);
            $table->timestamps();
        });

        // ── 5. Menu ───────────────────────────────────────────────────────
        Schema::create('tb_menu', function (Blueprint $table) {
            $table->increments('id_menu');
            $table->unsignedInteger('id_kategori');
            $table->string('kode_menu', 20)->unique();
            $table->string('nama_menu', 150);
            $table->text('deskripsi')->nullable();
            $table->decimal('harga', 12, 2);
            $table->string('foto', 255)->nullable();
            $table->enum('status', ['tersedia', 'habis', 'nonaktif'])->default('tersedia');
            $table->timestamps();

            $table->foreign('id_kategori')->references('id_kategori')->on('tb_kategori')->restrictOnDelete();
        });

        // ── 6. Pelanggan ──────────────────────────────────────────────────
        Schema::create('tb_pelanggan', function (Blueprint $table) {
            $table->increments('id_pelanggan');
            $table->string('nama_pelanggan', 100);
            $table->string('telpon', 20);
            $table->string('email', 100)->nullable();
            $table->text('alamat')->nullable();
            $table->text('keterangan')->nullable();
            $table->tinyInteger('status')->default(1);
            $table->timestamps();
        });

        // ── 7. Master: Bank ───────────────────────────────────────────────
        Schema::create('tb_bank', function (Blueprint $table) {
            $table->increments('id_bank');
            $table->string('nama_bank', 100);
            $table->enum('fungsi', ['kasir', 'office'])->default('kasir');
            $table->text('keterangan')->nullable();
            $table->tinyInteger('status')->default(1);
            $table->timestamps();
        });

        // ── 8. Master: Tipe Penjualan ─────────────────────────────────────
        Schema::create('tb_tipe_penjualan', function (Blueprint $table) {
            $table->increments('id_tipe');
            $table->string('nama_tipe', 100);
            $table->string('kategori', 100)->nullable();
            $table->text('keterangan')->nullable();
            $table->tinyInteger('status')->default(1);
            $table->timestamps();
        });

        // ── 9. Master: Diskon ─────────────────────────────────────────────
        Schema::create('tb_diskon', function (Blueprint $table) {
            $table->increments('id_diskon');
            $table->string('nama_diskon', 100);
            $table->enum('tipe', ['persen', 'nominal'])->default('persen');
            $table->decimal('nilai', 12, 2)->default(0);
            $table->text('keterangan')->nullable();
            $table->tinyInteger('status')->default(1);
            $table->timestamps();
        });

        // ── 10. Bahan Baku ────────────────────────────────────────────────
        Schema::create('tb_bahan_baku', function (Blueprint $table) {
            $table->increments('id_bahan');
            $table->string('nama_item', 150);
            $table->unsignedInteger('id_kategori')->nullable();
            $table->string('satuan', 50)->default('Pcs');
            $table->string('pembelian', 50)->default('Semua');
            $table->string('lokasi', 50)->default('Outlet');
            $table->string('tipe_transaksi', 80)->default('Waste & Reject');
            $table->tinyInteger('status')->default(1);
            $table->timestamps();

            $table->foreign('id_kategori')->references('id_kategori')->on('tb_kategori')->nullOnDelete();
        });

        // ── 11. Transaksi ─────────────────────────────────────────────────
        Schema::create('tb_transaksi', function (Blueprint $table) {
            $table->increments('id_transaksi');
            $table->string('kode_transaksi', 30)->unique();
            $table->unsignedInteger('id_user');
            $table->unsignedInteger('id_pelanggan')->nullable();
            $table->string('tipe_penjualan', 50)->default('DINE IN');
            $table->unsignedInteger('id_unit')->nullable();
            $table->decimal('total_harga', 14, 2)->default(0);
            $table->decimal('diskon', 12, 2)->default(0);
            $table->decimal('total_bayar', 14, 2)->default(0);
            $table->enum('metode_bayar', ['tunai', 'transfer', 'qris', 'debit', 'kredit'])->default('tunai');
            $table->decimal('uang_bayar', 14, 2)->nullable();
            $table->decimal('kembalian', 14, 2)->nullable();
            $table->text('catatan')->nullable();
            $table->enum('status', ['pending', 'selesai', 'dibatalkan'])->default('selesai');
            $table->dateTime('tanggal_transaksi');
            $table->timestamps();

            $table->foreign('id_user')->references('id_user')->on('tb_users')->restrictOnDelete();
            $table->foreign('id_pelanggan')->references('id_pelanggan')->on('tb_pelanggan')->nullOnDelete();
            $table->foreign('id_unit')->references('id_unit')->on('tb_unit_usaha')->nullOnDelete();
            $table->index('tanggal_transaksi');
            $table->index('status');
        });

        // ── 12. Detail Transaksi ──────────────────────────────────────────
        Schema::create('tb_detail_transaksi', function (Blueprint $table) {
            $table->increments('id_detail');
            $table->unsignedInteger('id_transaksi');
            $table->unsignedInteger('id_menu');
            $table->string('nama_menu', 150);
            $table->decimal('harga_satuan', 12, 2);
            $table->unsignedInteger('jumlah')->default(1);
            $table->decimal('subtotal', 14, 2);
            $table->string('catatan_item', 255)->nullable();
            $table->timestamp('created_at')->nullable();

            $table->foreign('id_transaksi')->references('id_transaksi')->on('tb_transaksi')->cascadeOnDelete();
            $table->foreign('id_menu')->references('id_menu')->on('tb_menu')->restrictOnDelete();
            $table->index('id_transaksi');
            $table->index('id_menu');
        });

        // ── 13. Supplier ──────────────────────────────────────────────────
        Schema::create('tb_supplier', function (Blueprint $table) {
            $table->increments('id_supplier');
            $table->string('nama_supplier', 150);
            $table->string('telpon', 30)->nullable();
            $table->text('alamat')->nullable();
            $table->text('keterangan')->nullable();
            $table->tinyInteger('status')->default(1);
            $table->timestamps();
        });

        // ── 14. Stok Bahan ────────────────────────────────────────────────
        Schema::create('tb_stok_bahan', function (Blueprint $table) {
            $table->increments('id_stok');
            $table->unsignedInteger('id_bahan');
            $table->unsignedInteger('id_unit')->nullable();
            $table->decimal('hpp', 14, 2)->default(0);
            $table->decimal('limit_stok', 12, 3)->default(0);
            $table->decimal('stok_last', 12, 3)->default(0);
            $table->decimal('qty_masuk', 12, 3)->default(0);
            $table->decimal('qty_keluar', 12, 3)->default(0);
            $table->decimal('qty_waste', 12, 3)->default(0);
            $table->decimal('qty_stok', 12, 3)->default(0);
            $table->date('tanggal_snapshot')->nullable();
            $table->timestamps();

            $table->unique(['id_bahan', 'id_unit']);
            $table->foreign('id_bahan')->references('id_bahan')->on('tb_bahan_baku')->cascadeOnDelete();
            $table->foreign('id_unit')->references('id_unit')->on('tb_unit_usaha')->nullOnDelete();
        });

        // ── 15. Permintaan Bahan ──────────────────────────────────────────
        Schema::create('tb_permintaan_bahan', function (Blueprint $table) {
            $table->increments('id_permintaan');
            $table->string('nomor', 40)->unique();
            $table->date('tanggal');
            $table->unsignedInteger('id_unit');
            $table->string('factory', 100)->nullable();
            $table->unsignedInteger('id_user');
            $table->text('keterangan')->nullable();
            $table->enum('status', ['draft', 'pending', 'approved', 'selesai', 'batal'])->default('pending');
            $table->timestamps();

            $table->foreign('id_unit')->references('id_unit')->on('tb_unit_usaha');
            $table->foreign('id_user')->references('id_user')->on('tb_users');
        });

        Schema::create('tb_permintaan_bahan_detail', function (Blueprint $table) {
            $table->increments('id_detail');
            $table->unsignedInteger('id_permintaan');
            $table->unsignedInteger('id_bahan');
            $table->decimal('qty_diminta', 12, 3);
            $table->decimal('qty_disetujui', 12, 3)->default(0);

            $table->foreign('id_permintaan')->references('id_permintaan')->on('tb_permintaan_bahan')->cascadeOnDelete();
            $table->foreign('id_bahan')->references('id_bahan')->on('tb_bahan_baku');
        });

        // ── 16. Produksi ──────────────────────────────────────────────────
        Schema::create('tb_produksi', function (Blueprint $table) {
            $table->increments('id_produksi');
            $table->string('nomor', 40)->unique();
            $table->date('tanggal');
            $table->unsignedInteger('id_unit')->nullable();
            $table->enum('shift', ['pagi', 'sore', 'all'])->default('all');
            $table->unsignedInteger('id_kategori')->nullable();
            $table->unsignedInteger('id_user');
            $table->text('keterangan')->nullable();
            $table->timestamps();

            $table->foreign('id_unit')->references('id_unit')->on('tb_unit_usaha')->nullOnDelete();
            $table->foreign('id_kategori')->references('id_kategori')->on('tb_kategori')->nullOnDelete();
            $table->foreign('id_user')->references('id_user')->on('tb_users');
        });

        Schema::create('tb_produksi_detail', function (Blueprint $table) {
            $table->increments('id_detail');
            $table->unsignedInteger('id_produksi');
            $table->unsignedInteger('id_bahan');
            $table->decimal('qty', 12, 3);

            $table->foreign('id_produksi')->references('id_produksi')->on('tb_produksi')->cascadeOnDelete();
            $table->foreign('id_bahan')->references('id_bahan')->on('tb_bahan_baku');
        });

        // ── 17. Item Out ──────────────────────────────────────────────────
        Schema::create('tb_item_out', function (Blueprint $table) {
            $table->increments('id_item_out');
            $table->string('nomor', 40)->unique();
            $table->date('tanggal');
            $table->unsignedInteger('id_unit')->nullable();
            $table->unsignedInteger('id_user');
            $table->text('keterangan')->nullable();
            $table->timestamps();

            $table->foreign('id_unit')->references('id_unit')->on('tb_unit_usaha')->nullOnDelete();
            $table->foreign('id_user')->references('id_user')->on('tb_users');
        });

        Schema::create('tb_item_out_detail', function (Blueprint $table) {
            $table->increments('id_detail');
            $table->unsignedInteger('id_item_out');
            $table->unsignedInteger('id_bahan');
            $table->decimal('qty', 12, 3);

            $table->foreign('id_item_out')->references('id_item_out')->on('tb_item_out')->cascadeOnDelete();
            $table->foreign('id_bahan')->references('id_bahan')->on('tb_bahan_baku');
        });

        // ── 18. Pembelian Bahan ───────────────────────────────────────────
        Schema::create('tb_pembelian_bahan', function (Blueprint $table) {
            $table->increments('id_pembelian');
            $table->string('nomor', 40)->unique();
            $table->date('tanggal');
            $table->unsignedInteger('id_unit')->nullable();
            $table->unsignedInteger('id_supplier')->nullable();
            $table->decimal('diskon', 14, 2)->default(0);
            $table->decimal('biaya', 14, 2)->default(0);
            $table->decimal('total', 14, 2)->default(0);
            $table->string('pembayaran', 50)->default('Tunai');
            $table->unsignedInteger('id_user');
            $table->text('keterangan')->nullable();
            $table->timestamps();

            $table->foreign('id_unit')->references('id_unit')->on('tb_unit_usaha')->nullOnDelete();
            $table->foreign('id_supplier')->references('id_supplier')->on('tb_supplier')->nullOnDelete();
            $table->foreign('id_user')->references('id_user')->on('tb_users');
        });

        Schema::create('tb_pembelian_bahan_detail', function (Blueprint $table) {
            $table->increments('id_detail');
            $table->unsignedInteger('id_pembelian');
            $table->unsignedInteger('id_bahan');
            $table->decimal('qty', 12, 3);
            $table->decimal('harga_satuan', 14, 2);
            $table->decimal('subtotal', 14, 2);

            $table->foreign('id_pembelian')->references('id_pembelian')->on('tb_pembelian_bahan')->cascadeOnDelete();
            $table->foreign('id_bahan')->references('id_bahan')->on('tb_bahan_baku');
        });

        // ── 19. Shift ─────────────────────────────────────────────────────
        Schema::create('tb_shift', function (Blueprint $table) {
            $table->increments('id_shift');
            $table->unsignedInteger('id_unit')->nullable();
            $table->unsignedInteger('id_user');
            $table->dateTime('waktu_mulai');
            $table->dateTime('waktu_selesai')->nullable();
            $table->decimal('saldo_awal', 14, 2)->default(0);
            $table->decimal('saldo_akhir', 14, 2)->nullable();
            $table->decimal('penjualan', 14, 2)->default(0);
            $table->decimal('total_pesanan', 14, 2)->default(0);
            $table->decimal('total_kas_kecil', 14, 2)->default(0);
            $table->text('keterangan')->nullable();
            $table->enum('status', ['open', 'closed'])->default('open');
            $table->timestamps();

            $table->foreign('id_unit')->references('id_unit')->on('tb_unit_usaha')->nullOnDelete();
            $table->foreign('id_user')->references('id_user')->on('tb_users')->restrictOnDelete();
        });

        // ── 20. Kas Kecil ─────────────────────────────────────────────────
        Schema::create('tb_kas_kecil', function (Blueprint $table) {
            $table->increments('id_kas_kecil');
            $table->unsignedInteger('id_shift')->nullable();
            $table->unsignedInteger('id_unit')->nullable();
            $table->string('nama_transaksi', 150);
            $table->string('bank', 80)->nullable();
            $table->string('akun', 80)->nullable();
            $table->decimal('nominal', 14, 2);
            $table->text('keterangan')->nullable();
            $table->unsignedInteger('id_user')->nullable();
            $table->timestamps();

            $table->foreign('id_shift')->references('id_shift')->on('tb_shift')->nullOnDelete();
            $table->foreign('id_unit')->references('id_unit')->on('tb_unit_usaha')->nullOnDelete();
            $table->foreign('id_user')->references('id_user')->on('tb_users')->nullOnDelete();
        });

        // ── 21. Pesanan ───────────────────────────────────────────────────
        Schema::create('tb_pesanan', function (Blueprint $table) {
            $table->increments('id_pesanan');
            $table->string('kode_pesanan', 40)->unique();
            $table->unsignedInteger('id_unit')->nullable();
            $table->unsignedInteger('id_user')->nullable();
            $table->string('customer', 100)->nullable();
            $table->date('tanggal_pesan');
            $table->decimal('tagihan', 14, 2)->default(0);
            $table->text('keterangan')->nullable();
            $table->enum('status', ['open', 'done', 'cancelled'])->default('open');
            $table->timestamps();

            $table->foreign('id_unit')->references('id_unit')->on('tb_unit_usaha')->nullOnDelete();
            $table->foreign('id_user')->references('id_user')->on('tb_users')->nullOnDelete();
        });

        // ── 22. Hasil Apriori ─────────────────────────────────────────────
        Schema::create('tb_hasil_apriori', function (Blueprint $table) {
            $table->increments('id_hasil');
            $table->string('session_id', 100)->nullable()->unique();
            $table->string('judul_analisis', 200)->nullable();
            $table->decimal('min_support', 5, 2);
            $table->decimal('min_confidence', 5, 2);
            $table->date('tanggal_mulai');
            $table->date('tanggal_selesai');
            $table->unsignedInteger('total_transaksi')->default(0);
            $table->unsignedInteger('total_itemset')->default(0);
            $table->unsignedInteger('total_rules')->default(0);
            $table->unsignedInteger('created_by');
            $table->timestamp('created_at')->nullable();
            $table->timestamp('updated_at')->nullable();

            $table->foreign('created_by')->references('id_user')->on('tb_users')->restrictOnDelete();
        });

        // ── 23. Frequent Itemset ──────────────────────────────────────────
        Schema::create('tb_frequent_itemset', function (Blueprint $table) {
            $table->increments('id_itemset');
            $table->unsignedInteger('id_hasil');
            $table->unsignedTinyInteger('level_k');
            $table->text('itemset');
            $table->text('nama_itemset');
            $table->unsignedInteger('jumlah_muncul');
            $table->decimal('nilai_support', 8, 4);
            $table->decimal('support_persen', 6, 2);

            $table->foreign('id_hasil')->references('id_hasil')->on('tb_hasil_apriori')->cascadeOnDelete();
            $table->index('id_hasil');
            $table->index('level_k');
        });

        // ── 24. Association Rules ─────────────────────────────────────────
        Schema::create('tb_association_rules', function (Blueprint $table) {
            $table->increments('id_rule');
            $table->unsignedInteger('id_hasil');
            $table->text('antecedent');
            $table->text('consequent');
            $table->text('antecedent_id');
            $table->text('consequent_id');
            $table->decimal('support', 8, 4);
            $table->decimal('confidence', 8, 4);
            $table->decimal('lift_ratio', 10, 4);
            $table->decimal('support_persen', 6, 2);
            $table->decimal('confidence_persen', 6, 2);

            $table->foreign('id_hasil')->references('id_hasil')->on('tb_hasil_apriori')->cascadeOnDelete();
            $table->index('id_hasil');
            $table->index('confidence');
            $table->index('lift_ratio');
        });

        // ── Set engine InnoDB & charset ───────────────────────────────────
        $tables = [
            'tb_unit_usaha', 'tb_users', 'tb_user_unit_usaha', 'tb_kategori',
            'tb_menu', 'tb_pelanggan', 'tb_bank', 'tb_tipe_penjualan', 'tb_diskon',
            'tb_bahan_baku', 'tb_transaksi', 'tb_detail_transaksi', 'tb_supplier',
            'tb_stok_bahan', 'tb_permintaan_bahan', 'tb_permintaan_bahan_detail',
            'tb_produksi', 'tb_produksi_detail', 'tb_item_out', 'tb_item_out_detail',
            'tb_pembelian_bahan', 'tb_pembelian_bahan_detail', 'tb_shift',
            'tb_kas_kecil', 'tb_pesanan', 'tb_hasil_apriori', 'tb_frequent_itemset',
            'tb_association_rules',
        ];
        foreach ($tables as $table) {
            DB::statement("ALTER TABLE {$table} ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");
        }
    }

    public function down(): void
    {
        // Drop dalam urutan terbalik (child dulu, baru parent)
        Schema::dropIfExists('tb_association_rules');
        Schema::dropIfExists('tb_frequent_itemset');
        Schema::dropIfExists('tb_hasil_apriori');
        Schema::dropIfExists('tb_pesanan');
        Schema::dropIfExists('tb_kas_kecil');
        Schema::dropIfExists('tb_shift');
        Schema::dropIfExists('tb_pembelian_bahan_detail');
        Schema::dropIfExists('tb_pembelian_bahan');
        Schema::dropIfExists('tb_item_out_detail');
        Schema::dropIfExists('tb_item_out');
        Schema::dropIfExists('tb_produksi_detail');
        Schema::dropIfExists('tb_produksi');
        Schema::dropIfExists('tb_permintaan_bahan_detail');
        Schema::dropIfExists('tb_permintaan_bahan');
        Schema::dropIfExists('tb_stok_bahan');
        Schema::dropIfExists('tb_supplier');
        Schema::dropIfExists('tb_detail_transaksi');
        Schema::dropIfExists('tb_transaksi');
        Schema::dropIfExists('tb_bahan_baku');
        Schema::dropIfExists('tb_diskon');
        Schema::dropIfExists('tb_tipe_penjualan');
        Schema::dropIfExists('tb_bank');
        Schema::dropIfExists('tb_pelanggan');
        Schema::dropIfExists('tb_menu');
        Schema::dropIfExists('tb_kategori');
        Schema::dropIfExists('tb_user_unit_usaha');
        Schema::dropIfExists('tb_users');
        Schema::dropIfExists('tb_unit_usaha');
    }
};
