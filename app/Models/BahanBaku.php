<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class BahanBaku extends Model
{
    protected $table = 'tb_bahan_baku';

    protected $primaryKey = 'id_bahan';

    protected $fillable = [
        'nama_item', 'id_kategori', 'satuan', 'pembelian', 'lokasi', 'tipe_transaksi', 'status',
    ];

    protected function casts(): array
    {
        return ['status' => 'boolean'];
    }

    public function kategori(): BelongsTo
    {
        return $this->belongsTo(Kategori::class, 'id_kategori', 'id_kategori');
    }
}
