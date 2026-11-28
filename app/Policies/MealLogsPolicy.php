<?php

namespace App\Policies;

use App\Enums\AccountTypeEnum;
use App\Models\MealLogs;
use App\Models\Patient;
use App\Models\User;
use App\Services\PatientAccess;

class MealLogsPolicy
{
    public function __construct(private PatientAccess $access) {}

    private function patientOf(MealLogs $log): ?Patient
    {
        return Patient::where('user_id', $log->user_id)->first();
    }

    /** Ver: o paciente dono do registro ou o nutricionista autorizado. */
    public function view(User $user, MealLogs $log): bool
    {
        $patient = $this->patientOf($log);

        return $patient !== null && $this->access->canView($user, $patient);
    }

    /** Criar: somente paciente ativo, para si mesmo. */
    public function create(User $user): bool
    {
        return $this->access->isActive($user) && $user->account_type === AccountTypeEnum::Patient;
    }

    /** Alterar/apagar: somente o paciente dono do registro (o nutricionista só lê). */
    public function update(User $user, MealLogs $log): bool
    {
        return $this->access->isActive($user)
            && $user->account_type === AccountTypeEnum::Patient
            && $log->user_id === $user->id;
    }

    public function delete(User $user, MealLogs $log): bool
    {
        return $this->update($user, $log);
    }
}
