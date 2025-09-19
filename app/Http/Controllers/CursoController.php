<?php

namespace App\Http\Controllers;

use App\Models\Curso;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CursoController extends Controller
{
    /**
     * Exibe a lista de todos os cursos publicados para os alunos (a "biblioteca").
     */
    public function index(): View
    {
        $cursos = Curso::where('publicado', true)
                       ->latest()
                       ->paginate(12); // Mostra 12 cursos por página

        return view('aluno.cursos.index', compact('cursos'));
    }

    /**
     * Exibe a página de detalhes de um curso com seus módulos e aulas.
     */
    public function show(Curso $curso): View
    {
        // Garante que o curso está publicado antes de mostrá-lo
        if (!$curso->publicado && (auth()->user()->role !== 'admin')) {
            abort(404);
        }

        // Carrega o curso com a estrutura de módulos e aulas
        // e também o progresso específico do aluno logado nessas aulas.
        $curso->load(['modulos.aulas.progressos' => function ($query) {
            $query->where('aluno_id', auth()->user()->aluno->id);
        }]);

        return view('aluno.cursos.show', compact('curso'));
    }
}