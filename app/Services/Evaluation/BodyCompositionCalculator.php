<?php

namespace App\Services\Evaluation;

use App\Enums\BiologicalSexEnum;
use App\Enums\CalculusProtocolEnum;

/**
 * Cálculos de composição corporal. Classe pura: não acessa banco nem framework.
 *
 * Apenas o protocolo Pollock 3 dobras está implementado (Pollock 7 e Guedes existem no enum,
 * mas ficam para uma fase futura).
 *
 * Fontes (coeficientes conferidos em páginas secundárias; os artigos originais não foram lidos
 * integralmente neste ambiente, ver observação no PR):
 *  - Jackson AS, Pollock ML. Generalized equations for predicting body density of men. Br J Nutr 1978;40:497-504.
 *  - Jackson AS, Pollock ML, Ward A. Generalized equations for predicting body density of women. Med Sci Sports Exerc 1980;12:175-182.
 *  - Siri WE. Body composition from fluid spaces and density. In: Techniques for Measuring Body Composition, 1961:223-244.
 *  - Mifflin MD et al. A new predictive equation for resting energy expenditure in healthy individuals. Am J Clin Nutr 1990;51:241-247.
 */
class BodyCompositionCalculator
{
    public const SKINFOLD_MIN_MM = 1.0;

    public const SKINFOLD_MAX_MM = 80.0;

    public const WEIGHT_MIN_KG = 20.0;

    public const WEIGHT_MAX_KG = 500.0;

    public const HEIGHT_MIN_CM = 50.0;

    public const HEIGHT_MAX_CM = 240.0;

    public const AGE_MIN_YEARS = 18;

    public const AGE_MAX_YEARS = 120;

    /** Dobras usadas por sexo no protocolo Pollock 3 (chaves = colunas de `skin_folds`). */
    public static function pollock3Sites(BiologicalSexEnum $sex): array
    {
        return match ($sex) {
            BiologicalSexEnum::Male => ['fold_chest_mm', 'fold_abdominal_mm', 'fold_thigh_mm'],
            BiologicalSexEnum::Female => ['fold_triceps_mm', 'fold_suprailiac_mm', 'fold_thigh_mm'],
        };
    }

    /**
     * Calcula todos os resultados pelo protocolo Pollock 3 dobras.
     *
     * @param  array<string, float|int>  $skinfoldsMm  precisa conter as dobras de {@see pollock3Sites()}
     *
     * @throws InvalidMeasurementException
     */
    public function calculatePollock3(BiologicalSexEnum $sex, int $ageYears, float $weightKg, float $heightCm, array $skinfoldsMm): BodyCompositionResult
    {
        $this->validateBody($ageYears, $weightKg, $heightCm);

        $sum = 0.0;
        foreach (self::pollock3Sites($sex) as $site) {
            if (! isset($skinfoldsMm[$site])) {
                throw new InvalidMeasurementException("Dobra obrigatória ausente: {$site}.");
            }
            $sum += $this->validateSkinfold($site, (float) $skinfoldsMm[$site]);
        }

        $density = $this->pollock3BodyDensity($sex, $sum, $ageYears);
        $bodyFat = $this->siriBodyFatPercentage($density);

        if ($bodyFat <= 0.0 || $bodyFat >= 100.0) {
            throw new InvalidMeasurementException('As dobras informadas resultam em um percentual de gordura fisiologicamente inviável. Confira as medidas.');
        }

        $fatMass = round($weightKg * $bodyFat / 100, 2);

        return new BodyCompositionResult(
            protocol: CalculusProtocolEnum::Pollock3,
            bmi: round($this->bmi($weightKg, $heightCm), 2),
            bodyDensity: round($density, 4),
            bodyFatPercentage: round($bodyFat, 2),
            fatMassKg: $fatMass,
            leanMassKg: round($weightKg - $fatMass, 2),
            basalMetabolicRate: round($this->basalMetabolicRate($sex, $ageYears, $weightKg, $heightCm), 2),
        );
    }

    /** IMC = peso (kg) / altura (m)². */
    public function bmi(float $weightKg, float $heightCm): float
    {
        $this->validateBody(self::AGE_MIN_YEARS, $weightKg, $heightCm);

        $heightM = $heightCm / 100;

        return $weightKg / ($heightM * $heightM);
    }

    /**
     * TMB (kcal/dia), Mifflin-St Jeor (1990): 10·peso(kg) + 6,25·altura(cm) − 5·idade(anos) + s,
     * com s = +5 (homens) e −161 (mulheres).
     */
    public function basalMetabolicRate(BiologicalSexEnum $sex, int $ageYears, float $weightKg, float $heightCm): float
    {
        $this->validateBody($ageYears, $weightKg, $heightCm);

        $base = 10 * $weightKg + 6.25 * $heightCm - 5 * $ageYears;

        return $base + ($sex === BiologicalSexEnum::Male ? 5 : -161);
    }

    /**
     * Densidade corporal (g/cm³) por 3 dobras, com S = soma das dobras em mm:
     *  - Homens (peitoral, abdominal, coxa; Jackson & Pollock 1978):
     *      D = 1,10938 − 0,0008267·S + 0,0000016·S² − 0,0002574·idade
     *  - Mulheres (tríceps, supra-ilíaca, coxa; Jackson, Pollock & Ward 1980):
     *      D = 1,0994921 − 0,0009929·S + 0,0000023·S² − 0,0001392·idade
     */
    public function pollock3BodyDensity(BiologicalSexEnum $sex, float $sumMm, int $ageYears): float
    {
        return match ($sex) {
            BiologicalSexEnum::Male => 1.10938 - 0.0008267 * $sumMm + 0.0000016 * $sumMm ** 2 - 0.0002574 * $ageYears,
            BiologicalSexEnum::Female => 1.0994921 - 0.0009929 * $sumMm + 0.0000023 * $sumMm ** 2 - 0.0001392 * $ageYears,
        };
    }

    /** % de gordura pela equação de Siri (1961): (495 / densidade) − 450. */
    public function siriBodyFatPercentage(float $bodyDensity): float
    {
        return 495 / $bodyDensity - 450;
    }

    private function validateBody(int $ageYears, float $weightKg, float $heightCm): void
    {
        if ($ageYears < self::AGE_MIN_YEARS || $ageYears > self::AGE_MAX_YEARS) {
            throw new InvalidMeasurementException('Idade fora da faixa aceita ('.self::AGE_MIN_YEARS.' a '.self::AGE_MAX_YEARS.' anos).');
        }
        if ($weightKg < self::WEIGHT_MIN_KG || $weightKg > self::WEIGHT_MAX_KG) {
            throw new InvalidMeasurementException('Peso fora da faixa aceita ('.self::WEIGHT_MIN_KG.' a '.self::WEIGHT_MAX_KG.' kg).');
        }
        if ($heightCm < self::HEIGHT_MIN_CM || $heightCm > self::HEIGHT_MAX_CM) {
            throw new InvalidMeasurementException('Altura fora da faixa aceita ('.self::HEIGHT_MIN_CM.' a '.self::HEIGHT_MAX_CM.' cm).');
        }
    }

    private function validateSkinfold(string $site, float $mm): float
    {
        if ($mm < self::SKINFOLD_MIN_MM || $mm > self::SKINFOLD_MAX_MM) {
            throw new InvalidMeasurementException("Dobra {$site} fora da faixa aceita (".self::SKINFOLD_MIN_MM.' a '.self::SKINFOLD_MAX_MM.' mm).');
        }

        return $mm;
    }
}
