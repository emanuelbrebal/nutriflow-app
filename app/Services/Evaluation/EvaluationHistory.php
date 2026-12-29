<?php

namespace App\Services\Evaluation;

use App\Models\Patient;
use App\Models\PhysicalEvaluations;
use Illuminate\Support\Collection;

/** Avaliações de um paciente para as telas, da mais nova para a mais antiga. */
class EvaluationHistory
{
    public function for(Patient $patient): Collection
    {
        return $patient->physicalEvaluations()
            ->with(['result', 'circumferences'])
            ->orderByDesc('evaluation_date')
            ->orderByDesc('id')
            ->get()
            ->map(fn (PhysicalEvaluations $e) => [
                'id' => $e->id,
                'evaluation_date' => $e->evaluation_date?->toDateString(),
                'weight_kg' => $e->weight_kg,
                'imc' => $e->result?->imc,
                'body_fat_percentage' => $e->result?->body_fat_percentage,
                'lean_mass' => $e->result?->lean_mass,
                'basal_metabolic_rate' => $e->result?->basal_metabolic_rate,
                'waist_cm' => $e->circumferences?->circ_waist_cm === null ? null : (float) $e->circumferences->circ_waist_cm,
                'observations' => $e->observations,
            ]);
    }
}
