<?php

namespace Tests\Feature\Diet;

use App\Models\Foods;
use App\Models\Protocols;
use App\Services\Diet\ProtocolService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProtocolStoreTest extends TestCase
{
    use RefreshDatabase;

    private function foods(): array
    {
        return [
            'rice' => Foods::factory()->create(['name' => 'Arroz teste', 'calories' => 128, 'proteins' => 2.5, 'carbos' => 28.1, 'fats' => 0.2]),
            'chicken' => Foods::factory()->create(['name' => 'Frango teste', 'calories' => 159, 'proteins' => 32, 'carbos' => 0, 'fats' => 2.5]),
        ];
    }

    private function payload(array $foods, array $override = []): array
    {
        return array_merge([
            'title' => 'Protocolo de teste',
            'meals' => [
                ['title' => 'Almoço', 'time' => '12:30', 'foods' => [
                    ['food_id' => $foods['rice']->id, 'quantity' => 150],
                    ['food_id' => $foods['chicken']->id, 'quantity' => 120],
                ]],
                ['title' => 'Lanche', 'time' => '16:00', 'foods' => [
                    ['food_id' => $foods['chicken']->id, 'quantity' => 50],
                ]],
            ],
        ], $override);
    }

    public function test_cria_protocolo_com_duas_refeicoes_e_totais_batem_com_o_calculo_manual(): void
    {
        $m = $this->accessMatrix();
        $foods = $this->foods();
        $x = $m['patientX']->patient;

        $this->actingAs($m['nutriA'])
            ->post(route('nutritionist.protocols.store', $x), $this->payload($foods))
            ->assertRedirect()->assertSessionHas('success');

        $protocol = Protocols::where('patient_id', $x->id)->where('title', 'Protocolo de teste')->firstOrFail();
        $this->assertSame($m['nutriA']->nutritionist->id, $protocol->nutritionist_id);
        $this->assertTrue($protocol->is_active);
        $this->assertSame(['Almoço', 'Lanche'], $protocol->meals->pluck('title')->all());
        $this->assertSame([0, 1], $protocol->meals->pluck('order')->all());

        $totals = app(ProtocolService::class)->totals($protocol);
        [$almoco, $lanche] = $protocol->meals;

        // Almoço: 150 g arroz + 120 g frango = 192 + 190,8 kcal; lanche: 50 g frango = 79,5 kcal.
        $this->assertEqualsWithDelta(382.8, $totals['meals'][$almoco->id]['calories'], 0.001);
        $this->assertEqualsWithDelta(79.5, $totals['meals'][$lanche->id]['calories'], 0.001);
        $this->assertEqualsWithDelta(462.3, $totals['total']['calories'], 0.001);
        $this->assertEqualsWithDelta(3.75 + 38.4 + 16.0, $totals['total']['proteins'], 0.001);
        $this->assertSame('g', $almoco->foods->first()->pivot->unit);
    }

    public function test_protocolo_ativo_anterior_e_desativado(): void
    {
        $m = $this->accessMatrix();
        $foods = $this->foods();
        $x = $m['patientX']->patient;
        $old = $m['protocol']; // ativo, do dataset
        $this->assertTrue($old->is_active);

        $this->actingAs($m['nutriA'])->post(route('nutritionist.protocols.store', $x), $this->payload($foods));

        $this->assertFalse($old->fresh()->is_active);
        $this->assertSame(1, Protocols::where('patient_id', $x->id)->where('is_active', true)->count());
    }

    public function test_nutricionista_nao_vinculado_e_outros_papeis_recebem_403(): void
    {
        $m = $this->accessMatrix();
        $foods = $this->foods();
        $x = $m['patientX']->patient;

        foreach (['nutriB', 'patientX', 'patientY'] as $role) {
            $this->actingAs($m[$role])->post(route('nutritionist.protocols.store', $x), $this->payload($foods))->assertForbidden();
        }

        $this->assertSame(1, Protocols::where('patient_id', $x->id)->count(), 'só o protocolo do dataset');
    }

    public function test_payload_invalido_retorna_422(): void
    {
        $m = $this->accessMatrix();
        $foods = $this->foods();
        $url = route('nutritionist.protocols.store', $m['patientX']->patient);
        $this->actingAs($m['nutriA']);

        $this->postJson($url, ['title' => 'x'])->assertStatus(422)->assertJsonValidationErrors('meals');
        $this->postJson($url, $this->payload($foods, ['meals' => [['title' => 'Almoço', 'time' => '12:30', 'foods' => []]]]))
            ->assertStatus(422)->assertJsonValidationErrors('meals.0.foods');
        $this->postJson($url, $this->payload($foods, ['meals' => [['title' => 'Almoço', 'time' => '12:30', 'foods' => [['food_id' => $foods['rice']->id, 'quantity' => 0]]]]]))
            ->assertStatus(422)->assertJsonValidationErrors('meals.0.foods.0.quantity');
        $this->postJson($url, $this->payload($foods, ['meals' => [['title' => 'Almoço', 'time' => '25:99', 'foods' => [['food_id' => $foods['rice']->id, 'quantity' => 10]]]]]))
            ->assertStatus(422)->assertJsonValidationErrors('meals.0.time');
        $this->postJson($url, $this->payload($foods, ['meals' => [['title' => 'Almoço', 'time' => '12:30', 'foods' => [['food_id' => 999999, 'quantity' => 10]]]]]))
            ->assertStatus(422)->assertJsonValidationErrors('meals.0.foods.0.food_id');

        $this->assertSame(1, Protocols::count(), 'nada foi criado além do dataset');
    }
}
