<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Shift extends Model
{
    protected $table = 'tb_shift';

    protected $primaryKey = 'id_shift';

    protected $fillable = [
        'id_unit', 'id_user', 'waktu_mulai', 'waktu_selesai',
        'saldo_awal', 'saldo_akhir', 'penjualan', 'total_pesanan',
        'total_kas_kecil', 'keterangan', 'status',
    ];

    protected function casts(): array
    {
        return [
            'waktu_mulai' => 'datetime',
            'waktu_selesai' => 'datetime',
            'saldo_awal' => 'decimal:2',
            'saldo_akhir' => 'decimal:2',
            'penjualan' => 'decimal:2',
            'total_pesanan' => 'decimal:2',
            'total_kas_kecil' => 'decimal:2',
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

    public function kasKecil(): HasMany
    {
        return $this->hasMany(KasKecil::class, 'id_shift', 'id_shift');
    }
}
