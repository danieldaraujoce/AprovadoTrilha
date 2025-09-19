<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\View\View;
use App\Models\Aluno; // Importar o model Aluno

class RankingController extends Controller
{
    /**
     * Exibe a página de ranking dos alunos.
     */
    public function index(): View
    {
        // Busca os alunos, carrega a relação com o usuário para evitar queries extras (N+1),
        // ordena por tokens em ordem decrescente e pagina o resultado.
        $alunos = Aluno::with('user')
                       ->orderBy('tokens', 'desc')
                       ->paginate(20); // Exibe 20 alunos por página

        return view('ranking.index', compact('alunos'));
    }
}