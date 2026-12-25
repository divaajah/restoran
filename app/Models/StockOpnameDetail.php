<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class StockOpnameDetail extends Model
{
    protected $table = 'tb_stock_opname_detail';

    protected $primaryKey = 'id_detail';

    public $timestamps = false;

    protected $fillable = ['id_opname', 'id_bahan', 'id_menu', 'qty_sistem', 'qty_fisik', 'selisih'];

    protected function casts(): array
    {
        return [
            'qty_sistem' => 'decimal:3',
            'qty_fisik' => 'decimal:3',
            'selisih' => 'decimal:3',
        ];
    }

    public function bahan(): BelongsTo
    {
        return $this->belongsTo(BahanBaku::class, 'id_bahan', 'id_bahan');
    }

    public function menu(): BelongsTo
    {
        return $this->belongsTo(Menu::class, 'id_menu', 'id_menu');
    }
}
