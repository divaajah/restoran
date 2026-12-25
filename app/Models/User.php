<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use Notifiable;

    protected $table = 'tb_users';

    protected $primaryKey = 'id_user';

    public $incrementing = true;

    protected $keyType = 'int';

    public function getRouteKeyName(): string
    {
        return 'id_user';
    }

    protected $fillable = [
        'username',
        'nama',
        'email',
        'password',
        'role',
        'jabatan',
        'alamat',
        'telpon',
        'tanggal_masuk',
        'keterangan',
        'foto',
        'foto_profil',
        'status',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'status' => 'boolean',
            'tanggal_masuk' => 'date',
        ];
    }

    protected function fotoProfilUrl(): Attribute
    {
        return Attribute::get(fn () => $this->foto_profil
            ? asset('storage/'.$this->foto_profil)
            : null);
    }

    public function transaksi(): HasMany
    {
        return $this->hasMany(Transaksi::class, 'id_user', 'id_user');
    }

    public function unitUsahas(): BelongsToMany
    {
        return $this->belongsToMany(UnitUsaha::class, 'tb_user_unit_usaha', 'id_user', 'id_unit', 'id_user', 'id_unit')
            ->withPivot('jabatan')
            ->withTimestamps();
    }
}
