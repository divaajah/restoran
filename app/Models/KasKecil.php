<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class KasKecil extends Model
{
    protected $table = 'tb_kas_kecil';

    protected $primaryKey = 'id_kas_kecil';

    protected $fillable = [
        'id_shift', 'id_unit', 'nama_transaksi', 'bank', 'akun',
        'nominal', 'keterangan', 'id_user',
    ];

    protected function casts(): array
    {
        return ['nominal' => 'decimal:2'];
    }

    public function shift(): BelongsTo
    {
        return $this->belongsTo(Shift::class, 'id_shift', 'id_shift');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'id_user', 'id_user');
    }
}
