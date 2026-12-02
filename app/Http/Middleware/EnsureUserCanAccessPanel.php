<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Barra quem não pode acessar o painel operacional (cliente).
 * Distribuidora, vendedor e ADM têm painel próprio.
 */
class EnsureUserCanAccessPanel
{
    public function handle(Request $request, Closure $next): Response
    {
        if (! $request->user()?->podeAcessarPainel()) {
            abort(403, 'Acesso restrito ao painel.');
        }

        return $next($request);
    }
}
