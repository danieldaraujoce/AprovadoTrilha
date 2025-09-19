<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Aula;
use App\Models\Modulo;
use Illuminate\Http\Request;

class AulaController extends Controller
{
    /**
     * Exibe o formulário para criar uma nova aula para um módulo específico.
     */
    public function create(Modulo $modulo)
    {
        return view('admin.aulas.create', compact('modulo'));
    }

    /**
     * Salva a nova aula no banco de dados.
     */
    public function store(Request $request, Modulo $modulo)
    {
        $validatedData = $request->validate([
            'titulo' => 'required|string|max:255',
            'descricao' => 'nullable|string',
            'video_url' => 'required|url',
            'ordem' => 'required|integer|min:0',
        ]);

        $modulo->aulas()->create($validatedData);

        return redirect()->route('admin.cursos.show', $modulo->curso_id)->with('success', 'Aula adicionada com sucesso!');
    }

    /**
     * Mostra o formulário para editar uma aula.
     */
    public function edit(Aula $aula)
    {
        return view('admin.aulas.edit', compact('aula'));
    }

    /**
     * Atualiza uma aula no banco de dados.
     */
    public function update(Request $request, Aula $aula)
    {
        $validatedData = $request->validate([
            'titulo' => 'required|string|max:255',
            'descricao' => 'nullable|string',
            'video_url' => 'required|url',
            'ordem' => 'required|integer|min:0',
        ]);

        $aula->update($validatedData);

        return redirect()->route('admin.cursos.show', $aula->modulo->curso_id)->with('success', 'Aula atualizada com sucesso!');
    }

    /**
     * Remove uma aula do banco de dados.
     */
    public function destroy(Aula $aula)
    {
        $cursoId = $aula->modulo->curso_id;
        $aula->delete();

        return redirect()->route('admin.cursos.show', $cursoId)->with('success', 'Aula excluída com sucesso!');
    }
}