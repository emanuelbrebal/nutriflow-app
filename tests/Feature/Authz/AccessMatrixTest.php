<?php

namespace Tests\Feature\Authz;

use App\Models\MealLogs;
use App\Models\Patient;
use App\Models\PhysicalEvaluations;
use App\Models\Protocols;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Route;
use Tests\TestCase;

class AccessMatrixTest extends TestCase
{
    use RefreshDatabase;

    /** Matriz esperada, por papel: [ver, alterar/criar/tratar]. */
    public function test_policies_seguem_a_matriz_de_papeis(): void
    {
        $m = $this->accessMatrix();
        $patientX = $m['patientX']->patient;

        // [papel, pode ver, pode tratar (criar/alterar avaliação e protocolo)]
        $cases = [
            ['nutriA', true, true],
            ['nutriB', false, false],
            ['patientX', true, false],
            ['patientY', false, false],
            ['inactiveNutri', false, false],
        ];

        foreach ($cases as [$role, $canView, $canTreat]) {
            $user = $m[$role];

            $this->assertSame($canView, Gate::forUser($user)->allows('view', $patientX), "{$role}: Patient.view");
            $this->assertSame($canView, Gate::forUser($user)->allows('view', $m['evaluation']), "{$role}: PhysicalEvaluations.view");
            $this->assertSame($canView, Gate::forUser($user)->allows('view', $m['protocol']), "{$role}: Protocols.view");
            $this->assertSame($canView, Gate::forUser($user)->allows('view', $m['mealLog']), "{$role}: MealLogs.view");

            $this->assertSame($canTreat, Gate::forUser($user)->allows('treat', $patientX), "{$role}: Patient.treat");
            $this->assertSame($canTreat, Gate::forUser($user)->allows('create', [PhysicalEvaluations::class, $patientX]), "{$role}: PhysicalEvaluations.create");
            $this->assertSame($canTreat, Gate::forUser($user)->allows('update', $m['evaluation']), "{$role}: PhysicalEvaluations.update");
            $this->assertSame($canTreat, Gate::forUser($user)->allows('create', [Protocols::class, $patientX]), "{$role}: Protocols.create");
            $this->assertSame($canTreat, Gate::forUser($user)->allows('update', $m['protocol']), "{$role}: Protocols.update");
            $this->assertSame($canTreat, Gate::forUser($user)->allows('delete', $m['protocol']), "{$role}: Protocols.delete");
        }

        // Diário alimentar: só o dono altera; o nutricionista autorizado apenas lê.
        $this->assertTrue(Gate::forUser($m['patientX'])->allows('update', $m['mealLog']));
        $this->assertFalse(Gate::forUser($m['nutriA'])->allows('update', $m['mealLog']));
        $this->assertFalse(Gate::forUser($m['patientY'])->allows('update', $m['mealLog']));
        $this->assertFalse(Gate::forUser($m['nutriA'])->allows('create', MealLogs::class));
        $this->assertTrue(Gate::forUser($m['patientY'])->allows('create', MealLogs::class));

        // Perfil do paciente: só o dono altera.
        $this->assertTrue(Gate::forUser($m['patientX'])->allows('update', $patientX));
        $this->assertFalse(Gate::forUser($m['nutriA'])->allows('update', $patientX));
    }

    public function test_consentimento_revogado_remove_o_acesso_do_nutricionista_vinculado(): void
    {
        $m = $this->accessMatrix();
        $patientX = $m['patientX']->patient;
        $this->assertTrue(Gate::forUser($m['nutriA'])->allows('view', $patientX));

        $m['patientX']->consents()->update(['revoked_at' => now()]);

        $this->assertFalse(Gate::forUser($m['nutriA'])->allows('view', $patientX));
        $this->assertFalse(Gate::forUser($m['nutriA'])->allows('treat', $patientX));
        $this->assertTrue(Gate::forUser($m['nutriA'])->allows('unlink', $patientX), 'continua vinculado, então pode desvincular');
    }

    public function test_rotas_de_recurso_do_paciente_por_papel(): void
    {
        $m = $this->accessMatrix();
        $x = $m['patientX']->patient;

        $urls = [
            route('nutritionist.redirect.set_new_evaluation', $x),
            route('nutritionist.redirect.diet_builder', $x),
        ];

        foreach ($urls as $url) {
            $this->get($url)->assertRedirect(route('login.redirect')); // visitante

            $this->actingAs($m['nutriB'])->get($url)->assertForbidden();
            $this->actingAs($m['patientY'])->get($url)->assertForbidden();
            $this->actingAs($m['patientX'])->get($url)->assertForbidden();
            $this->actingAs($m['nutriA'])->get($url)->assertOk();

            // Conta inativa: sessão encerrada e redirecionada ao login.
            $this->actingAs($m['inactiveNutri'])->get($url)->assertRedirect(route('login.redirect'));
        }
    }

    public function test_apos_desvincular_o_nutricionista_passa_a_receber_403(): void
    {
        $m = $this->accessMatrix();
        $x = $m['patientX']->patient;
        $url = route('nutritionist.redirect.set_new_evaluation', $x);

        $this->actingAs($m['nutriA'])->get($url)->assertOk();

        $this->actingAs($m['patientX'])->post(route('user.unlink-nutritionist.post'));

        $this->actingAs($m['nutriA'])->get($url)->assertForbidden();
    }

    public function test_nutricionista_b_nao_desvincula_paciente_do_a(): void
    {
        $m = $this->accessMatrix();
        $x = $m['patientX']->patient;

        $this->actingAs($m['nutriB'])->post(route('nutritionist.unlink-patient', $x))->assertForbidden();
        $this->actingAs($m['patientY'])->post(route('nutritionist.unlink-patient', $x))->assertForbidden();

        $this->assertNotNull($x->fresh()->linked_nutritionist);
    }

    public function test_my_patients_nao_vaza_pacientes_de_outro_nutricionista(): void
    {
        $m = $this->accessMatrix();

        $json = $this->actingAs($m['nutriA'])->get(route('nutritionist.my-patients'))
            ->assertOk()->assertInertia(fn ($page) => $page->has('patients', 1))
            ->original->getData()['page']['props']['patients'];

        $this->assertSame($m['patientX']->id, $json[0]['user']['id']);

        $payloadB = json_encode($this->actingAs($m['nutriB'])->get(route('nutritionist.my-patients'))->original->getData()['page']['props']);
        $this->assertStringNotContainsString($m['patientX']->email, $payloadB);
        $this->assertStringNotContainsString($m['patientX']->user_code, $payloadB);
        $this->assertStringNotContainsString($m['patientZ']->email, $payloadB);
    }

    public function test_scope_linked_to(): void
    {
        $m = $this->accessMatrix();

        $this->assertSame([$m['patientX']->patient->id], Patient::linkedTo($m['nutriA']->nutritionist)->pluck('id')->all());
        $this->assertSame(0, Patient::linkedTo($m['nutriB']->nutritionist)->count());
    }

    /** Falha se uma rota com {patient}, {evaluation} ou {protocol} não tiver autorização (`can:`). */
    public function test_toda_rota_com_recurso_de_paciente_tem_autorizacao(): void
    {
        $auditadas = 0;

        foreach (Route::getRoutes() as $route) {
            $params = $route->parameterNames();
            if (! array_intersect($params, ['patient', 'evaluation', 'protocol'])) {
                continue;
            }

            $temCan = collect($route->gatherMiddleware())->contains(fn ($mw) => is_string($mw) && str_starts_with($mw, 'can:'));
            $this->assertTrue($temCan, "Rota {$route->uri()} recebe recurso de paciente sem middleware can:");
            $auditadas++;
        }

        $this->assertGreaterThanOrEqual(3, $auditadas);
    }
}
