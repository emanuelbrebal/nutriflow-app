<?php

namespace Tests\Feature\Linking;

use App\Enums\StatusEnum;
use App\Models\Consent;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CodeEndpointsTest extends TestCase
{
    use RefreshDatabase;

    public function test_fluxo_b_paciente_vincula_com_consentimento(): void
    {
        $nutri = User::factory()->nutritionist()->create();
        $patient = $this->actingAsPatient();

        $this->post(route('user.link-nutritionist.post'), ['code' => $nutri->user_code, 'consent' => true])
            ->assertSessionHas('success');

        $this->assertSame($nutri->nutritionist->id, $patient->patient->fresh()->linked_nutritionist);
        $this->assertSame(1, Consent::where('user_id', $patient->id)->where('type', 'nutritionist_access')->count());
    }

    public function test_fluxo_b_sem_checkbox_de_consentimento_retorna_422(): void
    {
        $nutri = User::factory()->nutritionist()->create();
        $patient = $this->actingAsPatient();

        $this->postJson(route('user.link-nutritionist.post'), ['code' => $nutri->user_code])
            ->assertStatus(422)->assertJsonValidationErrors('consent');

        $this->assertNull($patient->patient->fresh()->linked_nutritionist);
    }

    public function test_codigo_inexistente_e_paciente_ja_vinculado_dao_exatamente_a_mesma_mensagem(): void
    {
        $other = User::factory()->nutritionist()->create();
        $linked = User::factory()->patient()->create();
        $linked->patient->update(['linked_nutritionist' => $other->nutritionist->id]);
        $inactive = User::factory()->patient()->create(['account_status' => StatusEnum::Inactive]);

        $this->actingAsNutritionist();

        $messages = [];
        foreach (['ZZZZZZ', $linked->user_code, $inactive->user_code] as $code) {
            $this->from('/x')->post(route('nutritionist.link-patient'), ['code' => $code]);
            $messages[] = session('error');
        }

        $this->assertSame('Código inválido ou indisponível.', $messages[0]);
        $this->assertSame([$messages[0], $messages[0], $messages[0]], $messages);
        $this->assertDatabaseCount('link_requests', 0);
    }

    public function test_paciente_com_codigo_de_nutricionista_invalido_recebe_a_mesma_mensagem(): void
    {
        $this->actingAsPatient();

        $this->post(route('user.link-nutritionist.post'), ['code' => 'ZZZZZZ', 'consent' => true])
            ->assertSessionHas('error', 'Código inválido ou indisponível.');
    }

    public function test_11a_tentativa_em_um_minuto_retorna_429(): void
    {
        $this->actingAsNutritionist();

        for ($i = 0; $i < 10; $i++) {
            $this->post(route('nutritionist.link-patient'), ['code' => 'ZZZZZZ'])->assertRedirect();
        }

        $this->post(route('nutritionist.link-patient'), ['code' => 'ZZZZZZ'])->assertStatus(429);
    }

    public function test_11a_tentativa_do_paciente_tambem_retorna_429(): void
    {
        $this->actingAsPatient();

        for ($i = 0; $i < 10; $i++) {
            $this->post(route('user.link-nutritionist.post'), ['code' => 'ZZZZZZ', 'consent' => true])->assertRedirect();
        }

        $this->post(route('user.link-nutritionist.post'), ['code' => 'ZZZZZZ', 'consent' => true])->assertStatus(429);
    }

    public function test_erro_inesperado_nao_vaza_mensagem_da_excecao(): void
    {
        $this->actingAsNutritionist()->nutritionist->delete();

        $response = $this->post(route('nutritionist.link-patient'), ['code' => 'ABCDEF']);

        $response->assertSessionHas('error');
        $this->assertStringNotContainsString('SQLSTATE', session('error'));
        $this->assertStringNotContainsString('Detalhes', session('error'));
    }
}
