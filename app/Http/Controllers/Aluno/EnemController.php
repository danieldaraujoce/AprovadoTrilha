<?php

namespace App\Http\Controllers\Aluno;

use App\Http\Controllers\Controller;
use App\Models\Trilha;
use App\Models\AreaDeConhecimento;
use App\Models\Topico;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Support\Facades\Auth;

class EnemController extends Controller
{
    public function index(): View
    {
        $aluno = Auth::user()->aluno;
        $planoDeEstudo = $aluno->planoDeEstudo;
        $trilha = Trilha::where('slug', 'enem')->firstOrFail();

        // Lógica Corrigida para buscar os tópicos do catálogo
        $areasDeConhecimento = AreaDeConhecimento::where('conteudo', 'ENEM')
            ->with(['topicos' => function ($query) {
                // A única regra para um tópico ser do catálogo é ele não pertencer a nenhum plano de estudos.
                $query->whereNull('plano_de_estudo_id');
            }])
            ->orderBy('nome')
            ->get();

        // Lógica para saber quais tópicos o aluno já tem no plano
        $topicosPaiNoPlano = $planoDeEstudo
            ? $planoDeEstudo->topicos()->whereNotNull('topico_pai_id')->pluck('topico_pai_id')
            : collect();
            
        $topicosDoAluno = $planoDeEstudo
            ? $planoDeEstudo->topicos()->get()->keyBy('topico_pai_id')
            : collect();

        return view('aluno.enem.index', compact('trilha', 'areasDeConhecimento', 'topicosPaiNoPlano', 'topicosDoAluno'));
    }
}