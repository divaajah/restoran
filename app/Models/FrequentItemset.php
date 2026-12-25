<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class FrequentItemset extends Model
{
    protected $table = 'tb_frequent_itemset';

    protected $primaryKey = 'id_itemset';

    public $incrementing = true;

    protected $keyType = 'int';

    public $timestamps = false;

    protected $fillable = [
        'id_hasil',
        'level_k',
        'itemset',
        'nama_itemset',
        'jumlah_muncul',
        'nilai_support',
        'support_persen',
    ];

    protected function casts(): array
    {
        return [
            'nilai_support' => 'decimal:4',
            'support_persen' => 'decimal:2',
        ];
    }

    public function hasilApriori(): BelongsTo
    {
        return $this->belongsTo(HasilApriori::class, 'id_hasil', 'id_hasil');
    }

    public function getItemsetArrayAttribute(): array
    {
        return json_decode($this->itemset, true) ?? [];
    }
}
