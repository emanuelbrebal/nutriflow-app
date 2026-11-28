<?php

namespace App\Services;

use App\Enums\AccountTypeEnum;
use App\Enums\ConsentTypeEnum;
use App\Enums\StatusEnum;
use App\Models\Consent;
use App\Models\Patient;
use App\Models\User;

/**
 * Regra única de acesso a dados de um paciente, usada por todas as Policies.
 *
 * - O próprio paciente acessa os seus dados.
 * - O nutricionista só acessa se estiver vinculado ao paciente E houver
 *   consentimento de acesso ativo (não revogado).
 * - Conta inativa nunca acessa nada.
 */
class PatientAccess
{
    public function isActive(User $user): bool
    {
        return $user->account_status !== StatusEnum::Inactive;
    }

    public function isOwner(User $user, Patient $patient): bool
    {
        return $this->isActive($user)
            && $user->account_type === AccountTypeEnum::Patient
            && $patient->user_id === $user->id;
    }

    /** Nutricionista vinculado ao paciente (sem exigir consentimento; usado para desvincular). */
    public function isLinkedNutritionist(User $user, Patient $patient): bool
    {
        if (! $this->isActive($user) || $user->account_type !== AccountTypeEnum::Nutritionist) {
            return false;
        }

        $nutritionistId = $user->nutritionist?->id;

        return $nutritionistId !== null && $patient->linked_nutritionist === $nutritionistId;
    }

    /** Nutricionista vinculado e com consentimento de acesso ativo do paciente. */
    public function isAuthorizedNutritionist(User $user, Patient $patient): bool
    {
        return $this->isLinkedNutritionist($user, $patient)
            && Consent::where('user_id', $patient->user_id)
                ->where('type', ConsentTypeEnum::NutritionistAccess->value)
                ->whereNull('revoked_at')
                ->exists();
    }

    /** Leitura: o próprio paciente ou o nutricionista autorizado. */
    public function canView(User $user, Patient $patient): bool
    {
        return $this->isOwner($user, $patient) || $this->isAuthorizedNutritionist($user, $patient);
    }
}
