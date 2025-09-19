<?php

namespace App\Http\Controllers\Aluno;

use App\Http\Controllers\Controller;
use App\Models\Trilha;
use App\Models\AreaDeConhecimento;
use App\Models\Topico;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Support\Facades\Auth;

class SpaeceController extends Controller
{
    public function index(): View
    {
        $aluno = Auth::user()->aluno;
        $planoDeEstudo = $aluno->planoDeEstudo;
        $trilha = Trilha::where('slug', 'spaece')->firstOrFail();

        // Busca as áreas do SPAECE e, para cada uma, os tópicos do catálogo
        $areasDeConhecimento = AreaDeConhecimento::where('conteudo', 'SPAECE')
            ->with(['topicos' => function ($query) {
                // Filtra para pegar apenas os tópicos do catálogo (mestres)
                $query->whereNull('plano_de_estudo_id');
            }])
            ->orderBy('nome')
            ->get();

        // Pega os IDs dos tópicos PAI que já estão no plano do aluno
        $topicosPaiNoPlano = $planoDeEstudo
            ? $planoDeEstudo->topicos()->whereNotNull('topico_pai_id')->pluck('topico_pai_id')
            : collect();
            
        // Busca os tópicos do aluno para criar os links de "Estudar Agora"
        $topicosDoAluno = $planoDeEstudo
            ? $planoDeEstudo->topicos()->get()->keyBy('topico_pai_id')
            : collect();

        return view('aluno.spaece.index', compact('trilha', 'areasDeConhecimento', 'topicosPaiNoPlano', 'topicosDoAluno'));
    }
}