<?php

namespace Tests\Concerns;

use App\Models\User;

trait CreatesUsers
{
    /** Cria (com dados fictícios) e autentica um nutricionista ativo. */
    protected function actingAsNutritionist(array $attributes = []): User
    {
        $user = User::factory()->nutritionist()->create($attributes);
        $this->actingAs($user);

        return $user;
    }

    /** Cria (com dados fictícios) e autentica um paciente ativo. */
    protected function actingAsPatient(array $attributes = []): User
    {
        $user = User::factory()->patient()->create($attributes);
        $this->actingAs($user);

        return $user;
    }
}
