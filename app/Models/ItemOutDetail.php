<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ItemOutDetail extends Model
{
    protected $table = 'tb_item_out_detail';

    protected $primaryKey = 'id_detail';

    public $timestamps = false;

    protected $fillable = ['id_item_out', 'id_bahan', 'qty'];

    protected function casts(): array
    {
        return ['qty' => 'decimal:3'];
    }

    public function bahan(): BelongsTo
    {
        return $this->belongsTo(BahanBaku::class, 'id_bahan', 'id_bahan');
    }
}
