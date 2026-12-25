<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Kasir mendukung beberapa pembayaran dalam satu nota (split payment):
 * mis. Bank BCA 150.000 + Tunai 60.000, masing-masing dengan nomor
 * transaksi / nomor bukti sendiri. Kolom tb_transaksi hanya menyimpan
 * satu metode bayar, jadi rincian per pembayaran disimpan di sini.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tb_transaksi_pembayaran', function (Blueprint $table) {
            $table->increments('id_pembayaran');
            $table->unsignedInteger('id_transaksi');
            $table->unsignedInteger('id_bank')->nullable();
            $table->string('jenis', 50);
            $table->decimal('nominal', 14, 2)->default(0);
            $table->string('nomor_transaksi', 100)->nullable();
            $table->string('nomor_bukti', 100)->nullable();
            $table->timestamps();

            $table->foreign('id_transaksi')->references('id_transaksi')->on('tb_transaksi')->cascadeOnDelete();
            $table->foreign('id_bank')->references('id_bank')->on('tb_bank')->nullOnDelete();
            $table->index('id_transaksi');
        });

        // Pelanggan walk-in di kasir hanya dicatat namanya, nomor telpon opsional.
        Schema::table('tb_pelanggan', function (Blueprint $table) {
            $table->string('telpon', 20)->nullable()->change();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tb_transaksi_pembayaran');

        Schema::table('tb_pelanggan', function (Blueprint $table) {
            $table->string('telpon', 20)->nullable(false)->change();
        });
    }
};
