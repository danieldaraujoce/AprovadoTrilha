<?php

namespace App\Http\Controllers\Aluno;

use App\Http\Controllers\Controller;
use App\Models\Topico;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;

class PlanoEstudoController extends Controller
{
    /**
     * Adiciona um tópico do catálogo ao plano de estudos do aluno.
     * @param Topico $masterTopico O tópico do catálogo, injetado pelo Laravel via Route Model Binding.
     */
    public function adicionarTopico(Topico $masterTopico): RedirectResponse
    {
        $aluno = Auth::user()->aluno;
        $planoDeEstudo = $aluno->planoDeEstudo()->firstOrCreate(['aluno_id' => $aluno->id]);

        // 1. Verifica se o tópico já não foi adicionado
        $jaExiste = $planoDeEstudo->topicos()->where('topico_pai_id', $masterTopico->id)->exists();

        if ($jaExiste) {
            return back()->with('info', 'Este tópico já está no seu plano de estudos.');
        }

        // 2. Cria um novo tópico para o aluno usando os dados do tópico do catálogo (pai)
        $planoDeEstudo->topicos()->create([
            'nome'                      => $masterTopico->nome,
            'area_de_conhecimento_id'   => $masterTopico->area_de_conhecimento_id,
            'nivel_dificuldade'         => $masterTopico->nivel_dificuldade,
            'prompt_personalizado'      => $masterTopico->prompt_personalizado,
            'status'                    => 'pendente',
            'topico_pai_id'             => $masterTopico->id,
        ]);

        return back()->with('success', 'Tópico "' . $masterTopico->nome . '" adicionado ao seu plano!');
    }
}