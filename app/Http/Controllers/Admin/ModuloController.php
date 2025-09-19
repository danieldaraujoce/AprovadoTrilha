<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Curso;
use App\Models\Modulo;
use Illuminate\Http\Request;

class ModuloController extends Controller
{
    /**
     * Exibe o formulário para criar um novo módulo para um curso específico.
     */
    public function create(Curso $curso)
    {
        return view('admin.modulos.create', compact('curso'));
    }

    /**
     * Salva o novo módulo no banco de dados.
     */
    public function store(Request $request, Curso $curso)
    {
        $validatedData = $request->validate([
            'titulo' => 'required|string|max:255',
            'ordem' => 'required|integer|min:0',
        ]);

        $curso->modulos()->create($validatedData);

        return redirect()->route('admin.cursos.show', $curso->id)->with('success', 'Módulo adicionado com sucesso!');
    }
    
    /**
     * Mostra o formulário para editar um módulo.
     */
    public function edit(Modulo $modulo)
    {
        return view('admin.modulos.edit', compact('modulo'));
    }

    /**
     * Atualiza um módulo no banco de dados.
     */
    public function update(Request $request, Modulo $modulo)
    {
        $validatedData = $request->validate([
            'titulo' => 'required|string|max:255',
            'ordem' => 'required|integer|min:0',
        ]);

        $modulo->update($validatedData);

        return redirect()->route('admin.cursos.show', $modulo->curso_id)->with('success', 'Módulo atualizado com sucesso!');
    }

    /**
     * Remove um módulo do banco de dados.
     */
    public function destroy(Modulo $modulo)
    {
        $cursoId = $modulo->curso_id;
        $modulo->delete();

        return redirect()->route('admin.cursos.show', $cursoId)->with('success', 'Módulo excluído com sucesso!');
    }
}