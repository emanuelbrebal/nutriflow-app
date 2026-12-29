<?php

namespace App\Http\Requests;

use App\Enums\BiologicalSexEnum;
use App\Enums\CalculusProtocolEnum;
use App\Models\Patient;
use App\Services\Evaluation\BodyCompositionCalculator as Calc;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreEvaluationRequest extends FormRequest
{
    /** Colunas de circunferência (cm), todas opcionais. */
    public const CIRCUMFERENCES = [
        'circ_neck_cm', 'circ_chest_cm', 'circ_waist_cm', 'circ_abdomen_cm',
        'circ_hip_cm', 'circ_arm_cm', 'circ_thigh_cm', 'circ_calf_cm',
    ];

    /** Dobras (mm): as do protocolo para o sexo do paciente são obrigatórias, as demais opcionais. */
    public const SKINFOLDS = [
        'fold_triceps_mm', 'fold_biceps_mm', 'fold_subscapular_mm', 'fold_chest_mm', 'fold_midaxillary_mm',
        'fold_suprailiac_mm', 'fold_abdominal_mm', 'fold_thigh_mm', 'fold_calf_mm',
    ];

    public function authorize(): bool
    {
        return true; // autorização feita pela Policy (`can:treat,patient`) na rota
    }

    public function rules(): array
    {
        /** @var Patient $patient */
        $patient = $this->route('patient');
        $sex = BiologicalSexEnum::tryFrom((int) $patient->biological_sex);
        $required = $sex ? Calc::pollock3Sites($sex) : [];

        $rules = [
            'evaluation_date' => ['required', 'date', 'before_or_equal:today'],
            'weight_kg' => ['required', 'numeric', 'min:'.Calc::WEIGHT_MIN_KG, 'max:'.Calc::WEIGHT_MAX_KG],
            'height_cm' => ['required', 'numeric', 'min:'.Calc::HEIGHT_MIN_CM, 'max:'.Calc::HEIGHT_MAX_CM],
            'calculus_protocol' => ['required', Rule::in([CalculusProtocolEnum::Pollock3->value])],
            'observations' => ['nullable', 'string', 'max:2000'],
        ];

        foreach (self::CIRCUMFERENCES as $field) {
            $rules[$field] = ['nullable', 'numeric', 'min:10', 'max:250'];
        }

        foreach (self::SKINFOLDS as $field) {
            $rules[$field] = [in_array($field, $required, true) ? 'required' : 'nullable', 'numeric', 'min:'.Calc::SKINFOLD_MIN_MM, 'max:'.Calc::SKINFOLD_MAX_MM];
        }

        return $rules;
    }

    public function attributes(): array
    {
        return [
            'evaluation_date' => 'data da avaliação',
            'weight_kg' => 'peso',
            'height_cm' => 'altura',
            'calculus_protocol' => 'protocolo de cálculo',
            'observations' => 'observações',
            'circ_neck_cm' => 'circunferência do pescoço',
            'circ_chest_cm' => 'circunferência do tórax',
            'circ_waist_cm' => 'circunferência da cintura',
            'circ_abdomen_cm' => 'circunferência do abdômen',
            'circ_hip_cm' => 'circunferência do quadril',
            'circ_arm_cm' => 'circunferência do braço',
            'circ_thigh_cm' => 'circunferência da coxa',
            'circ_calf_cm' => 'circunferência da panturrilha',
            'fold_triceps_mm' => 'dobra do tríceps',
            'fold_biceps_mm' => 'dobra do bíceps',
            'fold_subscapular_mm' => 'dobra subescapular',
            'fold_chest_mm' => 'dobra peitoral',
            'fold_midaxillary_mm' => 'dobra axilar média',
            'fold_suprailiac_mm' => 'dobra supra-ilíaca',
            'fold_abdominal_mm' => 'dobra abdominal',
            'fold_thigh_mm' => 'dobra da coxa',
            'fold_calf_mm' => 'dobra da panturrilha',
        ];
    }

    public function messages(): array
    {
        return [
            'required' => 'O campo :attribute é obrigatório.',
            'numeric' => 'O campo :attribute deve ser um número.',
            'min' => 'O campo :attribute deve ser no mínimo :min.',
            'max' => 'O campo :attribute deve ser no máximo :max.',
            'date' => 'O campo :attribute deve ser uma data válida.',
            'before_or_equal' => 'A data da avaliação não pode ser futura.',
            'calculus_protocol.in' => 'Somente o protocolo Pollock 3 dobras está disponível.',
        ];
    }
}
