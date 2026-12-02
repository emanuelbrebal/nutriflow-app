<?php

namespace App\Http\Controllers;

use App\Enums\NutritionistSpecialtyEnum;
use App\Http\Requests\CodeLinkRequest;
use App\Http\Requests\NutritionistOnboardingRequest;
use App\Http\Requests\NutritionistProfileUpdateRequest;
use App\Models\Patient;
use App\Services\NutritionistService;
use Exception;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Inertia\Inertia;
use Inertia\Response as InertiaResponse;

class NutritionistController extends Controller
{
    public function __construct(
        protected NutritionistService $nutritionistService
    ) {}

    public function redirectOnboardingForm(): InertiaResponse
    {
        return Inertia::render('Nutritionist/OnboardingForm', [
            'user' => Auth::user(),
            'enums' => [
                'specialties' => NutritionistSpecialtyEnum::options(),
            ],
        ]);
    }

    public function fillOnboardingForm(NutritionistOnboardingRequest $request): RedirectResponse
    {
        try {
            DB::beginTransaction();

            $userData = [
                'mobile_number' => $request->mobile_number,
            ];

            $nutritionistData = [
                'crn' => $request->crn,
                'specialty' => $request->specialty,
            ];

            $this->nutritionistService->updateProfile(
                user: Auth::user(),
                userData: $userData,
                nutritionistData: $nutritionistData,
                photo: $request->file('profile_picture'),
                activateAccount: true
            );

            DB::commit();

            return redirect()->route('nutritionist.my-patients')
                ->with('success', 'Perfil profissional configurado com sucesso!');
        } catch (\Throwable $e) {
            DB::rollBack();

            return redirect()->back()->with('error', 'Ocorreu um erro ao configurar o perfil. Por favor, tente novamente.');
        }
    }

    public function redirectMyPatients(): InertiaResponse
    {
        $user = Auth::user();

        $patients = $user->nutritionist
            ? Patient::linkedTo($user->nutritionist)->with('user')->get()
            : collect();

        return Inertia::render('Nutritionist/MyPatients', [
            'user' => $user,
            'patients' => $patients,
        ]);
    }

    public function linkPatient(CodeLinkRequest $request): RedirectResponse
    {
        try {
            $result = $this->nutritionistService->requestLink(Auth::user(), $request->input('code'));

            if (! $result['success']) {
                return back()->with('error', $result['message']);
            }

            return back()->with('success', 'Pedido de vínculo enviado. O paciente aparecerá na sua lista depois de aceitar.');
        } catch (\Throwable $e) {
            report($e);

            return back()->with('error', 'Ocorreu um erro inesperado ao tentar vincular o paciente. Tente novamente.');
        }
    }

    public function unlinkPatient(Patient $patient): RedirectResponse
    {
        try {
            DB::beginTransaction();
            $this->nutritionistService->unlinkPatient($patient);
            DB::commit();

            return back()->with('success', 'Paciente removido da sua lista com sucesso.');
        } catch (Exception $e) {
            DB::rollBack();
            report($e);

            return back()->with('error', 'Ocorreu um erro inesperado ao remover o paciente. Tente novamente.');
        }
    }

    public function redirectSetNewEvaluation(Patient $patient): InertiaResponse
    {
        return Inertia::render('Nutritionist/EvaluationsForm', [
            'patient' => ['id' => $patient->id, 'name' => $patient->user->name],
        ]);
    }

    public function redirectSetNewDietaryProtocol(Patient $patient): InertiaResponse
    {
        return Inertia::render('Nutritionist/DietBuilder', [
            'patient' => ['id' => $patient->id, 'name' => $patient->user->name],
        ]);
    }

    public function updateMyProfile(NutritionistProfileUpdateRequest $request): RedirectResponse
    {
        try {
            DB::beginTransaction();

            $data = $request->validated();

            $this->nutritionistService->updateProfile(
                Auth::user(),
                ['name' => $data['name'], 'mobile_number' => $data['mobile_number']],
                ['crn' => $data['crn'], 'specialty' => $data['specialty']],
                $request->file('profile_picture')
            );

            DB::commit();

            return back()->with('success', 'Perfil atualizado com sucesso!');
        } catch (\Throwable $e) {
            DB::rollBack();
            report($e);

            return back()->with('error', 'Ocorreu um erro ao atualizar o perfil. Tente novamente.');
        }
    }
}
