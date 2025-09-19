<?php

namespace App\Http\Controllers\Aluno;

use App\Http\Controllers\Controller;
use App\Models\Plano;
use App\Models\SolicitacaoPlanoGratuito;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;

class SolicitacaoController extends Controller
{
    /**
     * Mostra o formulário para o aluno solicitar o plano gratuito.
     */
    public function create(): View|RedirectResponse
    {
        $aluno = auth()->user()->aluno;

        // Verifica se o aluno já tem uma assinatura ativa
        if ($aluno->temAssinaturaAtiva()) {
            return redirect()->route('aluno.dashboard')->with('info', 'Você já possui uma assinatura ativa.');
        }

        // Verifica se o aluno já tem uma solicitação pendente
        $solicitacaoPendente = SolicitacaoPlanoGratuito::where('aluno_id', $aluno->id)
            ->where('status', 'pendente')
            ->exists();

        if ($solicitacaoPendente) {
            return redirect()->route('aluno.dashboard')->with('info', 'Você já possui uma solicitação em análise.');
        }
        
        // Busca o primeiro plano ativo que tenha o preço igual a 0
        $planoGratuito = Plano::where('ativo', true)->where('preco', 0)->first();

        // Se nenhum plano gratuito for encontrado, redireciona com um erro
        if (!$planoGratuito) {
            return redirect()->route('aluno.planos.index')->with('error', 'Nenhum plano gratuito está disponível no momento.');
        }

        return view('aluno.solicitacao.create', compact('planoGratuito'));
    }

    /**
     * Salva a solicitação do plano gratuito no banco de dados.
     */
    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'plano_id' => 'required|exists:planos,id',
            'justificativa' => 'required|string|min:50',
        ], [
            'justificativa.required' => 'O campo de justificativa é obrigatório.',
            'justificativa.min' => 'Sua justificativa deve ter pelo menos 50 caracteres.'
        ]);

        $aluno = auth()->user()->aluno;

        SolicitacaoPlanoGratuito::create([
            'aluno_id' => $aluno->id,
            'plano_id' => $request->plano_id,
            'justificativa' => $request->justificativa,
        ]);

        return redirect()->route('aluno.dashboard')->with('success', 'Sua solicitação foi enviada com sucesso e será analisada em breve.');
    }
}