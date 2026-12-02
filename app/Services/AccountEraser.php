<?php

namespace App\Services;

use App\Enums\AccountTypeEnum;
use App\Enums\ConsentTypeEnum;
use App\Enums\StatusEnum;
use App\Models\Consent;
use App\Models\MealLogs;
use App\Models\Patient;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

/**
 * Eliminação de conta a pedido do titular (LGPD, art. 18, VI).
 *
 * - Paciente: apaga avaliações (e resultados/medidas), protocolos e refeições, diário
 *   (meal_logs e itens), consentimentos, pedidos de vínculo e fotos; remove a linha de `patients`.
 * - Nutricionista: desvincula os pacientes (os dados deles permanecem) e remove a foto.
 * - Em ambos, `users` é anonimizado no lugar (a linha permanece, sem dados pessoais) e as
 *   sessões do usuário são apagadas. Tudo em uma transação; arquivos saem do disco após o commit.
 */
class AccountEraser
{
    public function __construct(private ConsentService $consents) {}

    public function erase(User $user): void
    {
        $files = [];

        DB::transaction(function () use ($user, &$files) {
            if ($user->profile_picture_path) {
                $files[] = $user->profile_picture_path;
            }

            match ($user->account_type) {
                AccountTypeEnum::Patient => $files = array_merge($files, $this->erasePatientData($user)),
                AccountTypeEnum::Nutritionist => $this->eraseNutritionistData($user),
                default => null,
            };

            $this->anonymize($user);
            $this->deleteSessions($user);
        });

        foreach (array_filter($files) as $path) {
            Storage::disk('public')->delete($path);
        }
    }

    /** @return list<string> caminhos de arquivos a apagar */
    private function erasePatientData(User $user): array
    {
        $files = MealLogs::where('user_id', $user->id)->whereNotNull('photo_path')->pluck('photo_path')->all();

        // Diário (itens saem por cascade) e consentimentos.
        MealLogs::where('user_id', $user->id)->delete();
        Consent::where('user_id', $user->id)->delete();

        // Avaliações, resultados, medidas, protocolos, refeições e pedidos saem por cascade da linha de `patients`.
        Patient::where('user_id', $user->id)->get()->each->delete();

        return $files;
    }

    private function eraseNutritionistData(User $user): void
    {
        $nutritionist = $user->nutritionist;

        if (! $nutritionist) {
            return;
        }

        // Pacientes ficam sem vínculo (dados deles permanecem) e o acesso é revogado.
        Patient::with('user')->where('linked_nutritionist', $nutritionist->id)->get()->each(function (Patient $patient) {
            $patient->update(['linked_nutritionist' => null]);
            $this->consents->revoke($patient->user, ConsentTypeEnum::NutritionistAccess);
        });

        $nutritionist->linkRequests()->delete();
        $nutritionist->update(['crn' => null]);
    }

    private function anonymize(User $user): void
    {
        $user->forceFill([
            'name' => 'Conta removida',
            'email' => "removido+{$user->id}@invalid",
            'mobile_number' => null,
            'profile_picture_path' => null,
            'password' => Hash::make(Str::random(64)),
            'remember_token' => null,
            'user_code' => $this->freshCode(),
            'account_status' => StatusEnum::Inactive,
            'anonymized_at' => now(),
        ])->save();
    }

    private function freshCode(): string
    {
        do {
            $code = strtoupper(Str::random(6));
        } while (User::where('user_code', $code)->exists());

        return $code;
    }

    private function deleteSessions(User $user): void
    {
        if (Schema::hasTable('sessions')) {
            DB::table('sessions')->where('user_id', $user->id)->delete();
        }
    }
}
