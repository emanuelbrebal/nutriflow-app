<?php

namespace Tests\Feature\Middleware;

use App\Enums\PlanLevelEnum;
use App\Models\Nutritionist;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Route;
use Tests\TestCase;

class PlanAndLinkTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        Route::middleware(['web', 'auth', 'plan:intermediate'])->get('/_teste/intermediario', fn () => 'ok');
        Route::middleware(['web', 'auth', 'plan:premium'])->get('/_teste/premium', fn () => 'ok');
        Route::middleware(['web', 'auth', 'linked'])->get('/_teste/vinculado', fn () => 'ok');
    }

    public function test_plano_free_em_rota_intermediate_redireciona_para_upgrade_com_flash(): void
    {
        $this->actingAsPatient(['plan_level' => PlanLevelEnum::Free]);

        $this->get('/_teste/intermediario')
            ->assertRedirect(route('plans.upgrade'))
            ->assertSessionHas('error');
    }

    public function test_intermediate_e_premium_passam_em_rota_intermediate(): void
    {
        foreach ([PlanLevelEnum::Intermediate, PlanLevelEnum::Premium] as $plan) {
            $this->actingAsPatient(['plan_level' => $plan]);
            $this->get('/_teste/intermediario')->assertOk();
        }
    }

    public function test_so_premium_passa_em_rota_premium(): void
    {
        $this->actingAsPatient(['plan_level' => PlanLevelEnum::Intermediate]);
        $this->get('/_teste/premium')->assertRedirect(route('plans.upgrade'));

        $this->actingAsPatient(['plan_level' => PlanLevelEnum::Premium]);
        $this->get('/_teste/premium')->assertOk();
    }

    public function test_at_least_do_enum(): void
    {
        $this->assertTrue(PlanLevelEnum::Premium->atLeast(PlanLevelEnum::Intermediate));
        $this->assertTrue(PlanLevelEnum::Intermediate->atLeast(PlanLevelEnum::Intermediate));
        $this->assertFalse(PlanLevelEnum::Free->atLeast(PlanLevelEnum::Intermediate));
    }

    public function test_paciente_sem_vinculo_vai_para_o_perfil_sem_erro_500(): void
    {
        $this->actingAsPatient();

        $this->get('/_teste/vinculado')
            ->assertRedirect(route('user.my-profile'))
            ->assertSessionHas('error');
    }

    public function test_paciente_vinculado_passa(): void
    {
        $user = $this->actingAsPatient();
        $nutri = Nutritionist::factory()->create();
        $user->patient->update(['linked_nutritionist' => $nutri->id]);

        $this->get('/_teste/vinculado')->assertOk();
    }

    public function test_pagina_de_planos_exige_login(): void
    {
        $this->get(route('plans.upgrade'))->assertRedirect(route('login.redirect'));

        $this->actingAs(User::factory()->patient()->create());
        $this->get(route('plans.upgrade'))->assertOk();
    }
}
