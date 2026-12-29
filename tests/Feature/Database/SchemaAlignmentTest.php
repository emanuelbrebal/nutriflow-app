<?php

namespace Tests\Feature\Database;

use App\Models\Foods;
use App\Models\Meals;
use App\Models\Patient;
use App\Models\Protocols;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\Relation;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Schema;
use ReflectionClass;
use ReflectionMethod;
use Tests\TestCase;

class SchemaAlignmentTest extends TestCase
{
    use RefreshDatabase;

    /** @return list<class-string<Model>> */
    private function models(): array
    {
        $classes = [];
        foreach (glob(app_path('Models/*.php')) as $file) {
            $class = 'App\\Models\\'.basename($file, '.php');
            if (is_subclass_of($class, Model::class)) {
                $classes[] = $class;
            }
        }

        $this->assertNotEmpty($classes);

        return $classes;
    }

    public function test_fillable_de_todos_os_models_existe_na_tabela(): void
    {
        foreach ($this->models() as $class) {
            $model = new $class;
            $this->assertTrue(Schema::hasTable($model->getTable()), "{$class}: tabela {$model->getTable()} não existe");

            foreach ($model->getFillable() as $column) {
                $this->assertTrue(
                    Schema::hasColumn($model->getTable(), $column),
                    "{$class}: coluna fillable '{$column}' não existe em {$model->getTable()}"
                );
            }
        }
    }

    public function test_todas_as_relacoes_declaradas_executam_sem_erro_sql(): void
    {
        $executadas = 0;

        foreach ($this->models() as $class) {
            $reflection = new ReflectionClass($class);

            foreach ($reflection->getMethods(ReflectionMethod::IS_PUBLIC) as $method) {
                if ($method->class !== $class || $method->getFileName() !== $reflection->getFileName() || $method->isStatic() || $method->getNumberOfRequiredParameters() > 0 || $method->hasReturnType()) {
                    continue;
                }

                if (preg_match('/^(get|set|scope|is|boot)/', $method->name)) {
                    continue;
                }

                $relation = (new $class)->{$method->name}();
                if (! $relation instanceof Relation) {
                    continue;
                }

                // Executa o SQL da relação (valida tabelas, colunas e FKs); o resultado em si não importa.
                $relation->getQuery()->toBase()->limit(1)->get();
                $executadas++;
            }
        }

        $this->assertGreaterThan(10, $executadas);
    }

    public function test_paciente_com_protocolo_ativo_carrega_refeicoes_e_alimentos(): void
    {
        $patientUser = $this->actingAsPatient();
        $patient = $patientUser->patient;

        $protocol = Protocols::factory()->create(['patient_id' => $patient->id, 'nutritionist_id' => null]);
        $meal = Meals::factory()->create(['protocol_id' => $protocol->id, 'order' => 1]);
        $food = Foods::factory()->create();
        $meal->foods()->attach($food->id, ['quantity' => 150, 'unit' => 'g']);

        $loaded = Patient::find($patient->id)->load('activeProtocol.meals.foods');

        $this->assertCount(1, $loaded->activeProtocol->meals);
        $pivot = $loaded->activeProtocol->meals->first()->foods->first()->pivot;
        $this->assertSame('150g', $pivot->formatted_quantity);
    }

    public function test_nenhum_arquivo_referencia_o_modelo_de_dieta_antigo(): void
    {
        $arquivos = array_merge(
            glob(app_path('{*,*/*}/*.php'), GLOB_BRACE),
            glob(database_path('{migrations,factories,seeders}/*.php'), GLOB_BRACE),
        );

        foreach ($arquivos as $arquivo) {
            $conteudo = file_get_contents($arquivo);
            $this->assertDoesNotMatchRegularExpression('/\b(Diets|DietMeals)\b|diet_meal_foods|diets_meals/', $conteudo, $arquivo);
        }
    }
}
