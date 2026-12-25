<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Transaksi extends Model
{
    protected $table = 'tb_transaksi';

    protected $primaryKey = 'id_transaksi';

    public $incrementing = true;

    protected $keyType = 'int';

    public function getRouteKeyName(): string
    {
        return 'id_transaksi';
    }

    protected $fillable = [
        'kode_transaksi',
        'id_user',
        'id_pelanggan',
        'tipe_penjualan',
        'id_unit',
        'total_harga',
        'diskon',
        'total_bayar',
        'metode_bayar',
        'uang_bayar',
        'kembalian',
        'catatan',
        'status',
        'tanggal_transaksi',
    ];

    protected function casts(): array
    {
        return [
            'total_harga' => 'decimal:2',
            'diskon' => 'decimal:2',
            'total_bayar' => 'decimal:2',
            'uang_bayar' => 'decimal:2',
            'kembalian' => 'decimal:2',
            'tanggal_transaksi' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'id_user', 'id_user');
    }

    public function pelanggan(): BelongsTo
    {
        return $this->belongsTo(Pelanggan::class, 'id_pelanggan', 'id_pelanggan');
    }

    public function unitUsaha(): BelongsTo
    {
        return $this->belongsTo(UnitUsaha::class, 'id_unit', 'id_unit');
    }

    public function detailTransaksi(): HasMany
    {
        return $this->hasMany(DetailTransaksi::class, 'id_transaksi', 'id_transaksi');
    }

    /**
     * Rincian pembayaran (mendukung beberapa metode dalam satu nota).
     */
    public function pembayarans(): HasMany
    {
        return $this->hasMany(TransaksiPembayaran::class, 'id_transaksi', 'id_transaksi');
    }
}
