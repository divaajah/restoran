<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PermintaanBahanDetail extends Model
{
    protected $table = 'tb_permintaan_bahan_detail';

    protected $primaryKey = 'id_detail';

    public $timestamps = false;

    protected $fillable = ['id_permintaan', 'id_bahan', 'qty_diminta', 'qty_disetujui'];

    protected function casts(): array
    {
        return [
            'qty_diminta' => 'decimal:3',
            'qty_disetujui' => 'decimal:3',
        ];
    }

    public function bahan(): BelongsTo
    {
        return $this->belongsTo(BahanBaku::class, 'id_bahan', 'id_bahan');
    }
}
