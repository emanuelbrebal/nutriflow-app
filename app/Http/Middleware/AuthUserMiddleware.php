<?php

namespace App\Http\Middleware;

use App\Enums\StatusEnum;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class AuthUserMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (! Auth::guard('web')->check()) {
            return redirect()->route('login.redirect')->with(['error' => 'Você precisa fazer o login para acessar!']);
        }

        // Conta desativada ("excluída") não mantém sessão ativa.
        if (Auth::guard('web')->user()->account_status === StatusEnum::Inactive) {
            Auth::guard('web')->logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect()->route('login.redirect')->with(['error' => 'Essa conta está desativada.']);
        }

        return $next($request);
    }
}
