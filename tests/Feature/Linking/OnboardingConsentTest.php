<?php

namespace Tests\Feature\Linking;

use App\Enums\ConsentTypeEnum;
use App\Enums\StatusEnum;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class OnboardingConsentTest extends TestCase
{
    use RefreshDatabase;

    private function payload(array $override = []): array
    {
        return array_merge([
            'mobile_number' => '(82) 90000-0000',
            'birth_date' => '1990-05-10',
            'biological_sex' => '1',
            'height' => 170,
            'weight' => 70,
            'main_objective' => '1',
            'activity_level' => '2',
        ], $override);
    }

    private function newPatientUser(): User
    {
        $user = User::factory()->create(['account_status' => StatusEnum::Incomplete]);
        $this->actingAs($user);

        return $user;
    }

    public function test_onboarding_sem_checkbox_retorna_422_e_nao_cria_paciente(): void
    {
        $user = $this->newPatientUser();

        $this->postJson(route('user.onboarding-form.post'), $this->payload())
            ->assertStatus(422)->assertJsonValidationErrors('consent');

        $this->assertNull($user->patient()->first());
        $this->assertDatabaseCount('consents', 0);
    }

    public function test_onboarding_com_checkbox_grava_consentimento_versionado(): void
    {
        $user = $this->newPatientUser();

        $this->post(route('user.onboarding-form.post'), $this->payload(['consent' => true]))->assertSessionHasNoErrors();

        $consent = $user->consents()->firstOrFail();
        $this->assertSame(ConsentTypeEnum::HealthDataProcessing, $consent->type);
        $this->assertSame(config('consent.version'), $consent->version);
        $this->assertNotNull($user->patient()->first());
    }

    public function test_atualizacao_posterior_nao_exige_novo_aceite(): void
    {
        $this->newPatientUser();
        $this->post(route('user.onboarding-form.post'), $this->payload(['consent' => true]));

        $this->post(route('user.update.post'), $this->payload(['weight' => 72]))->assertSessionHasNoErrors();
        $this->assertDatabaseCount('consents', 1);
    }
}
