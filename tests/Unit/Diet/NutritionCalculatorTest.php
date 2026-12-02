<?php

namespace Tests\Unit\Diet;

use App\Services\Diet\NutritionCalculator;
use PHPUnit\Framework\TestCase;

class NutritionCalculatorTest extends TestCase
{
    private const RICE = ['calories' => 128, 'proteins' => 2.5, 'carbos' => 28.1, 'fats' => 0.2];

    private const CHICKEN = ['calories' => 159, 'proteins' => 32.0, 'carbos' => 0.0, 'fats' => 2.5];

    public function test_porcao_proporcional_aos_gramas(): void
    {
        $calc = new NutritionCalculator;

        // 150 g de arroz: fator 1,5.
        $r = $calc->forPortion(self::RICE, 150);

        $this->assertEqualsWithDelta(192.0, $r['calories'], 0.001);
        $this->assertEqualsWithDelta(3.75, $r['proteins'], 0.001);
        $this->assertEqualsWithDelta(42.15, $r['carbos'], 0.001);
        $this->assertEqualsWithDelta(0.3, $r['fats'], 0.001);
    }

    public function test_totais_de_refeicao_e_de_protocolo(): void
    {
        $calc = new NutritionCalculator;

        $almoco = $calc->forMeal([
            ['food' => self::RICE, 'quantity' => 150],
            ['food' => self::CHICKEN, 'quantity' => 120],
        ]);
        $this->assertEqualsWithDelta(192.0 + 190.8, $almoco['calories'], 0.001);
        $this->assertEqualsWithDelta(3.75 + 38.4, $almoco['proteins'], 0.001);

        $lanche = $calc->forMeal([['food' => self::CHICKEN, 'quantity' => 50]]);

        $total = $calc->forProtocol([$almoco, $lanche]);
        $this->assertEqualsWithDelta(192.0 + 190.8 + 79.5, $total['calories'], 0.001);
    }

    public function test_refeicao_vazia_tem_total_zero(): void
    {
        $this->assertSame(['calories' => 0.0, 'proteins' => 0.0, 'carbos' => 0.0, 'fats' => 0.0], (new NutritionCalculator)->forMeal([]));
    }
}
