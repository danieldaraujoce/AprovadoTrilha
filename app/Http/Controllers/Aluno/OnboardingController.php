<?php

namespace App\Http\Controllers\Aluno;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Services\TrilhaService;
use App\Models\Trilha;
use Illuminate\View\View;

class OnboardingController extends Controller
{
    public function create(): View
    {
        return view('aluno.onboarding');
    }

    public function store(Request $request)
    {
        $request->validate([
            'trilha' => ['required', 'string', 'in:fundamentos,avanco,performance']
        ], [
            'trilha.required' => 'Por favor, escolha uma trilha para começar.'
        ]);

        $aluno = auth()->user()->aluno;
        $aluno->update(['trilha' => $request->trilha]);

        $slugTrilhaPrincipal = match($request->trilha) {
            'fundamentos', 'avanco', 'performance' => 'enem',
            default => $request->trilha,
        };
        
        $trilha = Trilha::where('slug', $slugTrilhaPrincipal)->firstOrFail();

        // Cria o Plano de Estudos associando o ID da trilha correta
        $planoDeEstudo = $aluno->planoDeEstudo()->create([
            'trilha_id' => $trilha->id,
            'titulo' => 'Plano de Estudos Principal - ' . ucfirst($request->trilha),
            'status' => 'ativo',
        ]);

        // Popula o plano de estudos com os tópicos da trilha escolhida usando o serviço corrigido
        (new TrilhaService())->popularPlanoDeEstudo($planoDeEstudo, $trilha);

        return redirect()->route('aluno.dashboard')->with('success', 'Sua trilha foi definida! Bem-vindo(a) à plataforma.');
    }
}