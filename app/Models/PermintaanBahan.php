<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class PermintaanBahan extends Model
{
    protected $table = 'tb_permintaan_bahan';

    protected $primaryKey = 'id_permintaan';

    protected $fillable = ['nomor', 'tanggal', 'id_unit', 'factory', 'id_user', 'keterangan', 'status'];

    protected function casts(): array
    {
        return ['tanggal' => 'date'];
    }

    public function unit(): BelongsTo
    {
        return $this->belongsTo(UnitUsaha::class, 'id_unit', 'id_unit');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'id_user', 'id_user');
    }

    public function details(): HasMany
    {
        return $this->hasMany(PermintaanBahanDetail::class, 'id_permintaan', 'id_permintaan');
    }
}
