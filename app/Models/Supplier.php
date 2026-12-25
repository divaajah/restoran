<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Supplier extends Model
{
    protected $table = 'tb_supplier';

    protected $primaryKey = 'id_supplier';

    protected $fillable = ['nama_supplier', 'telpon', 'alamat', 'keterangan', 'status'];

    protected function casts(): array
    {
        return ['status' => 'boolean'];
    }
}
