<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckActiveSubscription
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $aluno = $request->user()->aluno;

        if (!$aluno || !$aluno->temAssinaturaAtiva()) {
            return redirect()->route('aluno.planos.index')
                ->with('info', 'Você precisa de uma assinatura ativa para acessar esta área.');
        }

        return $next($request);
    }
}