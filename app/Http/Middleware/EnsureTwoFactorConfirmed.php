<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureTwoFactorConfirmed
{
    /**
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if (! $user || $user->two_factor_confirmed_at !== null) {
            return $next($request);
        }

        if ($request->routeIs(
            'two-factor.challenge',
            'two-factor.challenge.store',
            'two-factor.challenge.resend',
            'logout',
        )) {
            return $next($request);
        }

        if ($request->expectsJson()) {
            abort(403, 'Verificação em duas etapas pendente.');
        }

        $request->session()->put('two_factor_user_id', $user->id);
        $request->session()->put('two_factor_intended', $request->fullUrl());

        return redirect()->route('two-factor.challenge');
    }
}
