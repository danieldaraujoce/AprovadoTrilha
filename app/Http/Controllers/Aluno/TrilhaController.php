<?php

namespace App\Http\Controllers\Aluno;

use App\Http\Controllers\Controller;
use App\Models\Trilha;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Support\Facades\Auth;

class TrilhaController extends Controller
{
    /**
     * Exibe a página de estudos principal para uma trilha específica.
     * O Laravel injetará automaticamente o modelo Trilha com base no slug da URL.
     */
    public function show(Trilha $trilha): View
    {
        // Pega o aluno autenticado
        $aluno = Auth::user()->aluno;

        // Pega o plano de estudo principal do aluno
        $planoDeEstudo = $aluno->planoDeEstudo;

        // Se não houver plano de estudo, redireciona para o onboarding ou dashboard
        if (!$planoDeEstudo) {
            // Você pode querer redirecionar para uma página de "inicie seus estudos"
            return redirect()->route('aluno.dashboard')->with('error', 'Plano de estudo não encontrado.');
        }

        // Carrega os tópicos do plano de estudo com seus conteúdos gerados e o tópico mestre (para ter a área de conhecimento)
        $topicosDoPlano = $planoDeEstudo->topicos()
            ->with(['conteudosGerados', 'masterTopico.areaDeConhecimento'])
            ->get();

        // Agrupa os tópicos pela área de conhecimento para exibição organizada
        $topicosAgrupados = $topicosDoPlano->groupBy('masterTopico.areaDeConhecimento.nome');

        return view('aluno.trilha.show', compact('trilha', 'aluno', 'topicosAgrupados'));
    }
}