<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Pesanan extends Model
{
    protected $table = 'tb_pesanan';

    protected $primaryKey = 'id_pesanan';

    protected $fillable = [
        'kode_pesanan', 'id_unit', 'id_user', 'customer',
        'tanggal_pesan', 'tagihan', 'keterangan', 'status',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_pesan' => 'date',
            'tagihan' => 'decimal:2',
        ];
    }

    public function unitUsaha(): BelongsTo
    {
        return $this->belongsTo(UnitUsaha::class, 'id_unit', 'id_unit');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'id_user', 'id_user');
    }
}
