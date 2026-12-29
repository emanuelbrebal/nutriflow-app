<?php

namespace App\Models;

use App\Enums\CalculusProtocolEnum;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Results extends Model
{
    use HasFactory;

    protected $fillable = [
        'physical_evaluation_id',
        'imc',
        'body_fat_percentage',
        'fat_mass',
        'lean_mass',
        'calculus_protocol',
        'basal_metabolic_rate',
    ];

    public function physicalEvaluation()
    {
        return $this->belongsTo(PhysicalEvaluations::class, 'physical_evaluation_id');
    }

    protected function casts(): array
    {
        return [
            'calculus_protocol' => CalculusProtocolEnum::class,
            'imc' => 'float',
            'body_fat_percentage' => 'float',
            'fat_mass' => 'float',
            'lean_mass' => 'float',
            'basal_metabolic_rate' => 'float',
        ];
    }
}
