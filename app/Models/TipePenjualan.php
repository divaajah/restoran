<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TipePenjualan extends Model
{
    protected $table = 'tb_tipe_penjualan';

    protected $primaryKey = 'id_tipe';

    protected $fillable = ['nama_tipe', 'kategori', 'keterangan', 'status'];

    protected function casts(): array
    {
        return ['status' => 'boolean'];
    }
}
