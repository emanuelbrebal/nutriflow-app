<?php

namespace App\Services\Diet;

/**
 * Calorias e macronutrientes a partir de quantidade em gramas.
 * Os valores dos alimentos são por 100 g (colunas `calories`, `proteins`, `carbos`, `fats` de `foods`).
 * O montador de dieta no cliente usa a mesma regra: quantidade_g / 100 * valor_por_100g.
 */
class NutritionCalculator
{
    /**
     * @param  array{calories: float|int, proteins: float|int, carbos: float|int, fats: float|int}  $per100g
     * @return array{calories: float, proteins: float, carbos: float, fats: float}
     */
    public function forPortion(array $per100g, float $grams): array
    {
        $factor = $grams / 100;

        return [
            'calories' => $per100g['calories'] * $factor,
            'proteins' => $per100g['proteins'] * $factor,
            'carbos' => $per100g['carbos'] * $factor,
            'fats' => $per100g['fats'] * $factor,
        ];
    }

    /**
     * Totais de uma refeição: lista de itens com os valores por 100 g do alimento e a quantidade em gramas.
     *
     * @param  iterable<array{food: array, quantity: float|int}>  $items
     * @return array{calories: float, proteins: float, carbos: float, fats: float}
     */
    public function forMeal(iterable $items): array
    {
        $total = ['calories' => 0.0, 'proteins' => 0.0, 'carbos' => 0.0, 'fats' => 0.0];

        foreach ($items as $item) {
            foreach ($this->forPortion($item['food'], (float) $item['quantity']) as $key => $value) {
                $total[$key] += $value;
            }
        }

        return $total;
    }

    /**
     * Total do protocolo: soma dos totais das refeições (mesmo formato de {@see forMeal()}).
     *
     * @param  iterable<array{calories: float, proteins: float, carbos: float, fats: float}>  $mealTotals
     */
    public function forProtocol(iterable $mealTotals): array
    {
        $total = ['calories' => 0.0, 'proteins' => 0.0, 'carbos' => 0.0, 'fats' => 0.0];

        foreach ($mealTotals as $meal) {
            foreach ($total as $key => $_) {
                $total[$key] += $meal[$key];
            }
        }

        return $total;
    }
}
