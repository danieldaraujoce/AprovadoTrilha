<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AdminMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Verifica se o usuário está logado E se a role dele é 'admin'
        if (auth()->check() && auth()->user()->role === 'admin') {
            // Se for, permite que a requisição continue
            return $next($request);
        }

        // Se não for admin, aborta a requisição com erro 403 (Acesso Proibido)
        abort(403, 'ACESSO NÃO AUTORIZADO');
    }
}