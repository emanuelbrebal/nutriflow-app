<?php

namespace Tests\Feature\Evaluations;

use App\Models\PhysicalEvaluations;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class EvaluationFlowTest extends TestCase
{
    use RefreshDatabase;

    private function validPayload(array $override = []): array
    {
        return array_merge([
            'evaluation_date' => now()->toDateString(),
            'weight_kg' => 80,
            'height_cm' => 180,
            'calculus_protocol' => 1,
            'observations' => 'Observação fictícia.',
            'circ_waist_cm' => 85,
            'fold_chest_mm' => 10,
            'fold_abdominal_mm' => 20,
            'fold_thigh_mm' => 15,
        ], $override);
    }

    /** Paciente X (masculino, 30 anos na data da avaliação) vinculado ao nutricionista A. */
    private function matrixWithMalePatient(): array
    {
        $m = $this->accessMatrix();
        $m['patientX']->patient->update([
            'biological_sex' => 1,
            'birth_date' => now()->subYears(30)->subDays(10)->toDateString(),
        ]);

        return $m;
    }

    public function test_nutricionista_vinculado_salva_e_ve_no_historico_com_valores_calculados(): void
    {
        $m = $this->matrixWithMalePatient();
        $x = $m['patientX']->patient;

        $this->actingAs($m['nutriA'])
            ->post(route('nutritionist.evaluations.store', $x), $this->validPayload())
            ->assertRedirect(route('nutritionist.evaluations.index', $x))
            ->assertSessionHas('success');

        $evaluation = PhysicalEvaluations::where('patient_id', $x->id)->latest('id')->firstOrFail();
        $this->assertSame($m['nutriA']->nutritionist->id, $evaluation->nutritionist_id);
        $this->assertSame(85.0, (float) $evaluation->circumferences->circ_waist_cm);
        $this->assertSame(10.0, (float) $evaluation->skinFolds->fold_chest_mm);

        $this->get(route('nutritionist.evaluations.index', $x))
            ->assertOk()
            ->assertInertia(fn ($page) => $page
                ->component('Nutritionist/EvaluationsHistory')
                ->where('evaluations.0.weight_kg', 80)
                ->where('evaluations.0.imc', 24.69)
                ->where('evaluations.0.body_fat_percentage', 13.61)
                ->where('evaluations.0.basal_metabolic_rate', 1780));
    }

    public function test_nova_avaliacao_marca_as_anteriores_como_previous(): void
    {
        $m = $this->matrixWithMalePatient();
        $x = $m['patientX']->patient;
        $this->actingAs($m['nutriA']);

        $this->post(route('nutritionist.evaluations.store', $x), $this->validPayload());
        $this->post(route('nutritionist.evaluations.store', $x), $this->validPayload());

        $this->assertSame(1, PhysicalEvaluations::where('patient_id', $x->id)->where('is_previous', false)->count());
    }

    public function test_valores_fora_de_faixa_retornam_erro_por_campo(): void
    {
        $m = $this->matrixWithMalePatient();
        $x = $m['patientX']->patient;

        $this->actingAs($m['nutriA'])
            ->postJson(route('nutritionist.evaluations.store', $x), $this->validPayload([
                'weight_kg' => 10,
                'height_cm' => 300,
                'fold_chest_mm' => 0,
                'fold_abdominal_mm' => 90,
                'evaluation_date' => now()->addDay()->toDateString(),
            ]))
            ->assertStatus(422)
            ->assertJsonValidationErrors(['weight_kg', 'height_cm', 'fold_chest_mm', 'fold_abdominal_mm', 'evaluation_date']);

        $this->assertSame(0, PhysicalEvaluations::where('patient_id', $x->id)->count() - 1, 'só a avaliação do dataset existe');
    }

    public function test_dobras_obrigatorias_do_protocolo_sao_exigidas(): void
    {
        $m = $this->matrixWithMalePatient();
        $payload = $this->validPayload();
        unset($payload['fold_thigh_mm']);

        $this->actingAs($m['nutriA'])
            ->postJson(route('nutritionist.evaluations.store', $m['patientX']->patient), $payload)
            ->assertStatus(422)->assertJsonValidationErrors('fold_thigh_mm');
    }

    public function test_pollock_7_e_guedes_nao_sao_aceitos(): void
    {
        $m = $this->matrixWithMalePatient();

        foreach ([2, 3] as $protocol) {
            $this->actingAs($m['nutriA'])
                ->postJson(route('nutritionist.evaluations.store', $m['patientX']->patient), $this->validPayload(['calculus_protocol' => $protocol]))
                ->assertStatus(422)->assertJsonValidationErrors('calculus_protocol');
        }
    }

    public function test_paciente_sem_perfil_completo_nao_gera_avaliacao(): void
    {
        $m = $this->accessMatrix();
        $m['patientX']->patient->update(['biological_sex' => null, 'birth_date' => null]);

        $this->actingAs($m['nutriA'])
            ->postJson(route('nutritionist.evaluations.store', $m['patientX']->patient), $this->validPayload())
            ->assertStatus(422);
    }

    public function test_nutricionista_nao_vinculado_recebe_403_ao_criar_e_listar(): void
    {
        $m = $this->matrixWithMalePatient();
        $x = $m['patientX']->patient;
        $this->actingAs($m['nutriB']);

        $this->get(route('nutritionist.evaluations.create', $x))->assertForbidden();
        $this->get(route('nutritionist.evaluations.index', $x))->assertForbidden();
        $this->post(route('nutritionist.evaluations.store', $x), $this->validPayload())->assertForbidden();

        $this->assertSame(1, PhysicalEvaluations::where('patient_id', $x->id)->count(), 'só a avaliação do dataset existe');
    }

    public function test_formulario_traz_data_de_hoje_e_dobras_do_sexo_do_paciente(): void
    {
        $m = $this->matrixWithMalePatient();

        $this->actingAs($m['nutriA'])->get(route('nutritionist.evaluations.create', $m['patientX']->patient))
            ->assertOk()
            ->assertInertia(fn ($page) => $page
                ->where('today', now()->toDateString())
                ->where('skinfoldSites.0.key', 'fold_chest_mm')
                ->where('patient.name', $m['patientX']->name));
    }

    public function test_telas_nao_tem_resultados_fixos_nem_protocolos_removidos(): void
    {
        foreach (glob(resource_path('js/{pages/Nutritionist,Layouts/Components/Nutritionist}/{*,*/*}.vue'), GLOB_BRACE) as $file) {
            $content = file_get_contents($file);
            $this->assertDoesNotMatchRegularExpression('/22\.9|21\.5/', $content, $file);
            $this->assertStringNotContainsString('Pollock 7', $content, $file);
            $this->assertStringNotContainsString('Guedes', $content, $file);
        }
    }
}
