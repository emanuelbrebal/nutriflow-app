<?php

namespace App\Policies;

use App\Models\Patient;
use App\Models\Protocols;
use App\Models\User;
use App\Services\PatientAccess;

class ProtocolsPolicy
{
    public function __construct(private PatientAccess $access) {}

    /** Ver: o paciente dono ou o nutricionista autorizado. */
    public function view(User $user, Protocols $model): bool
    {
        return $this->access->canView($user, $model->patient);
    }

    /** Criar para um paciente: somente nutricionista autorizado (`can('create', [Protocols::class, $patient])`). */
    public function create(User $user, Patient $patient): bool
    {
        return $this->access->isAuthorizedNutritionist($user, $patient);
    }

    public function update(User $user, Protocols $model): bool
    {
        return $this->access->isAuthorizedNutritionist($user, $model->patient);
    }

    public function delete(User $user, Protocols $model): bool
    {
        return $this->update($user, $model);
    }
}
