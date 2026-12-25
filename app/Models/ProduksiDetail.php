<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ProduksiDetail extends Model
{
    protected $table = 'tb_produksi_detail';

    protected $primaryKey = 'id_detail';

    public $timestamps = false;

    protected $fillable = ['id_produksi', 'id_bahan', 'qty'];

    protected function casts(): array
    {
        return ['qty' => 'decimal:3'];
    }

    public function bahan(): BelongsTo
    {
        return $this->belongsTo(BahanBaku::class, 'id_bahan', 'id_bahan');
    }
}
