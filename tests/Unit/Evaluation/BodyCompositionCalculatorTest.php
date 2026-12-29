<?php

namespace Tests\Unit\Evaluation;

use App\Enums\BiologicalSexEnum;
use App\Enums\CalculusProtocolEnum;
use App\Services\Evaluation\BodyCompositionCalculator;
use App\Services\Evaluation\InvalidMeasurementException;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

/**
 * Teste puro (sem banco nem framework). Valores esperados calculados à mão a partir das
 * equações originais (ver docblocks do calculator).
 */
class BodyCompositionCalculatorTest extends TestCase
{
    private BodyCompositionCalculator $calc;

    protected function setUp(): void
    {
        $this->calc = new BodyCompositionCalculator;
    }

    public function test_imc(): void
    {
        $this->assertEqualsWithDelta(22.857, $this->calc->bmi(70, 175), 0.001);
    }

    public function test_tmb_masculina_mifflin(): void
    {
        // 10*80 + 6.25*180 - 5*30 + 5 = 1780
        $this->assertEqualsWithDelta(1780.0, $this->calc->basalMetabolicRate(BiologicalSexEnum::Male, 30, 80, 180), 0.001);
    }

    public function test_tmb_feminina_mifflin(): void
    {
        // 10*60 + 6.25*165 - 5*30 - 161 = 1320.25
        $this->assertEqualsWithDelta(1320.25, $this->calc->basalMetabolicRate(BiologicalSexEnum::Female, 30, 60, 165), 0.001);
    }

    public function test_pollock3_masculino(): void
    {
        // S = 10 + 20 + 15 = 45, idade 30: D = 1.0676965 -> Siri 13.6149 %
        $r = $this->calc->calculatePollock3(BiologicalSexEnum::Male, 30, 80, 180, ['fold_chest_mm' => 10, 'fold_abdominal_mm' => 20, 'fold_thigh_mm' => 15]);

        $this->assertEqualsWithDelta(1.0677, $r->bodyDensity, 0.0001);
        $this->assertEqualsWithDelta(13.61, $r->bodyFatPercentage, 0.01);
        $this->assertSame(CalculusProtocolEnum::Pollock3, $r->protocol);
    }

    public function test_pollock3_feminino(): void
    {
        // S = 20 + 25 + 15 = 60, idade 28: D = 1.0443005 -> Siri 24.0015 %
        $r = $this->calc->calculatePollock3(BiologicalSexEnum::Female, 28, 60, 165, ['fold_triceps_mm' => 20, 'fold_suprailiac_mm' => 25, 'fold_thigh_mm' => 15]);

        $this->assertEqualsWithDelta(1.0443, $r->bodyDensity, 0.0001);
        $this->assertEqualsWithDelta(24.00, $r->bodyFatPercentage, 0.01);
    }

    public function test_massa_gorda_mais_massa_magra_igual_ao_peso(): void
    {
        $r = $this->calc->calculatePollock3(BiologicalSexEnum::Male, 30, 83.7, 180, ['fold_chest_mm' => 10, 'fold_abdominal_mm' => 20, 'fold_thigh_mm' => 15]);

        $this->assertEqualsWithDelta(83.7, $r->fatMassKg + $r->leanMassKg, 0.001);
        $this->assertEqualsWithDelta(83.7 * 13.61 / 100, $r->fatMassKg, 0.02);
    }

    public function test_dobras_de_outro_sexo_nao_sao_usadas(): void
    {
        $this->expectException(InvalidMeasurementException::class);

        // Mulher sem tríceps/supra-ilíaca (só com as dobras masculinas).
        $this->calc->calculatePollock3(BiologicalSexEnum::Female, 28, 60, 165, ['fold_chest_mm' => 10, 'fold_abdominal_mm' => 20, 'fold_thigh_mm' => 15]);
    }

    public static function foraDeFaixa(): array
    {
        $ok = ['fold_chest_mm' => 10, 'fold_abdominal_mm' => 20, 'fold_thigh_mm' => 15];

        return [
            'dobra abaixo de 1 mm' => [30, 80, 180, [...$ok, 'fold_chest_mm' => 0.5]],
            'dobra acima de 80 mm' => [30, 80, 180, [...$ok, 'fold_abdominal_mm' => 81]],
            'peso abaixo de 20 kg' => [30, 19, 180, $ok],
            'peso acima de 500 kg' => [30, 501, 180, $ok],
            'altura abaixo de 50 cm' => [30, 80, 49, $ok],
            'altura acima de 240 cm' => [30, 80, 241, $ok],
            'menor de 18 anos' => [17, 80, 180, $ok],
        ];
    }

    #[DataProvider('foraDeFaixa')]
    public function test_entradas_fora_de_faixa_lancam_excecao(int $age, float $weight, float $height, array $folds): void
    {
        $this->expectException(InvalidMeasurementException::class);

        $this->calc->calculatePollock3(BiologicalSexEnum::Male, $age, $weight, $height, $folds);
    }

    public function test_percentual_de_gordura_inviavel_lanca_excecao(): void
    {
        $this->expectException(InvalidMeasurementException::class);

        // Soma mínima (3 mm) aos 18 anos produz percentual negativo pela equação.
        $this->calc->calculatePollock3(BiologicalSexEnum::Male, 18, 80, 180, ['fold_chest_mm' => 1, 'fold_abdominal_mm' => 1, 'fold_thigh_mm' => 1]);
    }

    public function test_resultado_para_gravar_em_results(): void
    {
        $r = $this->calc->calculatePollock3(BiologicalSexEnum::Male, 30, 80, 180, ['fold_chest_mm' => 10, 'fold_abdominal_mm' => 20, 'fold_thigh_mm' => 15]);

        $attrs = $r->toResultAttributes();
        $this->assertSame(['calculus_protocol', 'imc', 'body_fat_percentage', 'fat_mass', 'lean_mass', 'basal_metabolic_rate'], array_keys($attrs));
        $this->assertEqualsWithDelta(1780.0, $attrs['basal_metabolic_rate'], 0.001);
    }
}
