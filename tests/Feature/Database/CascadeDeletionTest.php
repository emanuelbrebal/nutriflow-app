<?php

namespace Tests\Feature\Database;

use App\Models\Circumferences;
use App\Models\Foods;
use App\Models\MealLogItems;
use App\Models\MealLogs;
use App\Models\Meals;
use App\Models\Nutritionist;
use App\Models\Patient;
use App\Models\PhysicalEvaluations;
use App\Models\Protocols;
use App\Models\Results;
use App\Models\SkinFolds;
use App\Models\User;
use Illuminate\Database\QueryException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CascadeDeletionTest extends TestCase
{
    use RefreshDatabase;

    /** Monta um paciente completo (dados fictícios) vinculado a um nutricionista. */
    private function seedPatientGraph(): array
    {
        $nutriUser = User::factory()->nutritionist()->create();
        $nutri = $nutriUser->nutritionist;
        $patientUser = User::factory()->patient()->create();
        $patient = $patientUser->patient;
        $patient->update(['linked_nutritionist' => $nutri->id]);

        $evaluation = PhysicalEvaluations::factory()->create(['patient_id' => $patient->id, 'nutritionist_id' => $nutri->id]);
        Results::factory()->create(['physical_evaluation_id' => $evaluation->id]);
        Circumferences::factory()->create(['physical_evaluation_id' => $evaluation->id]);
        SkinFolds::factory()->create(['physical_evaluation_id' => $evaluation->id]);

        $protocol = Protocols::factory()->create(['patient_id' => $patient->id, 'nutritionist_id' => $nutri->id]);
        $meal = Meals::factory()->create(['protocol_id' => $protocol->id]);
        $food = Foods::factory()->create();
        $meal->foods()->attach($food->id, ['quantity' => 100, 'unit' => 'g']);

        $log = MealLogs::create(['user_id' => $patientUser->id, 'meal_id' => $meal->id, 'eaten_at' => now()]);
        MealLogItems::create(['meal_log_id' => $log->id, 'food_id' => $food->id, 'food_name' => $food->name, 'quantity' => 100, 'unit' => 'g']);

        return compact('nutriUser', 'nutri', 'patientUser', 'patient', 'protocol', 'evaluation');
    }

    public function test_apagar_usuario_paciente_remove_tudo_em_cascata(): void
    {
        $g = $this->seedPatientGraph();

        $g['patientUser']->delete();

        foreach (['patients', 'physical_evaluations', 'results', 'circumferences', 'skin_folds', 'protocols', 'meals', 'meals_foods', 'meal_logs', 'meal_log_items'] as $table) {
            $this->assertDatabaseCount($table, 0);
        }
        $this->assertDatabaseHas('nutritionists', ['id' => $g['nutri']->id]);
        $this->assertDatabaseCount('foods', 1);
    }

    public function test_apagar_usuario_nutricionista_anula_referencias_e_mantem_dados_do_paciente(): void
    {
        $g = $this->seedPatientGraph();

        $g['nutriUser']->delete();

        $this->assertDatabaseMissing('nutritionists', ['id' => $g['nutri']->id]);
        $this->assertNull($g['patient']->fresh()->linked_nutritionist);
        $this->assertNull($g['protocol']->fresh()->nutritionist_id);
        $this->assertNull($g['evaluation']->fresh()->nutritionist_id);
        $this->assertDatabaseHas('protocols', ['id' => $g['protocol']->id]);
        $this->assertDatabaseHas('physical_evaluations', ['id' => $g['evaluation']->id]);
        $this->assertDatabaseCount('meal_logs', 1);
    }

    public function test_duas_linhas_de_paciente_para_o_mesmo_usuario_sao_rejeitadas(): void
    {
        $user = User::factory()->patient()->create();

        $this->expectException(QueryException::class);
        Patient::factory()->create(['user_id' => $user->id]);
    }

    public function test_duas_linhas_de_nutricionista_para_o_mesmo_usuario_sao_rejeitadas(): void
    {
        $user = User::factory()->nutritionist()->create();

        $this->expectException(QueryException::class);
        Nutritionist::factory()->create(['user_id' => $user->id]);
    }

    public function test_avaliacao_fisica_usa_colunas_em_cm_e_protocolo_de_calculo(): void
    {
        $g = $this->seedPatientGraph();
        $evaluation = $g['evaluation']->fresh();

        $this->assertNotNull($evaluation->circumferences->circ_waist_cm);
        $this->assertNotNull($evaluation->result->calculus_protocol);
        $this->assertFalse($evaluation->is_previous);
        $this->assertCount(1, $g['patient']->physicalEvaluations);
        $this->assertSame($g['nutri']->id, $evaluation->nutritionist->id);
        $this->assertInstanceOf(Nutritionist::class, $evaluation->nutritionist);
    }
}
