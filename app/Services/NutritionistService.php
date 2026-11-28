<?php

namespace App\Services;

use App\Enums\AccountTypeEnum;
use App\Enums\ConsentTypeEnum;
use App\Enums\LinkRequestStatusEnum;
use App\Enums\StatusEnum;
use App\Models\LinkRequest;
use App\Models\Patient;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

class NutritionistService
{
    public function updateProfile(User $user, array $userData, array $nutritionistData, ?UploadedFile $photo = null, bool $activateAccount = false): void
    {
        if ($photo) {
            $this->handleProfilePictureUpload($user, $photo, $userData);
        }

        if ($activateAccount) {
            $userData['account_status'] = StatusEnum::Active;
        }

        $user->update($userData);

        $user->nutritionist()->updateOrCreate(
            ['user_id' => $user->id],
            $nutritionistData
        );
    }

    /**
     * Fluxo A: o nutricionista informa o código do paciente. Cria um pedido pendente;
     * o vínculo só existe depois do aceite do paciente. Toda falha devolve a mesma
     * mensagem, para não revelar se o código existe, está vinculado ou inativo.
     */
    public function requestLink(User $nutritionistUser, string $code): array
    {
        $fail = ['success' => false, 'message' => ConsentService::INVALID_CODE_MESSAGE];

        $nutritionist = $nutritionistUser->nutritionist;
        $patientUser = User::where('user_code', strtoupper($code))
            ->where('account_type', AccountTypeEnum::Patient)
            ->where('account_status', StatusEnum::Active->value)
            ->first();

        $patient = $patientUser?->patient;

        if (! $nutritionist || ! $patient || $patient->linked_nutritionist !== null) {
            return $fail;
        }

        $request = LinkRequest::where('nutritionist_id', $nutritionist->id)
            ->where('patient_id', $patient->id)
            ->open()
            ->first();

        if (! $request) {
            LinkRequest::create([
                'nutritionist_id' => $nutritionist->id,
                'patient_id' => $patient->id,
                'status' => LinkRequestStatusEnum::Pending,
                'expires_at' => now()->addDays((int) config('consent.link_request_days', 7)),
            ]);
        }

        return ['success' => true];
    }

    public function unlinkPatient(User $nutritionistUser, int $patientId): array
    {
        $patient = Patient::where('user_id', $patientId)
            ->where('linked_nutritionist', $nutritionistUser->nutritionist->id)
            ->first();

        if (! $patient) {
            return [
                'success' => false,
                'message' => 'Paciente não encontrado ou não pertence à sua lista.',
            ];
        }

        $patient->update(['linked_nutritionist' => null]);
        app(ConsentService::class)->revoke($patient->user, ConsentTypeEnum::NutritionistAccess);

        return [
            'success' => true,
            'message' => 'Vínculo removido com sucesso.',
        ];
    }

    public function deactivateAccount(User $user): bool
    {
        if ($user->account_status == StatusEnum::Inactive) {
            return false;
        }

        $consents = app(ConsentService::class);
        Patient::with('user')->where('linked_nutritionist', $user->nutritionist->id)->get()->each(function (Patient $patient) use ($consents) {
            $patient->update(['linked_nutritionist' => null]);
            $consents->revoke($patient->user, ConsentTypeEnum::NutritionistAccess);
        });

        $user->update(['account_status' => StatusEnum::Inactive]);

        return true;
    }

    private function handleProfilePictureUpload(User $user, UploadedFile $photo, array &$userData): void
    {
        if ($user->profile_picture_path && Storage::disk('public')->exists($user->profile_picture_path)) {
            Storage::disk('public')->delete($user->profile_picture_path);
        }

        $path = $photo->store('avatars', 'public');
        $userData['profile_picture_path'] = $path;
    }
}
