<?php

namespace App\Services;

use App\Enums\ConsentTypeEnum;
use App\Models\Consent;
use App\Models\User;

class ConsentService
{
    public const INVALID_CODE_MESSAGE = 'Código inválido ou indisponível.';

    public function currentVersion(): string
    {
        return (string) config('consent.version');
    }

    public function text(ConsentTypeEnum $type): string
    {
        return (string) config("consent.texts.{$type->value}");
    }

    /** Há consentimento ativo (não revogado) do tipo informado, na versão vigente? */
    public function hasActive(User $user, ConsentTypeEnum $type): bool
    {
        return Consent::where('user_id', $user->id)
            ->where('type', $type->value)
            ->where('version', $this->currentVersion())
            ->whereNull('revoked_at')
            ->exists();
    }

    /** Registra o aceite (idempotente: não duplica se já houver um ativo na versão vigente). */
    public function record(User $user, ConsentTypeEnum $type): Consent
    {
        $existing = Consent::where('user_id', $user->id)
            ->where('type', $type->value)
            ->where('version', $this->currentVersion())
            ->whereNull('revoked_at')
            ->first();

        return $existing ?? Consent::create([
            'user_id' => $user->id,
            'type' => $type->value,
            'version' => $this->currentVersion(),
            'accepted_at' => now(),
        ]);
    }

    /** Revoga todos os consentimentos ativos do tipo informado. */
    public function revoke(User $user, ConsentTypeEnum $type): void
    {
        Consent::where('user_id', $user->id)
            ->where('type', $type->value)
            ->whereNull('revoked_at')
            ->update(['revoked_at' => now()]);
    }
}
