<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Diskon extends Model
{
    protected $table = 'tb_diskon';

    protected $primaryKey = 'id_diskon';

    protected $fillable = ['nama_diskon', 'tipe', 'nilai', 'keterangan', 'status'];

    protected function casts(): array
    {
        return [
            'status' => 'boolean',
            'nilai' => 'decimal:2',
        ];
    }
}
