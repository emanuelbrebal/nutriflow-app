<?php

namespace App\Policies;

use App\Models\Patient;
use App\Models\User;
use App\Services\PatientAccess;

class PatientPolicy
{
    public function __construct(private PatientAccess $access) {}

    /** Ver os dados do paciente: o próprio ou o nutricionista vinculado com consentimento. */
    public function view(User $user, Patient $patient): bool
    {
        return $this->access->canView($user, $patient);
    }

    /** Alterar o perfil do paciente: somente o próprio paciente. */
    public function update(User $user, Patient $patient): bool
    {
        return $this->access->isOwner($user, $patient);
    }

    /** Registrar avaliações/protocolos para o paciente: somente nutricionista autorizado. */
    public function treat(User $user, Patient $patient): bool
    {
        return $this->access->isAuthorizedNutritionist($user, $patient);
    }

    /** Desfazer o vínculo: o próprio paciente ou o nutricionista vinculado. */
    public function unlink(User $user, Patient $patient): bool
    {
        return $this->access->isOwner($user, $patient) || $this->access->isLinkedNutritionist($user, $patient);
    }
}
