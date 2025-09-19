<?php

namespace App\Http\Controllers\Aluno;

use App\Http\Controllers\Controller;
use App\Models\FeedbackConteudo;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class FeedbackController extends Controller
{
    /**
     * Store a new feedback submission.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'conteudo_gerado_id' => 'required|exists:conteudos_gerados,id',
            'nota' => 'required|integer|min:1|max:5',
            'comentario' => 'nullable|string|max:1000',
        ]);

        FeedbackConteudo::create([
            'aluno_id' => Auth::user()->aluno->id,
            'conteudo_gerado_id' => $validated['conteudo_gerado_id'],
            'nota' => $validated['nota'],
            'comentario' => $validated['comentario'],
        ]);

        return back()->with('success', 'Obrigado pelo seu feedback!');
    }
}