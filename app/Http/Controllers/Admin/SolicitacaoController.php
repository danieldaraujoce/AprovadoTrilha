<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SolicitacaoPlanoGratuito;
use App\Models\Assinatura;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;

class SolicitacaoController extends Controller
{
    public function index(): View
    {
        // CORREÇÃO: Removemos o filtro de status e ordenamos para pendentes aparecerem primeiro
        $solicitacoes = SolicitacaoPlanoGratuito::with(['aluno.user', 'plano', 'admin'])
            ->orderByRaw("FIELD(status, 'pendente', 'aprovado', 'recusado')")
            ->latest()
            ->paginate(15);
        
        return view('admin.solicitacoes.index', compact('solicitacoes'));
    }

    public function update(Request $request, SolicitacaoPlanoGratuito $solicitacao): RedirectResponse
    {
        $request->validate(['status' => 'required|in:aprovado,recusado']);

        $solicitacao->update([
            'status' => $request->status,
            'admin_id' => Auth::id(),
            'data_analise' => now(),
        ]);

        if ($request->status === 'aprovado') {
            $plano = $solicitacao->plano;
            
            Assinatura::create([
                'aluno_id' => $solicitacao->aluno_id,
                'plano_id' => $plano->id,
                'data_inicio' => now(),
                'data_fim' => now()->addDays($plano->duracao_em_dias),
                'status' => 'ativa',
                'gateway_transacao_id' => 'aprovacao_manual_admin_' . Auth::id(),
            ]);
            
            return redirect()->route('admin.solicitacoes.index')->with('success', 'Solicitação aprovada e assinatura ativada com sucesso!');
        }

        return redirect()->route('admin.solicitacoes.index')->with('success', 'Solicitação recusada com sucesso.');
    }
}