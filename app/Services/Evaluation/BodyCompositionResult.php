<?php

namespace App\Services\Evaluation;

use App\Enums\CalculusProtocolEnum;

/** Resultado da avaliação (valores arredondados para 2 casas; massa gorda + massa magra = peso). */
final class BodyCompositionResult
{
    public function __construct(
        public readonly CalculusProtocolEnum $protocol,
        public readonly float $bmi,
        public readonly float $bodyDensity,
        public readonly float $bodyFatPercentage,
        public readonly float $fatMassKg,
        public readonly float $leanMassKg,
        public readonly float $basalMetabolicRate,
    ) {}

    /** Colunas da tabela `results`. */
    public function toResultAttributes(): array
    {
        return [
            'calculus_protocol' => $this->protocol,
            'imc' => $this->bmi,
            'body_fat_percentage' => $this->bodyFatPercentage,
            'fat_mass' => $this->fatMassKg,
            'lean_mass' => $this->leanMassKg,
            'basal_metabolic_rate' => $this->basalMetabolicRate,
        ];
    }
}
