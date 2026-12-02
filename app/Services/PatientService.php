<?php

namespace App\Services;

use App\Enums\AccountTypeEnum;
use App\Enums\ConsentTypeEnum;
use App\Enums\LinkRequestStatusEnum;
use App\Enums\StatusEnum;
use App\Http\Requests\PatientOnboardingUpdateRequest;
use App\Models\LinkRequest;
use App\Models\Patient;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class PatientService
{
    public function __construct(private ConsentService $consents) {}

    /**
     * Fluxo B: o paciente informa o código do nutricionista (vínculo imediato, com consentimento).
     * Toda falha devolve a mesma mensagem genérica.
     */
    public function linkNutritionist(User $patientUser, string $code): array
    {
        $fail = ['success' => false, 'message' => ConsentService::INVALID_CODE_MESSAGE];

        $nutritionistUser = User::where('user_code', strtoupper($code))
            ->where('account_type', AccountTypeEnum::Nutritionist)
            ->where('account_status', StatusEnum::Active->value)
            ->first();

        $patient = $patientUser->patient;

        if (! $nutritionistUser || ! $nutritionistUser->nutritionist || ! $patient || $patient->linked_nutritionist !== null) {
            return $fail;
        }

        DB::transaction(function () use ($patientUser, $patient, $nutritionistUser) {
            $this->consents->record($patientUser, ConsentTypeEnum::NutritionistAccess);
            $patient->update(['linked_nutritionist' => $nutritionistUser->nutritionist->id]);
            $this->closeOpenRequests($patient, LinkRequestStatusEnum::Accepted);
        });

        return ['success' => true, 'nutritionist_name' => $nutritionistUser->name];
    }

    /** Pedidos de vínculo pendentes e válidos do paciente, para exibir no perfil. */
    public function openLinkRequests(User $patientUser)
    {
        $patient = $patientUser->patient;

        if (! $patient || $patient->linked_nutritionist !== null) {
            return collect();
        }

        return $patient->linkRequests()->open()->with('nutritionist.user')->latest()->get();
    }

    /** Aceita ou recusa um pedido. Só o paciente dono do pedido pode responder. */
    public function respondToLinkRequest(User $patientUser, LinkRequest $request, bool $accept): array
    {
        $patient = $patientUser->patient;

        if (! $patient || $request->patient_id !== $patient->id || ! $request->isOpen()) {
            return ['success' => false, 'message' => 'Este pedido de vínculo não está mais disponível.'];
        }

        if ($accept && $patient->linked_nutritionist !== null) {
            return ['success' => false, 'message' => 'Este pedido de vínculo não está mais disponível.'];
        }

        DB::transaction(function () use ($patientUser, $patient, $request, $accept) {
            if ($accept) {
                $this->consents->record($patientUser, ConsentTypeEnum::NutritionistAccess);
                $patient->update(['linked_nutritionist' => $request->nutritionist_id]);
                $this->closeOpenRequests($patient, LinkRequestStatusEnum::Declined);
            }

            $request->update([
                'status' => $accept ? LinkRequestStatusEnum::Accepted : LinkRequestStatusEnum::Declined,
                'responded_at' => now(),
            ]);
        });

        return ['success' => true, 'accepted' => $accept];
    }

    /** Fecha os pedidos pendentes do paciente com o status informado. */
    private function closeOpenRequests(Patient $patient, LinkRequestStatusEnum $status): void
    {
        $patient->linkRequests()->open()->update(['status' => $status->value, 'responded_at' => now()]);
    }

    public function unlinkNutritionist(User $user): void
    {
        if ($user->patient) {
            $user->patient->update(['linked_nutritionist' => null]);
            $this->consents->revoke($user, ConsentTypeEnum::NutritionistAccess);
        }
    }

    public function updateProfile(User $user, PatientOnboardingUpdateRequest $request): void
    {
        $userData = $request->only(['name', 'mobile_number']);
        $userData['account_status'] = StatusEnum::Active->value;

        if ($request->hasFile('profile_picture')) {
            $photo = $request->file('profile_picture');
            $newPath = $this->handleProfilePictureUpload($user, $photo);
            $userData['profile_picture_path'] = $newPath;
        }

        $user->update($userData);

        $patientData = $request->only([
            'birth_date',
            'biological_sex',
            'height',
            'weight',
            'main_objective',
            'activity_level',
        ]);

        $user->patient()->updateOrCreate(
            ['user_id' => $user->id],
            $patientData
        );

        if ($request->boolean('consent')) {
            $this->consents->record($user, ConsentTypeEnum::HealthDataProcessing);
        }
    }

    private function handleProfilePictureUpload(User $user, UploadedFile $photo): string
    {
        $oldPath = $user->profile_picture_path;
        if ($oldPath && Storage::disk('public')->exists($oldPath)) {
            Storage::disk('public')->delete($oldPath);
        }

        $newPath = $photo->store('avatars', 'public');

        return $newPath;
    }

    public function deactivateAccount(User $user): bool
    {
        if ($user->account_status == StatusEnum::Inactive) {
            return false;
        }

        $user->update(['account_status' => StatusEnum::Inactive]);

        return true;
    }
}
