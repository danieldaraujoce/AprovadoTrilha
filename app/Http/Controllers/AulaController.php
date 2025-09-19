<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Aula;
use App\Models\ProgressoAula;
use Illuminate\Http\Request;

class AulaController extends Controller
{
    public function show(Aula $aula)
    {
        // Garante que a aula pertence a um curso publicado
        if (!$aula->modulo->curso->publicado && (auth()->user()->role !== 'admin')) {
            abort(404);
        }

        $aula->load('modulo.curso');
        return view('aluno.aulas.show', compact('aula'));
    }

    public function marcarComoConcluida(Request $request, Aula $aula)
    {
        $alunoId = auth()->user()->aluno->id;

        ProgressoAula::updateOrCreate(
            ['aluno_id' => $alunoId, 'aula_id' => $aula->id],
            ['concluido' => true]
        );

        return back()->with('success', 'Aula marcada como concluída!');
    }
}