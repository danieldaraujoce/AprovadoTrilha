<?php

namespace App\Http\Controllers\Aluno;

use App\Http\Controllers\Controller;
use App\Models\RedacaoTema;
use App\Models\RedacaoAluno;
use App\Jobs\CorrigirRedacaoJob;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;

class RedacaoController extends Controller
{
    /**
     * Exibe o Hub de Redação com os temas disponíveis.
     */
    public function index(): View
    {
        $temas = RedacaoTema::where('ativo', true)->orderBy('titulo')->get();
        return view('aluno.redacao.index', compact('temas'));
    }

    /**
     * Mostra a tela de escrita para um tema específico.
     */
    public function escrever(RedacaoTema $redacaoTema): View|RedirectResponse
    {
        $aluno = Auth::user()->aluno;

        // --- LÓGICA DE VERIFICAÇÃO ADICIONADA AQUI ---
        $redacaoExistente = RedacaoAluno::where('aluno_id', $aluno->id)
                                        ->where('redacao_tema_id', $redacaoTema->id)
                                        ->first();

        if ($redacaoExistente) {
            // Se a redação já foi enviada e está aguardando ou já foi corrigida
            if (in_array($redacaoExistente->status, ['enviada', 'corrigindo', 'corrigida'])) {
                // Se já tiver uma correção, leva para a página de correção
                if ($redacaoExistente->ultimaCorrecao) {
                    return redirect()->route('aluno.redacao.correcao', $redacaoExistente->id);
                }
                // Se ainda não foi corrigida, informa o aluno
                return redirect()->route('aluno.redacao.index')->with('info', 'Sua redação para este tema já foi enviada e está aguardando correção.');
            }
        }
        // --- FIM DA LÓGICA DE VERIFICAÇÃO ---

        // Se não houver redação enviada (ou for apenas um rascunho), mostra a página de escrita.
        // Passamos a redação existente caso seja um rascunho.
        return view('aluno.redacao.escrever', ['tema' => $redacaoTema, 'redacaoAluno' => $redacaoExistente]);
    }

    /**
     * Salva a redação do aluno e a envia para correção da IA.
     */
    public function salvar(Request $request, RedacaoTema $redacaoTema): RedirectResponse
    {
        $request->validate([
            'conteudo' => 'required|string|min:100',
        ]);

        $aluno = Auth::user()->aluno;
        
        $redacao = RedacaoAluno::updateOrCreate(
            [
                'aluno_id' => $aluno->id,
                'redacao_tema_id' => $redacaoTema->id,
            ],
            [
                'conteudo' => $request->conteudo,
                'status' => 'enviada',
            ]
        );
        
        CorrigirRedacaoJob::dispatch($redacao);

        return redirect()->route('aluno.redacao.correcao', $redacao->id)
                         ->with('success', 'Redação enviada! Nossa IA já está trabalhando na sua correção.');
    }

    /**
     * Exibe a página com a correção da redação.
     */
    public function verCorrecao(RedacaoAluno $redacaoAluno): View
    {
        if ($redacaoAluno->aluno_id !== Auth::user()->aluno->id) {
            abort(403);
        }

        $redacaoAluno->load('tema', 'ultimaCorrecao');
        
        return view('aluno.redacao.correcao', ['redacao' => $redacaoAluno]);
    }
}