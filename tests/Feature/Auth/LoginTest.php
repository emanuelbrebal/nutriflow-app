<?php

namespace Tests\Feature\Auth;

use App\Enums\StatusEnum;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LoginTest extends TestCase
{
    use RefreshDatabase;

    public function test_login_valido_autentica(): void
    {
        $user = User::factory()->patient()->create(['email' => 'ativo@example.test']);

        $this->post(route('login.post'), ['email' => 'ativo@example.test', 'password' => 'password'])
            ->assertRedirect();

        $this->assertAuthenticatedAs($user);
    }

    public function test_login_com_senha_errada_nao_autentica(): void
    {
        User::factory()->patient()->create(['email' => 'ativo@example.test']);

        $this->post(route('login.post'), ['email' => 'ativo@example.test', 'password' => 'errada'])
            ->assertSessionHas('error', 'Credenciais incorretas.');

        $this->assertGuest();
    }

    public function test_conta_inativa_nao_loga_e_recebe_mensagem_generica(): void
    {
        User::factory()->patient()->create(['email' => 'inativo@example.test', 'account_status' => StatusEnum::Inactive]);

        $this->post(route('login.post'), ['email' => 'inativo@example.test', 'password' => 'password'])
            ->assertSessionHas('error', 'Credenciais incorretas.');

        $this->assertGuest();
    }

    public function test_sessao_de_conta_desativada_e_encerrada_nas_rotas_autenticadas(): void
    {
        $user = $this->actingAsNutritionist();
        $user->update(['account_status' => StatusEnum::Inactive]);

        $this->get(route('user.my-profile'))->assertRedirect(route('login.redirect'));
        $this->assertGuest();
    }

    public function test_sexta_tentativa_de_login_em_um_minuto_retorna_429(): void
    {
        for ($i = 0; $i < 5; $i++) {
            $this->post(route('login.post'), ['email' => 'alguem@example.test', 'password' => 'errada'])
                ->assertRedirect();
        }

        $this->post(route('login.post'), ['email' => 'alguem@example.test', 'password' => 'errada'])
            ->assertStatus(429);
    }
}
