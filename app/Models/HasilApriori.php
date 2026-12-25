<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class HasilApriori extends Model
{
    protected $table = 'tb_hasil_apriori';

    protected $primaryKey = 'id_hasil';

    public $incrementing = true;

    protected $keyType = 'int';

    public $timestamps = true;

    const CREATED_AT = 'created_at';

    const UPDATED_AT = 'updated_at';

    protected $fillable = [
        'session_id',
        'judul_analisis',
        'min_support',
        'min_confidence',
        'tanggal_mulai',
        'tanggal_selesai',
        'total_transaksi',
        'total_itemset',
        'total_rules',
        'created_by',
    ];

    protected function casts(): array
    {
        return [
            'min_support' => 'decimal:2',
            'min_confidence' => 'decimal:2',
            'tanggal_mulai' => 'date',
            'tanggal_selesai' => 'date',
            'created_at' => 'datetime',
        ];
    }

    public function getRouteKeyName(): string
    {
        return 'id_hasil';
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by', 'id_user');
    }

    public function frequentItemsets(): HasMany
    {
        return $this->hasMany(FrequentItemset::class, 'id_hasil', 'id_hasil');
    }

    public function associationRules(): HasMany
    {
        return $this->hasMany(AssociationRule::class, 'id_hasil', 'id_hasil');
    }
}
