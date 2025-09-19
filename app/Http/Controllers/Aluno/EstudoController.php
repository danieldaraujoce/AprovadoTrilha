<?php

namespace App\Http\Controllers\Aluno;

use App\Http\Controllers\Controller;
use App\Models\Topico;
use App\Models\ConteudoGerado;
use App\Models\HistoricoDesempenho;
use App\Models\TransacaoToken;
use App\Services\GamificationService;
use Illuminate\Http\Request;
use App\Models\Trilha;
use App\Jobs\GerarConteudoTopicoJob;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;

class EstudoController extends Controller
{
    use AuthorizesRequests;

    public function show(Topico $topico): View|RedirectResponse
    {
        $this->authorize('view', $topico);
        $aluno = Auth::user()->aluno;
        
        $ultimoResultado = $aluno->historicos()->where('topico_id', $topico->id)->latest('data_avaliacao')->first();
        if ($ultimoResultado) {
            return redirect()->route('aluno.topico.resultado', $ultimoResultado->id);
        }

        $topico->load('conteudosGerados', 'pai.areaDeConhecimento');
        $anotacao = $topico->anotacoes()->where('aluno_id', $aluno->id)->first();
        
        $feedbackJaEnviado = $topico->conteudosGerados->isNotEmpty() 
            ? $aluno->feedbacks()->where('conteudo_gerado_id', $topico->conteudosGerados->first()->id)->exists()
            : false;
        
        $conteudo = $topico->conteudosGerados->first();
        
        return view('aluno.estudo.show', compact('topico', 'conteudo', 'anotacao', 'feedbackJaEnviado'));
    }

    public function gerarConteudo(Request $request, Topico $topico): RedirectResponse
    {
        $this->authorize('update', $topico);

        if ($topico->conteudosGerados()->exists()) {
            return back()->with('info', 'O material de estudo para este tópico já foi ou está a ser gerado.');
        }

        $topicoPai = $topico->pai;
        if (!$topicoPai || !$topicoPai->areaDeConhecimento) {
             return back()->with('error', 'Não foi possível identificar a área de conhecimento deste tópico.');
        }
        
        $trilha = Trilha::where('slug', $topicoPai->areaDeConhecimento->conteudo)->first();
        if (!$trilha) {
            return back()->with('error', 'Não foi possível identificar a trilha para gerar o conteúdo.');
        }

        // 1. Cria o registo "placeholder" com status 'pendente'
        $conteudo = $topico->conteudosGerados()->create([
            'tipo' => 'resumo_exercicios',
            'conteudo' => [], // Conteúdo vazio por enquanto
            'status' => 'pendente',
        ]);

        // 2. Despacha o Job, passando a instância de CONTEUDO que acabamos de criar
        GerarConteudoTopicoJob::dispatch($conteudo, $trilha);

        return back()->with('success', 'Seu material está sendo preparado pela Plataforma! A página será atualizada em breve.');
    }
    
    public function storeAvaliacao(Request $request, GamificationService $gamificationService): RedirectResponse
    {
        $validated = $request->validate([
            'topico_id' => 'required|exists:topicos,id',
            'conteudo_id' => 'required|exists:conteudos_gerados,id',
            'respostas' => 'required|array',
        ]);

        $aluno = Auth::user()->aluno;
        $topico = Topico::findOrFail($validated['topico_id']);
        
        $this->authorize('update', $topico);

        $conteudo = ConteudoGerado::findOrFail($validated['conteudo_id']);
        $questoesDoConteudo = $conteudo->conteudo['questoes'] ?? [];
        $respostasCorretas = collect($questoesDoConteudo)->pluck('resposta_correta');
        $respostasDoAluno = collect($validated['respostas']);
        
        $acertos = 0;
        foreach ($respostasCorretas as $index => $respostaCorreta) {
            if ($respostasDoAluno->has($index) && $respostasDoAluno[$index] === $respostaCorreta) {
                $acertos++;
            }
        }
        
        $totalQuestoes = $respostasCorretas->count();
        $percentual = ($totalQuestoes > 0) ? round(($acertos / $totalQuestoes) * 100) : 0;

        $historico = HistoricoDesempenho::create([
            'aluno_id' => $aluno->id,
            'topico_id' => $topico->id,
            'conteudo_gerado_id' => $conteudo->id,
            'acertos' => $acertos,
            'total_questoes' => $totalQuestoes,
            'percentual_acerto' => $percentual,
            'respostas_json' => $respostasDoAluno,
        ]);

        $topico->update(['status' => 'concluido', 'data_conclusao' => now()]);

        if ($acertos > 0) {
            $aluno->increment('tokens', $acertos);
            TransacaoToken::create([
                'aluno_id' => $aluno->id, 'tipo' => 'ganho', 'quantidade' => $acertos,
                'descricao' => "Recompensa por {$acertos} acertos no tópico '{$topico->nome}'"
            ]);
            $gamificationService->checkAndPromoteLevel($aluno);
        }
       
        return redirect()->route('aluno.topico.resultado', $historico->id);
    }

    public function mostrarResultado(HistoricoDesempenho $historico): View
    {
        $this->authorize('view', $historico);
        
        $historico->load('topico', 'conteudoGerado');

        $feedbackJaEnviado = Auth::user()->aluno->feedbacks()
            ->where('conteudo_gerado_id', $historico->conteudo_gerado_id)
            ->exists();

        return view('aluno.topico.resultado', compact('historico', 'feedbackJaEnviado'));
    }
}