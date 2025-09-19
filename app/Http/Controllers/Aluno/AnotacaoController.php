<?php

namespace App\Http\Controllers\Aluno;

use App\Http\Controllers\Controller;
use App\Models\AnotacaoAluno;
use App\Models\Topico;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AnotacaoController extends Controller
{
    /**
     * Store or update a student's note for a specific topic.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Topico  $topico
     * @return \Illuminate\Http\RedirectResponse
     */
    public function storeOrUpdate(Request $request, Topico $topico)
    {
        $request->validate([
            'conteudo' => 'nullable|string|max:5000', // max:5000 é um bom limite para anotações
        ]);

        $aluno = Auth::user()->aluno;

        AnotacaoAluno::updateOrCreate(
            [
                'aluno_id' => $aluno->id,
                'topico_id' => $topico->id,
            ],
            [
                'conteudo' => $request->conteudo ?? '',
            ]
        );

        return back()->with('success', 'Sua anotação foi salva com sucesso!');
    }
}