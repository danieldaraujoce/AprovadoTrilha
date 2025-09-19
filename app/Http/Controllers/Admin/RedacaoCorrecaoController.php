<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\RedacaoAluno;
use App\Models\RedacaoCorrecao;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;

class RedacaoCorrecaoController extends Controller
{
    /**
     * Exibe a lista de redações aguardando correção.
     */
    public function index(): View
    {
        $redacoes = RedacaoAluno::with('aluno.user', 'tema')
                                ->whereIn('status', ['enviada', 'corrigindo', 'corrigida'])
                                // Ordena para que as pendentes apareçam primeiro
                                ->orderByRaw("FIELD(status, 'enviada', 'corrigindo', 'corrigida')")
                                ->latest()
                                ->paginate(20);

        return view('admin.redacao-correcoes.index', compact('redacoes'));
    }

    /**
     * Mostra a página de correção para uma redação específica.
     */
    public function edit(RedacaoAluno $redacao): View
    {
        // Marca a redação como "corrigindo"
        if ($redacao->status === 'enviada') {
            $redacao->update(['status' => 'corrigindo']);
        }
        
        $redacao->load('aluno.user', 'tema', 'ultimaCorrecao');

        return view('admin.redacao-correcoes.edit', compact('redacao'));
    }

    /**
     * Busca os dados de uma redação específica para exibir no modal.
     */
    public function show(RedacaoAluno $redacao): JsonResponse
    {
        // Marca a redação como "corrigindo" para que outro admin não a pegue.
        $redacao->update(['status' => 'corrigindo']);
        
        return response()->json([
            'redacao' => $redacao->load('aluno.user', 'tema')
        ]);
    }

    /**
     * Salva a correção da redação.
     */
    public function update(Request $request, RedacaoAluno $redacao): RedirectResponse
    {
        $validated = $request->validate([
            'nota_c1' => 'required|integer|min:0|max:200',
            'nota_c2' => 'required|integer|min:0|max:200',
            'nota_c3' => 'required|integer|min:0|max:200',
            'nota_c4' => 'required|integer|min:0|max:200',
            'nota_c5' => 'required|integer|min:0|max:200',
            'feedback_geral' => 'required|string',
        ]);

        $notaFinal = array_sum(array_intersect_key($validated, array_flip(['nota_c1', 'nota_c2', 'nota_c3', 'nota_c4', 'nota_c5'])));

        RedacaoCorrecao::updateOrCreate(
            ['redacao_aluno_id' => $redacao->id], // Se já existir uma correção, atualiza
            [
                'nota_c1' => $validated['nota_c1'],
                'nota_c2' => $validated['nota_c2'],
                'nota_c3' => $validated['nota_c3'],
                'nota_c4' => $validated['nota_c4'],
                'nota_c5' => $validated['nota_c5'],
                'nota_final' => $notaFinal,
                'feedback_geral' => $validated['feedback_geral'],
            ]
        );

        $redacao->update(['status' => 'corrigida']);

        return redirect()->route('admin.redacao-correcoes.index')->with('success', 'Redação corrigida com sucesso!');
    }

    /**
     * Salva a correção da redação.
     */
    public function store(Request $request, RedacaoAluno $redacao): RedirectResponse
    {
        $validated = $request->validate([
            'nota_c1' => 'required|integer|min:0|max:200',
            'nota_c2' => 'required|integer|min:0|max:200',
            'nota_c3' => 'required|integer|min:0|max:200',
            'nota_c4' => 'required|integer|min:0|max:200',
            'nota_c5' => 'required|integer|min:0|max:200',
            'feedback_geral' => 'required|string',
            // Validação opcional para feedback por competência
            'feedback_competencias.c1' => 'nullable|string',
            'feedback_competencias.c2' => 'nullable|string',
            'feedback_competencias.c3' => 'nullable|string',
            'feedback_competencias.c4' => 'nullable|string',
            'feedback_competencias.c5' => 'nullable|string',
        ]);

        $notaFinal = array_sum([
            $validated['nota_c1'],
            $validated['nota_c2'],
            $validated['nota_c3'],
            $validated['nota_c4'],
            $validated['nota_c5'],
        ]);

        RedacaoCorrecao::create([
            'redacao_aluno_id' => $redacao->id,
            'nota_c1' => $validated['nota_c1'],
            'nota_c2' => $validated['nota_c2'],
            'nota_c3' => $validated['nota_c3'],
            'nota_c4' => $validated['nota_c4'],
            'nota_c5' => $validated['nota_c5'],
            'nota_final' => $notaFinal,
            'feedback_geral' => $validated['feedback_geral'],
            'feedback_competencias' => $validated['feedback_competencias'] ?? [],
        ]);

        $redacao->update(['status' => 'corrigida']);

        return redirect()->route('admin.redacao-correcoes.index')->with('success', 'Redação corrigida com sucesso!');
    }
}