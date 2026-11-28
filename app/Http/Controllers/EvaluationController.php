<?php

namespace App\Http\Controllers;

use App\Enums\BiologicalSexEnum;
use App\Http\Requests\StoreEvaluationRequest;
use App\Models\Patient;
use App\Models\PhysicalEvaluations;
use App\Services\Evaluation\BodyCompositionCalculator;
use App\Services\Evaluation\InvalidMeasurementException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Inertia\Inertia;
use Inertia\Response;

class EvaluationController extends Controller
{
    private const SKINFOLD_LABELS = [
        'fold_triceps_mm' => 'Tríceps',
        'fold_chest_mm' => 'Peitoral',
        'fold_abdominal_mm' => 'Abdominal',
        'fold_suprailiac_mm' => 'Supra-ilíaca',
        'fold_thigh_mm' => 'Coxa',
    ];

    public function __construct(private BodyCompositionCalculator $calculator) {}

    /** Histórico de avaliações do paciente (autorização: `can:view,patient`). */
    public function index(Patient $patient): Response
    {
        $evaluations = $patient->physicalEvaluations()
            ->with('result')
            ->orderByDesc('evaluation_date')
            ->orderByDesc('id')
            ->get()
            ->map(fn (PhysicalEvaluations $e) => [
                'id' => $e->id,
                'evaluation_date' => $e->evaluation_date?->toDateString(),
                'weight_kg' => $e->weight_kg,
                'imc' => $e->result?->imc,
                'body_fat_percentage' => $e->result?->body_fat_percentage,
                'lean_mass' => $e->result?->lean_mass,
                'basal_metabolic_rate' => $e->result?->basal_metabolic_rate,
                'observations' => $e->observations,
            ]);

        return Inertia::render('Nutritionist/EvaluationsHistory', [
            'patient' => ['id' => $patient->id, 'name' => $patient->user->name],
            'evaluations' => $evaluations,
        ]);
    }

    /** Formulário (autorização: `can:treat,patient`). */
    public function create(Patient $patient): Response
    {
        $sex = BiologicalSexEnum::tryFrom((int) $patient->biological_sex);

        $sites = $sex
            ? array_map(fn ($key) => ['key' => $key, 'label' => self::SKINFOLD_LABELS[$key]], BodyCompositionCalculator::pollock3Sites($sex))
            : [];

        return Inertia::render('Nutritionist/EvaluationsForm', [
            'patient' => [
                'id' => $patient->id,
                'name' => $patient->user->name,
                'weight' => $patient->weight,
                'height' => $patient->height,
                'profile_complete' => $sex !== null && $patient->birth_date !== null,
            ],
            'skinfoldSites' => $sites,
            'today' => now()->toDateString(),
        ]);
    }

    /** Salva avaliação, medidas e resultado calculado, em transação (autorização: `can:treat,patient`). */
    public function store(StoreEvaluationRequest $request, Patient $patient): RedirectResponse
    {
        $sex = BiologicalSexEnum::tryFrom((int) $patient->biological_sex);

        if (! $sex || ! $patient->birth_date) {
            throw ValidationException::withMessages([
                'evaluation_date' => 'O paciente ainda não informou sexo biológico e data de nascimento no perfil.',
            ]);
        }

        $data = $request->validated();
        $age = (int) floor($patient->birth_date->diffInYears($data['evaluation_date']));

        try {
            $result = $this->calculator->calculatePollock3(
                $sex,
                $age,
                (float) $data['weight_kg'],
                (float) $data['height_cm'],
                collect(StoreEvaluationRequest::SKINFOLDS)->mapWithKeys(fn ($f) => [$f => $data[$f] ?? null])->filter(fn ($v) => $v !== null)->all(),
            );
        } catch (InvalidMeasurementException $e) {
            throw ValidationException::withMessages(['fold_thigh_mm' => $e->getMessage()]);
        }

        DB::transaction(function () use ($patient, $data, $result) {
            $patient->physicalEvaluations()->update(['is_previous' => true]);

            $evaluation = $patient->physicalEvaluations()->create([
                'nutritionist_id' => Auth::user()->nutritionist->id,
                'is_previous' => false,
                'evaluation_date' => $data['evaluation_date'],
                'weight_kg' => $data['weight_kg'],
                'height_cm' => $data['height_cm'],
                'observations' => $data['observations'] ?? null,
            ]);

            $evaluation->circumferences()->create(collect(StoreEvaluationRequest::CIRCUMFERENCES)->mapWithKeys(fn ($f) => [$f => $data[$f] ?? null])->all());
            $evaluation->skinFolds()->create(collect(StoreEvaluationRequest::SKINFOLDS)->mapWithKeys(fn ($f) => [$f => $data[$f] ?? null])->all());
            $evaluation->result()->create($result->toResultAttributes());
        });

        return redirect()->route('nutritionist.evaluations.index', $patient)->with('success', 'Avaliação registrada com sucesso!');
    }
}
