<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class UnitUsaha extends Model
{
    protected $table = 'tb_unit_usaha';

    protected $primaryKey = 'id_unit';

    public $incrementing = true;

    protected $keyType = 'int';

    protected $fillable = [
        'nama_unit',
        'deskripsi',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'status' => 'boolean',
        ];
    }

    public function users(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'tb_user_unit_usaha', 'id_unit', 'id_user', 'id_unit', 'id_user')
            ->withPivot('jabatan')
            ->withTimestamps();
    }
}
