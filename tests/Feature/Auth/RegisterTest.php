<?php

namespace Tests\Feature\Auth;

use App\Enums\AccountTypeEnum;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RegisterTest extends TestCase
{
    use RefreshDatabase;

    private function payload(array $override = []): array
    {
        return array_merge([
            'name' => 'Fulana Ficticia',
            'email' => 'fulana.ficticia@example.test',
            'password' => 'senha-segura-123',
            'account_type' => AccountTypeEnum::Patient->value,
        ], $override);
    }

    public function test_tipos_student_e_admin_sao_rejeitados_no_cadastro(): void
    {
        foreach ([AccountTypeEnum::Student, AccountTypeEnum::Admin] as $type) {
            $this->postJson(route('register.post'), $this->payload(['account_type' => $type->value]))
                ->assertStatus(422)
                ->assertJsonValidationErrors('account_type');
        }

        $this->assertDatabaseCount('users', 0);
    }

    public function test_cadastro_de_paciente_e_de_nutricionista_funciona(): void
    {
        $this->post(route('register.post'), $this->payload())->assertRedirect();
        $this->assertDatabaseHas('users', ['email' => 'fulana.ficticia@example.test', 'account_type' => AccountTypeEnum::Patient->value]);

        auth()->logout();

        $this->post(route('register.post'), $this->payload([
            'email' => 'beltrano.ficticio@example.test',
            'account_type' => AccountTypeEnum::Nutritionist->value,
        ]))->assertRedirect();
        $this->assertDatabaseHas('users', ['email' => 'beltrano.ficticio@example.test', 'account_type' => AccountTypeEnum::Nutritionist->value]);
    }

    public function test_senha_com_menos_de_8_caracteres_e_rejeitada(): void
    {
        $this->postJson(route('register.post'), $this->payload(['password' => '1234567']))
            ->assertStatus(422)
            ->assertJsonValidationErrors('password');
    }

    public function test_formulario_de_cadastro_oferece_so_paciente_e_nutricionista(): void
    {
        $this->get(route('register.redirect'))
            ->assertOk()
            ->assertInertia(fn ($page) => $page->has('accountTypes', 2));
    }

    public function test_cadastro_tem_limite_de_10_por_hora_por_ip(): void
    {
        for ($i = 0; $i < 10; $i++) {
            $this->postJson(route('register.post'), $this->payload(['email' => "pessoa{$i}@example.test"]));
            auth()->logout();
        }

        $this->postJson(route('register.post'), $this->payload(['email' => 'pessoa-extra@example.test']))
            ->assertStatus(429);
        $this->assertSame(10, User::count());
    }
}
