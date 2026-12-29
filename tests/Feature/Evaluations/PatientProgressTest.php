<?php

namespace Tests\Feature\Evaluations;

use App\Models\PhysicalEvaluations;
use App\Models\Results;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PatientProgressTest extends TestCase
{
    use RefreshDatabase;

    private function evaluate(array $matrix, string $who, string $date, float $fat): void
    {
        $evaluation = PhysicalEvaluations::factory()->create([
            'patient_id' => $matrix[$who]->patient->id,
            'nutritionist_id' => $matrix['nutriA']->nutritionist->id,
            'evaluation_date' => $date,
        ]);
        Results::factory()->create(['physical_evaluation_id' => $evaluation->id, 'body_fat_percentage' => $fat]);
    }

    public function test_paciente_ve_as_proprias_avaliacoes_da_mais_nova_para_a_mais_antiga(): void
    {
        $m = $this->accessMatrix();
        PhysicalEvaluations::query()->delete();
        $this->evaluate($m, 'patientX', '2026-10-01', 21.4);
        $this->evaluate($m, 'patientX', '2026-12-01', 18.2);
        $this->evaluate($m, 'patientY', '2026-12-05', 33.3);

        $this->actingAs($m['patientX'])->get(route('user.my-evaluations'))
            ->assertOk()
            ->assertInertia(fn ($page) => $page
                ->component('User/MyEvaluations')
                ->has('evaluations', 2)
                ->where('evaluations.0.body_fat_percentage', 18.2)
                ->where('evaluations.1.body_fat_percentage', 21.4));
    }

    public function test_painel_traz_avaliacoes_e_plano_do_proprio_paciente(): void
    {
        $m = $this->accessMatrix();
        PhysicalEvaluations::query()->delete();
        $this->evaluate($m, 'patientX', '2026-12-01', 18.2);

        $this->actingAs($m['patientX'])->get(route('user.my-dashboard'))
            ->assertOk()
            ->assertInertia(fn ($page) => $page
                ->component('User/MyDashboard')
                ->has('evaluations', 1)
                ->where('nutritionist', $m['nutriA']->name)
                ->has('protocol'));
    }

    public function test_nutricionista_nao_abre_a_evolucao_do_paciente_por_essa_rota(): void
    {
        $m = $this->accessMatrix();

        $status = $this->actingAs($m['nutriA'])->get(route('user.my-evaluations'))->status();

        $this->assertNotSame(200, $status);
    }
}
