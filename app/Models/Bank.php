<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Bank extends Model
{
    protected $table = 'tb_bank';

    protected $primaryKey = 'id_bank';

    protected $fillable = ['nama_bank', 'fungsi', 'keterangan', 'status'];

    protected function casts(): array
    {
        return ['status' => 'boolean'];
    }
}
