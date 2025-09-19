<?php

namespace App\Http\Controllers\Aluno;

use App\Http\Controllers\Controller;
use App\Models\Concurso;
use App\Services\Aluno\ConcursoService;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;

class ConcursoController extends Controller
{
    /**
     * Exibe o Hub de Concursos com filtros.
     */
    public function index(): View
    {
        $concursos = Concurso::where('ativo', true)
            ->with(['orgao', 'banca'])
            ->orderBy('ano', 'desc')
            ->orderBy('titulo', 'asc')
            ->paginate(12);

        return view('aluno.concursos.index', compact('concursos'));
    }

    /**
     * Exibe os detalhes de um concurso específico (o "edital").
     */
    public function show(Concurso $concurso): View
    {
        // Carrega os tópicos do concurso e os agrupa pela competência e cargo
        $topicosAgrupados = $concurso->topicos()
            ->with('competencia.cargo')
            ->get()
            ->groupBy('competencia.cargo.nome'); // Agrupa primeiro pelo Cargo
            // Depois, poderíamos agrupar pela competência, se necessário.

        return view('aluno.concursos.show', compact('concurso', 'topicosAgrupados'));
    }

    /**
     * Cria e popula o plano de estudos do aluno com base em um concurso.
     */
    public function iniciarPlano(Concurso $concurso, ConcursoService $concursoService): RedirectResponse
    {
        $aluno = Auth::user()->aluno;
        $planoDeEstudo = $aluno->planoDeEstudo()->firstOrCreate(['aluno_id' => $aluno->id]);

        $concursoService->iniciarPlanoDeEstudoPorConcurso($planoDeEstudo, $concurso);

        return redirect()->route('aluno.dashboard')->with('success', 'Edital do concurso ' . $concurso->titulo . ' adicionado ao seu plano! O conteúdo já está sendo gerado.');
    }
}