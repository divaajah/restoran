<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class PembelianBahan extends Model
{
    protected $table = 'tb_pembelian_bahan';

    protected $primaryKey = 'id_pembelian';

    protected $fillable = [
        'nomor', 'tanggal', 'id_unit', 'id_supplier', 'diskon', 'biaya',
        'total', 'pembayaran', 'id_user', 'keterangan',
    ];

    protected function casts(): array
    {
        return [
            'tanggal' => 'date',
            'diskon' => 'decimal:2',
            'biaya' => 'decimal:2',
            'total' => 'decimal:2',
        ];
    }

    public function unit(): BelongsTo
    {
        return $this->belongsTo(UnitUsaha::class, 'id_unit', 'id_unit');
    }

    public function supplier(): BelongsTo
    {
        return $this->belongsTo(Supplier::class, 'id_supplier', 'id_supplier');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'id_user', 'id_user');
    }

    public function details(): HasMany
    {
        return $this->hasMany(PembelianBahanDetail::class, 'id_pembelian', 'id_pembelian');
    }
}
