<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PembelianBahanDetail extends Model
{
    protected $table = 'tb_pembelian_bahan_detail';

    protected $primaryKey = 'id_detail';

    public $timestamps = false;

    protected $fillable = ['id_pembelian', 'id_bahan', 'qty', 'harga_satuan', 'subtotal'];

    protected function casts(): array
    {
        return [
            'qty' => 'decimal:3',
            'harga_satuan' => 'decimal:2',
            'subtotal' => 'decimal:2',
        ];
    }

    public function bahan(): BelongsTo
    {
        return $this->belongsTo(BahanBaku::class, 'id_bahan', 'id_bahan');
    }
}
