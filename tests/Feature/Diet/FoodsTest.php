<?php

namespace Tests\Feature\Diet;

use App\Models\Foods;
use Database\Seeders\FoodsSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class FoodsTest extends TestCase
{
    use RefreshDatabase;

    public function test_seeder_e_idempotente_e_deixa_ao_menos_50_alimentos_com_fonte(): void
    {
        $this->seed(FoodsSeeder::class);
        $first = Foods::count();
        $this->seed(FoodsSeeder::class);

        $this->assertSame($first, Foods::count());
        $this->assertGreaterThanOrEqual(50, Foods::whereNotNull('source')->where('source', 'TACO')->count());
        $this->assertSame(0, Foods::whereNull('source')->count());
    }

    public function test_valores_conferidos_na_fonte(): void
    {
        $this->seed(FoodsSeeder::class);

        $food = Foods::where('name', 'Frango, peito, sem pele, grelhado')->firstOrFail();
        $this->assertEquals(159, $food->calories);
        $this->assertEquals(32.0, $food->proteins);
        $this->assertEquals(2.5, $food->fats);
    }

    public function test_busca_devolve_so_os_campos_listados_e_no_maximo_15(): void
    {
        $this->seed(FoodsSeeder::class);
        $this->actingAsPatient();

        $json = $this->getJson(route('foods.search', ['q' => 'a']))->assertOk()->json();

        $this->assertLessThanOrEqual(15, count($json));
        $this->assertCount(15, $json);
        foreach ($json as $item) {
            $this->assertEqualsCanonicalizing(['id', 'name', 'calories', 'carbos', 'fats', 'proteins'], array_keys($item));
        }
    }

    public function test_busca_filtra_por_nome(): void
    {
        $this->seed(FoodsSeeder::class);
        $this->actingAsPatient();

        $names = collect($this->getJson(route('foods.search', ['q' => 'feijão']))->assertOk()->json())->pluck('name');

        $this->assertCount(2, $names);
        $this->assertTrue($names->every(fn ($n) => str_contains(mb_strtolower($n), 'feijão')));
    }

    public function test_busca_trata_percentual_como_texto(): void
    {
        $this->seed(FoodsSeeder::class);
        $this->actingAsPatient();

        $this->getJson(route('foods.search', ['q' => '%']))->assertOk()->assertJson([]);
    }

    public function test_busca_exige_login(): void
    {
        $this->get(route('foods.search', ['q' => 'a']))->assertRedirect(route('login.redirect'));
    }
}
