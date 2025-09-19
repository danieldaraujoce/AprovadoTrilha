<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use App\Providers\RouteServiceProvider;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AuthenticatedSessionController extends Controller
{
    /**
     * Display the login view.
     */
    public function create(): View
    {
        return view('auth.login');
    }

    /**
     * Handle an incoming authentication request.
     */
    public function store(LoginRequest $request): RedirectResponse
{
    $request->authenticate();

    $request->session()->regenerate();

    // --- INÍCIO DA LÓGICA DE REDIRECIONAMENTO POR PERMISSÃO ---

    $user = auth()->user();

    // Se o usuário for um 'admin', redireciona para o dashboard do admin.
    if ($user->role === 'admin') {
        return redirect()->route('admin.dashboard');
    }

    // Para todos os outros (alunos), redireciona para o dashboard do aluno.
    return redirect()->route('aluno.dashboard');

    // --- FIM DA LÓGICA ---
}

    /**
     * Destroy an authenticated session.
     */
    public function destroy(Request $request): RedirectResponse
    {
        Auth::guard('web')->logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect('/');
    }
}