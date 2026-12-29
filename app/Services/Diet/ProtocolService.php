<?php

namespace App\Services\Diet;

use App\Enums\ObjectivesEnum;
use App\Models\Foods;
use App\Models\Nutritionist;
use App\Models\Patient;
use App\Models\Protocols;
use Illuminate\Support\Facades\DB;

class ProtocolService
{
    public function __construct(private NutritionCalculator $calculator) {}

    /**
     * Cria o protocolo (dieta) com refeições e alimentos e desativa o protocolo ativo anterior do paciente.
     *
     * @param  array{title: string, start_date?: ?string, end_date?: ?string, objective?: ?int, message?: ?string, meals: array<int, array{title: string, time: string, description?: ?string, foods: array<int, array{food_id: int, quantity: float|int}>}>}  $data
     */
    public function create(Patient $patient, Nutritionist $nutritionist, array $data): Protocols
    {
        return DB::transaction(function () use ($patient, $nutritionist, $data) {
            Protocols::where('patient_id', $patient->id)->where('is_active', true)->update(['is_active' => false]);

            $start = $data['start_date'] ?? now()->toDateString();

            $protocol = Protocols::create([
                'patient_id' => $patient->id,
                'nutritionist_id' => $nutritionist->id,
                'title' => $data['title'],
                'start_date' => $start,
                'end_date' => $data['end_date'] ?? now()->parse($start)->addDays(30)->toDateString(),
                'objective' => $data['objective'] ?? $patient->main_objective ?? ObjectivesEnum::WeightLoss->value,
                'message' => $data['message'] ?? null,
                'is_active' => true,
            ]);

            foreach (array_values($data['meals']) as $order => $mealData) {
                $meal = $protocol->meals()->create([
                    'title' => $mealData['title'],
                    'description' => $mealData['description'] ?? null,
                    'time' => $mealData['time'],
                    'order' => $order,
                ]);

                foreach ($mealData['foods'] as $item) {
                    $meal->foods()->attach($item['food_id'], ['quantity' => $item['quantity'], 'unit' => 'g']);
                }
            }

            return $protocol->load('meals.foods');
        });
    }

    /**
     * Totais de um protocolo já salvo (por refeição e geral).
     *
     * @return array{meals: array<int, array>, total: array}
     */
    public function totals(Protocols $protocol): array
    {
        $protocol->loadMissing('meals.foods');

        $meals = [];
        foreach ($protocol->meals as $meal) {
            $meals[$meal->id] = $this->calculator->forMeal($meal->foods->map(fn (Foods $food) => [
                'food' => $food->only(['calories', 'proteins', 'carbos', 'fats']),
                'quantity' => $food->pivot->quantity,
            ]));
        }

        return ['meals' => $meals, 'total' => $this->calculator->forProtocol($meals)];
    }
}
