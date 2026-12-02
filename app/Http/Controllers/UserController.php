<?php

namespace App\Http\Controllers;

use App\Enums\AccountTypeEnum;
use App\Enums\ActivityLevelEnum;
use App\Enums\BiologicalSexEnum;
use App\Enums\NutritionistSpecialtyEnum;
use App\Enums\ObjectivesEnum;
use App\Http\Requests\ChangePasswordRequest;
use App\Services\AuthService;
use App\Services\UserService;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Inertia\Inertia;

class UserController extends Controller
{
    public function __construct(private UserService $userService, private AuthService $authService) {}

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

        return Inertia::render('User/MyProfile', [
            'user' => $user,
            'enums' => $this->getEnums(),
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
