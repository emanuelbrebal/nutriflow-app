<?php

namespace Tests\Concerns;

use App\Enums\ConsentTypeEnum;
use App\Enums\StatusEnum;
use App\Models\Consent;
use App\Models\MealLogs;
use App\Models\PhysicalEvaluations;
use App\Models\Protocols;
use App\Models\User;

/**
 * Dataset (fictício) da matriz de papéis usada nos testes de isolamento:
 *  - nutriA: vinculado ao paciente X, com consentimento ativo
 *  - nutriB: nutricionista sem vínculo com X
 *  - patientX: dono dos dados;  patientY: outro paciente, sem relação
 *  - inactiveNutri: nutricionista vinculado a X, mas com conta Inactive
 *  - visitor: não autenticado (representado por null)
 */
trait BuildsAccessMatrix
{
    protected function accessMatrix(): array
    {
        $nutriA = User::factory()->nutritionist()->create();
        $nutriB = User::factory()->nutritionist()->create();
        $inactiveNutri = User::factory()->nutritionist()->create(['account_status' => StatusEnum::Inactive]);
        $patientX = User::factory()->patient()->create();
        $patientY = User::factory()->patient()->create();

        $patientX->patient->update(['linked_nutritionist' => $nutriA->nutritionist->id]);
        Consent::create([
            'user_id' => $patientX->id,
            'type' => ConsentTypeEnum::NutritionistAccess,
            'version' => 'teste',
            'accepted_at' => now(),
        ]);

        // Paciente Z, vinculado ao nutricionista inativo (para testar conta Inactive com vínculo e consentimento).
        $patientZ = User::factory()->patient()->create();
        $patientZ->patient->update(['linked_nutritionist' => $inactiveNutri->nutritionist->id]);
        Consent::create(['user_id' => $patientZ->id, 'type' => ConsentTypeEnum::NutritionistAccess, 'version' => 'teste', 'accepted_at' => now()]);

        $patient = $patientX->patient;

        return [
            'nutriA' => $nutriA,
            'nutriB' => $nutriB,
            'inactiveNutri' => $inactiveNutri,
            'patientX' => $patientX,
            'patientY' => $patientY,
            'patientZ' => $patientZ,
            'evaluation' => PhysicalEvaluations::factory()->create(['patient_id' => $patient->id, 'nutritionist_id' => $nutriA->nutritionist->id]),
            'protocol' => Protocols::factory()->create(['patient_id' => $patient->id, 'nutritionist_id' => $nutriA->nutritionist->id]),
            'mealLog' => MealLogs::create(['user_id' => $patientX->id, 'eaten_at' => now()]),
        ];
    }
}
