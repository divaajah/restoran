<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class StokBahan extends Model
{
    protected $table = 'tb_stok_bahan';

    protected $primaryKey = 'id_stok';

    protected $fillable = [
        'id_bahan', 'id_unit', 'hpp', 'limit_stok', 'stok_last',
        'qty_masuk', 'qty_keluar', 'qty_waste', 'qty_stok', 'tanggal_snapshot',
    ];

    protected function casts(): array
    {
        return [
            'hpp' => 'decimal:2',
            'limit_stok' => 'decimal:3',
            'stok_last' => 'decimal:3',
            'qty_masuk' => 'decimal:3',
            'qty_keluar' => 'decimal:3',
            'qty_waste' => 'decimal:3',
            'qty_stok' => 'decimal:3',
            'tanggal_snapshot' => 'date',
        ];
    }

    public function bahan(): BelongsTo
    {
        return $this->belongsTo(BahanBaku::class, 'id_bahan', 'id_bahan');
    }

    public function unit(): BelongsTo
    {
        return $this->belongsTo(UnitUsaha::class, 'id_unit', 'id_unit');
    }

    public function getTotalHppAttribute(): float
    {
        return round((float) $this->hpp * (float) $this->qty_stok, 2);
    }

    public function isBelowLimit(): bool
    {
        return (float) $this->qty_stok < (float) $this->limit_stok;
    }
}
