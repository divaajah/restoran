<?php

use App\Http\Controllers\Admin\KategoriController;
use App\Http\Controllers\Admin\MenuController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Kasir\AktifitasController;
use App\Http\Controllers\Kasir\KasKecilController;
use App\Http\Controllers\Kasir\PesananController;
use App\Http\Controllers\Kasir\PosLaporanController;
use App\Http\Controllers\Kasir\PosController;
use App\Http\Controllers\Kasir\ShiftController;
use App\Http\Controllers\Kasir\TransaksiController;
use App\Http\Controllers\Manajer\AprioriController;
use App\Http\Controllers\Manajer\LaporanController;
use App\Http\Controllers\Master\BahanBakuController;
use App\Http\Controllers\Master\BankController;
use App\Http\Controllers\Master\DiskonController;
use App\Http\Controllers\Master\TipePenjualanController;
use App\Http\Controllers\Gudang\ItemOutController;
use App\Http\Controllers\Gudang\PembelianBahanController;
use App\Http\Controllers\Gudang\PermintaanBahanController;
use App\Http\Controllers\Gudang\ProduksiController;
use App\Http\Controllers\Gudang\StockBahanController;
use App\Http\Controllers\Gudang\StockOpnameController;
use App\Http\Controllers\Gudang\SupplierController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route(Auth::check() ? 'dashboard' : 'login');
});

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
});

Route::post('/logout', [AuthController::class, 'logout'])
    ->name('logout')
    ->middleware('auth');

Route::middleware(['auth', 'active'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::get('/profile', [ProfileController::class, 'index'])->name('profile.index');
    Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::post('/profile/foto', [ProfileController::class, 'updateFoto'])->name('profile.foto');
    Route::get('/profile/qr/download', [ProfileController::class, 'downloadQr'])->name('profile.qr.download');

    Route::middleware('role:manajer')->group(function () {
        Route::resource('users', UserController::class)->except(['show']);
        Route::patch('users/{user}/toggle-status', [UserController::class, 'toggleStatus'])->name('users.toggle-status');
    });

    Route::middleware('role:manajer,gudang')->group(function () {
        Route::post('kategori/bulk-destroy', [KategoriController::class, 'bulkDestroy'])->name('kategori.bulk-destroy');
        Route::resource('kategori', KategoriController::class)->except(['create', 'show', 'edit']);
        Route::prefix('master')->name('master.')->group(function () {
            Route::post('bahan-baku/bulk-destroy', [BahanBakuController::class, 'bulkDestroy'])->name('bahan-baku.bulk-destroy');
            Route::get('bahan-baku', [BahanBakuController::class, 'index'])->name('bahan-baku.index');
            Route::post('bahan-baku', [BahanBakuController::class, 'store'])->name('bahan-baku.store');
            Route::put('bahan-baku/{id}', [BahanBakuController::class, 'update'])->name('bahan-baku.update');
            Route::delete('bahan-baku/{id}', [BahanBakuController::class, 'destroy'])->name('bahan-baku.destroy');
        });
    });

    Route::middleware('role:manajer')->group(function () {
        Route::resource('menu', MenuController::class)->except(['show']);

        Route::prefix('master')->name('master.')->group(function () {
            Route::post('bank/bulk-destroy', [BankController::class, 'bulkDestroy'])->name('bank.bulk-destroy');
            Route::get('bank', [BankController::class, 'index'])->name('bank.index');
            Route::post('bank', [BankController::class, 'store'])->name('bank.store');
            Route::put('bank/{id}', [BankController::class, 'update'])->name('bank.update');
            Route::delete('bank/{id}', [BankController::class, 'destroy'])->name('bank.destroy');

            Route::post('tipe-penjualan/bulk-destroy', [TipePenjualanController::class, 'bulkDestroy'])->name('tipe-penjualan.bulk-destroy');
            Route::get('tipe-penjualan', [TipePenjualanController::class, 'index'])->name('tipe-penjualan.index');
            Route::post('tipe-penjualan', [TipePenjualanController::class, 'store'])->name('tipe-penjualan.store');
            Route::put('tipe-penjualan/{id}', [TipePenjualanController::class, 'update'])->name('tipe-penjualan.update');
            Route::delete('tipe-penjualan/{id}', [TipePenjualanController::class, 'destroy'])->name('tipe-penjualan.destroy');

            Route::post('diskon/bulk-destroy', [DiskonController::class, 'bulkDestroy'])->name('diskon.bulk-destroy');
            Route::get('diskon', [DiskonController::class, 'index'])->name('diskon.index');
            Route::post('diskon', [DiskonController::class, 'store'])->name('diskon.store');
            Route::put('diskon/{id}', [DiskonController::class, 'update'])->name('diskon.update');
            Route::delete('diskon/{id}', [DiskonController::class, 'destroy'])->name('diskon.destroy');
        });


    });

    Route::middleware('role:manajer')->group(function () {
        Route::get('/analisis', [AprioriController::class, 'index'])->name('analisis.index');
        Route::post('/analisis/proses', [AprioriController::class, 'proses'])->name('analisis.proses');
        Route::get('/analisis/{id}', [AprioriController::class, 'show'])->name('analisis.show');
        Route::get('/analisis/{id}/export', [AprioriController::class, 'export'])->name('analisis.export');
        Route::get('/laporan', [LaporanController::class, 'index'])->name('laporan.index');
        Route::get('/laporan/export', [LaporanController::class, 'exportPenjualan'])->name('laporan.export');
    });

    Route::middleware('role:manajer,kasir')->group(function () {
        Route::get('/pos/kasir', [PosController::class, 'index'])->name('pos.kasir');
        Route::post('/pos/kasir', [PosController::class, 'store'])->name('pos.store');
        Route::post('/pos/pelanggan', [PosController::class, 'storePelanggan'])->name('pos.pelanggan.store');
        Route::get('/pos/struk/{id}', [PosController::class, 'struk'])->name('pos.struk');

        Route::get('/pos/pesanan', [PesananController::class, 'index'])->name('pos.pesanan.index');
        Route::post('/pos/pesanan', [PesananController::class, 'store'])->name('pos.pesanan.store');
        Route::patch('/pos/pesanan/{id}/done', fn (int $id) => app(PesananController::class)->updateStatus($id, 'done'))->name('pos.pesanan.done');

        Route::get('/pos/aktifitas', [AktifitasController::class, 'index'])->name('pos.aktifitas.index');
        Route::get('/pos/aktifitas/export', [AktifitasController::class, 'export'])->name('pos.aktifitas.export');
        Route::get('/pos/shift', [ShiftController::class, 'index'])->name('pos.shift.index');
        Route::get('/pos/shift/cetak', [ShiftController::class, 'cetak'])->name('pos.shift.cetak');
        Route::post('/pos/shift/buka', [ShiftController::class, 'buka'])->name('pos.shift.buka');
        Route::post('/pos/shift/tutup', [ShiftController::class, 'tutup'])->name('pos.shift.tutup');

        Route::get('/pos/kas-kecil', [KasKecilController::class, 'index'])->name('pos.kas-kecil.index');
        Route::post('/pos/kas-kecil', [KasKecilController::class, 'store'])->name('pos.kas-kecil.store');
        Route::delete('/pos/kas-kecil/{id}', [KasKecilController::class, 'destroy'])->name('pos.kas-kecil.destroy');

        Route::prefix('pos/laporan')->name('pos.laporan.')->group(function () {
            Route::get('penjualan', [PosLaporanController::class, 'penjualan'])->name('penjualan');
            Route::get('penjualan/export', [PosLaporanController::class, 'exportPenjualan'])->name('penjualan.export');
            Route::get('shift', [PosLaporanController::class, 'shift'])->name('shift');
            Route::get('shift/export', [PosLaporanController::class, 'exportShift'])->name('shift.export');
            Route::get('riwayat', [TransaksiController::class, 'index'])->name('riwayat');
        });

        Route::get('/transaksi/baru', fn () => redirect()->route('pos.kasir'))->name('transaksi.create');
        Route::post('/transaksi/simpan', [PosController::class, 'store'])->name('transaksi.store');
    });

    Route::middleware('role:manajer,gudang')->prefix('gudang')->name('gudang.')->group(function () {
        Route::get('/stock-bahan', [StockBahanController::class, 'index'])->name('stock-bahan.index');
        Route::get('/stock-bahan/export', [StockBahanController::class, 'export'])->name('stock-bahan.export');
        Route::patch('/stock-bahan/{id}/limit', [StockBahanController::class, 'updateLimit'])->name('stock-bahan.limit');

        Route::get('/permintaan', [PermintaanBahanController::class, 'index'])->name('permintaan.index');
        Route::get('/permintaan/create', [PermintaanBahanController::class, 'create'])->name('permintaan.create');
        Route::post('/permintaan', [PermintaanBahanController::class, 'store'])->name('permintaan.store');
        Route::get('/permintaan/{id}', [PermintaanBahanController::class, 'show'])->name('permintaan.show');
        Route::get('/permintaan/{id}/edit', [PermintaanBahanController::class, 'edit'])->name('permintaan.edit');
        Route::put('/permintaan/{id}', [PermintaanBahanController::class, 'update'])->name('permintaan.update');
        Route::delete('/permintaan/{id}', [PermintaanBahanController::class, 'destroy'])->name('permintaan.destroy');
        Route::post('/permintaan/{id}/approve', [PermintaanBahanController::class, 'approve'])->name('permintaan.approve');
        Route::post('/permintaan/{id}/selesai', [PermintaanBahanController::class, 'selesai'])->name('permintaan.selesai');

        Route::get('/produksi', [ProduksiController::class, 'index'])->name('produksi.index');
        Route::get('/produksi/create', [ProduksiController::class, 'create'])->name('produksi.create');
        Route::post('/produksi', [ProduksiController::class, 'store'])->name('produksi.store');
        Route::get('/produksi/{id}/edit', [ProduksiController::class, 'edit'])->name('produksi.edit');
        Route::put('/produksi/{id}', [ProduksiController::class, 'update'])->name('produksi.update');
        Route::delete('/produksi/{id}', [ProduksiController::class, 'destroy'])->name('produksi.destroy');

        Route::get('/item-out', [ItemOutController::class, 'index'])->name('item-out.index');
        Route::get('/item-out/create', [ItemOutController::class, 'create'])->name('item-out.create');
        Route::post('/item-out', [ItemOutController::class, 'store'])->name('item-out.store');
        Route::get('/item-out/{id}/edit', [ItemOutController::class, 'edit'])->name('item-out.edit');
        Route::put('/item-out/{id}', [ItemOutController::class, 'update'])->name('item-out.update');
        Route::delete('/item-out/{id}', [ItemOutController::class, 'destroy'])->name('item-out.destroy');

        Route::get('/pembelian', [PembelianBahanController::class, 'index'])->name('pembelian.index');
        Route::get('/pembelian/export', [PembelianBahanController::class, 'export'])->name('pembelian.export');
        Route::get('/pembelian/create', [PembelianBahanController::class, 'create'])->name('pembelian.create');
        Route::post('/pembelian', [PembelianBahanController::class, 'store'])->name('pembelian.store');
        Route::get('/pembelian/{id}/edit', [PembelianBahanController::class, 'edit'])->name('pembelian.edit');
        Route::put('/pembelian/{id}', [PembelianBahanController::class, 'update'])->name('pembelian.update');
        Route::delete('/pembelian/{id}', [PembelianBahanController::class, 'destroy'])->name('pembelian.destroy');

        Route::get('/opname-bahan', [StockOpnameController::class, 'indexBahan'])->name('opname-bahan.index');
        Route::get('/opname-bahan/create', [StockOpnameController::class, 'createBahan'])->name('opname-bahan.create');
        Route::post('/opname-bahan', [StockOpnameController::class, 'storeBahan'])->name('opname-bahan.store');

        Route::get('/opname-item', [StockOpnameController::class, 'indexItem'])->name('opname-item.index');
        Route::get('/opname-item/create', [StockOpnameController::class, 'createItem'])->name('opname-item.create');
        Route::post('/opname-item', [StockOpnameController::class, 'storeItem'])->name('opname-item.store');

        Route::get('/supplier', [SupplierController::class, 'index'])->name('supplier.index');
        Route::post('/supplier', [SupplierController::class, 'store'])->name('supplier.store');
        Route::put('/supplier/{id}', [SupplierController::class, 'update'])->name('supplier.update');
        Route::delete('/supplier/{id}', [SupplierController::class, 'destroy'])->name('supplier.destroy');
    });

    Route::get('/transaksi', [TransaksiController::class, 'index'])->name('transaksi.index');
    Route::get('/transaksi/export', [TransaksiController::class, 'export'])->name('transaksi.export');
    Route::get('/transaksi/{id}', [TransaksiController::class, 'show'])->name('transaksi.show');
    Route::post('/transaksi/{id}/void', [TransaksiController::class, 'void'])
        ->name('transaksi.void')
        ->middleware('role:manajer');
});
