<?php

namespace App\Http\Controllers;

use App\Enums\AccountTypeEnum;
use App\Enums\ActivityLevelEnum;
use App\Enums\BiologicalSexEnum;
use App\Enums\ConsentTypeEnum;
use App\Enums\NutritionistSpecialtyEnum;
use App\Enums\ObjectivesEnum;
use App\Http\Requests\ChangePasswordRequest;
use App\Services\AuthService;
use App\Services\ConsentService;
use App\Services\PatientService;
use App\Services\UserService;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Inertia\Inertia;

class UserController extends Controller
{
    public function __construct(private UserService $userService, private AuthService $authService, private PatientService $patientService) {}

    public function redirectMyProfile()
    {
        $user = $this->userService->getAuthUser();

        if ($user->account_type == AccountTypeEnum::Nutritionist) {
            $user->load(['nutritionist']);

            return Inertia::render('Nutritionist/MyProfile', [
                'user' => $user,
                'enums' => NutritionistSpecialtyEnum::options(),
            ]);
        }

        $user->load(['patient.nutritionist.user']);

        $consents = app(ConsentService::class);

        return Inertia::render('User/MyProfile', [
            'user' => $user,
            'enums' => $this->getEnums(),
            'linkRequests' => $this->patientService->openLinkRequests($user)->map(fn ($r) => [
                'id' => $r->id,
                'nutritionist_name' => $r->nutritionist->user->name,
                'nutritionist_crn' => $r->nutritionist->crn,
                'expires_at' => $r->expires_at->toIso8601String(),
            ])->values(),
            'consentTexts' => [
                'nutritionist_access' => $consents->text(ConsentTypeEnum::NutritionistAccess),
            ],
        ]);
    }

    private function getEnums(): array
    {
        return [
            'objectives' => ObjectivesEnum::options(),
            'activity_levels' => ActivityLevelEnum::options(),
            'biological_sex' => BiologicalSexEnum::options(),
        ];
    }

    public function changePassword(ChangePasswordRequest $request)
    {
        try {
            DB::beginTransaction();
            $changed = $this->userService->changePassword($request);
            DB::commit();
            if ($changed) {
                $request->session()->regenerate();

                return redirect()->back()->with(['success' => 'Senha alterada com suceso!']);
            }

            return redirect()->back()->with(['error' => 'Digite uma senha diferente para alterar']);
        } catch (Exception $e) {
            DB::rollBack();

            return redirect()->back()->with('error', 'Erro ao tentar alterar a senha');
        }
    }

    public function deleteAccount(Request $request)
    {
        try {
            DB::beginTransaction();
            $deleted = $this->userService->deleteAccount();
            DB::commit();

            if ($deleted) {
                $this->authService->logoutAndInvalidate($request);

                return redirect()->route('login.redirect')->with('success', 'Sua conta foi desativada com sucesso.');
            }

            return redirect()->back()->with('error', 'Essa conta já está desativada.');
        } catch (Exception $e) {
            DB::rollBack();
            report($e);

            return redirect()->back()->with('error', 'Algo deu errado ao tentar desativar a conta');
        }
    }
}
