<?php

namespace App\Http\Middleware;

use App\Enums\PlanLevelEnum;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Exige um nível mínimo de plano. Uso: `plan:intermediate` ou `plan:premium`.
 */
class EnsurePlan
{
    public function handle(Request $request, Closure $next, string $minimum): Response
    {
        $min = match (strtolower($minimum)) {
            'free' => PlanLevelEnum::Free,
            'intermediate' => PlanLevelEnum::Intermediate,
            'premium' => PlanLevelEnum::Premium,
            default => throw new \InvalidArgumentException("Plano mínimo desconhecido: {$minimum}"),
        };

        $user = $request->user();

        if ($user && $user->plan_level instanceof PlanLevelEnum && $user->plan_level->atLeast($min)) {
            return $next($request);
        }

        return redirect()->route('plans.upgrade')
            ->with('error', 'Você precisa fazer o upgrade de seu plano para continuar!');
    }
}
