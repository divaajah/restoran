<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AssociationRule extends Model
{
    protected $table = 'tb_association_rules';

    protected $primaryKey = 'id_rule';

    public $incrementing = true;

    protected $keyType = 'int';

    public $timestamps = false;

    protected $fillable = [
        'id_hasil',
        'antecedent',
        'consequent',
        'antecedent_id',
        'consequent_id',
        'support',
        'confidence',
        'lift_ratio',
        'support_persen',
        'confidence_persen',
    ];

    protected function casts(): array
    {
        return [
            'support' => 'decimal:4',
            'confidence' => 'decimal:4',
            'lift_ratio' => 'decimal:4',
            'support_persen' => 'decimal:2',
            'confidence_persen' => 'decimal:2',
        ];
    }

    public function hasilApriori(): BelongsTo
    {
        return $this->belongsTo(HasilApriori::class, 'id_hasil', 'id_hasil');
    }

    public function getAntecedentArrayAttribute(): array
    {
        return json_decode($this->antecedent, true) ?? [];
    }

    public function getConsequentArrayAttribute(): array
    {
        return json_decode($this->consequent, true) ?? [];
    }
}
