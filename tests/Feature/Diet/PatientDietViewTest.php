<?php

namespace Tests\Feature\Diet;

use App\Models\Foods;
use App\Models\Protocols;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PatientDietViewTest extends TestCase
{
    use RefreshDatabase;

    public function test_nutricionista_monta_e_salva_e_paciente_ve_o_protocolo(): void
    {
        $m = $this->accessMatrix();
        Protocols::query()->delete(); // sem protocolo do dataset
        $rice = Foods::factory()->create(['name' => 'Arroz teste', 'calories' => 128, 'proteins' => 2.5, 'carbos' => 28.1, 'fats' => 0.2]);
        $chicken = Foods::factory()->create(['name' => 'Frango teste', 'calories' => 159, 'proteins' => 32, 'carbos' => 0, 'fats' => 2.5]);
        $x = $m['patientX']->patient;

        // O montador abre para o paciente certo.
        $this->actingAs($m['nutriA'])->get(route('nutritionist.redirect.diet_builder', $x))
            ->assertOk()->assertInertia(fn ($page) => $page->component('Nutritionist/DietBuilder')->where('patient.name', $m['patientX']->name));

        $this->post(route('nutritionist.protocols.store', $x), [
            'title' => 'Dieta da Semana 1',
            'meals' => [['title' => 'Almoço', 'time' => '12:30', 'foods' => [
                ['food_id' => $rice->id, 'quantity' => 150],
                ['food_id' => $chicken->id, 'quantity' => 120],
            ]]],
        ])->assertSessionHas('success');

        $this->actingAs($m['patientX'])->get(route('user.my-diet'))
            ->assertOk()
            ->assertInertia(fn ($page) => $page
                ->component('User/MyDiet')
                ->where('protocol.title', 'Dieta da Semana 1')
                ->has('protocol.meals', 1)
                ->where('protocol.meals.0.time', '12:30')
                ->where('protocol.meals.0.foods.0.name', 'Arroz teste')
                ->where('protocol.meals.0.foods.0.calories', 192)
                ->where('protocol.totals.calories', 382.8));
    }

    public function test_paciente_sem_protocolo_ve_estado_vazio(): void
    {
        $m = $this->accessMatrix();
        Protocols::query()->delete();

        $this->actingAs($m['patientX'])->get(route('user.my-diet'))
            ->assertOk()->assertInertia(fn ($page) => $page->where('protocol', null));
    }

    public function test_paciente_sem_vinculo_e_redirecionado_ao_perfil(): void
    {
        $m = $this->accessMatrix();

        $this->actingAs($m['patientY'])->get(route('user.my-diet'))->assertRedirect(route('user.my-profile'));
    }

    public function test_paciente_so_ve_o_proprio_protocolo_ativo(): void
    {
        $m = $this->accessMatrix(); // X tem protocolo ativo; Y (sem vínculo) não deve ver nada de X
        $y = $m['patientY'];
        $y->patient->update(['linked_nutritionist' => $m['nutriB']->nutritionist->id]);

        $payload = json_encode($this->actingAs($y)->get(route('user.my-diet'))->assertOk()->original->getData()['page']['props']['protocol']);

        $this->assertSame('null', $payload);
    }

    public function test_telas_nao_tem_dados_fixos_de_exemplo(): void
    {
        foreach (array_merge(glob(resource_path('js/pages/{Nutritionist,User}/*.vue'), GLOB_BRACE), glob(resource_path('js/Layouts/Components/Nutritionist/*/*.vue'))) as $file) {
            $content = file_get_contents($file);
            $this->assertDoesNotMatchRegularExpression('/Ana Silva|Opção 1|abriria um modal/', $content, $file);
        }
    }
}
