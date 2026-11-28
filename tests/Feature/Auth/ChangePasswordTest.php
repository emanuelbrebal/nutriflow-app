<?php

namespace Tests\Feature\Auth;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class ChangePasswordTest extends TestCase
{
    use RefreshDatabase;

    public function test_senha_atual_errada_e_rejeitada(): void
    {
        $user = $this->actingAsPatient();

        $this->postJson(route('user.change-password'), ['current_password' => 'errada', 'password' => 'nova-senha-123'])
            ->assertStatus(422)
            ->assertJsonValidationErrors('current_password');

        $this->assertTrue(Hash::check('password', $user->fresh()->password));
    }

    public function test_senha_atual_ausente_e_rejeitada(): void
    {
        $this->actingAsPatient();

        $this->postJson(route('user.change-password'), ['password' => 'nova-senha-123'])
            ->assertStatus(422)
            ->assertJsonValidationErrors('current_password');
    }

    public function test_senha_nova_de_7_caracteres_e_rejeitada(): void
    {
        $this->actingAsPatient();

        $this->postJson(route('user.change-password'), ['current_password' => 'password', 'password' => '1234567'])
            ->assertStatus(422)
            ->assertJsonValidationErrors('password');
    }

    public function test_troca_valida_altera_a_senha(): void
    {
        $user = $this->actingAsPatient();

        $this->post(route('user.change-password'), ['current_password' => 'password', 'password' => 'nova-senha-123'])
            ->assertSessionHas('success');

        $this->assertTrue(Hash::check('nova-senha-123', $user->fresh()->password));
    }
}
