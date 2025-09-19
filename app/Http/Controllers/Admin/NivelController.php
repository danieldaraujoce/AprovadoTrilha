<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Nivel;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;

class NivelController extends Controller
{
    /**
     * Exibe uma lista dos níveis.
     */
    public function index(): View
    {
        $niveis = Nivel::orderBy('tokens_necessarios')->paginate(10);
        return view('admin.niveis.index', compact('niveis'));
    }

    /**
     * Mostra o formulário para criar um novo nível.
     */
    public function create(): View
    {
        return view('admin.niveis.create');
    }

    /**
     * Guarda um novo nível no banco de dados.
     */
    public function store(Request $request): RedirectResponse
    {
        $validatedData = $request->validate([
            'nome' => 'required|string|max:255|unique:niveis',
            'tokens_necessarios' => 'required|integer|min:0',
            'icone_svg' => 'nullable|string',
        ]);

        Nivel::create($validatedData);

        return redirect()->route('admin.niveis.index')->with('success', 'Nível criado com sucesso!');
    }

    /**
     * Mostra o formulário para editar um nível existente.
     */
    public function edit(Nivel $nivel): View
    {
        return view('admin.niveis.edit', compact('nivel'));
    }

    /**
     * Atualiza um nível no banco de dados.
     */
    public function update(Request $request, Nivel $nivel): RedirectResponse
    {
        $validatedData = $request->validate([
            'nome' => 'required|string|max:255|unique:niveis,nome,' . $nivel->id,
            'tokens_necessarios' => 'required|integer|min:0',
            'icone_svg' => 'nullable|string',
        ]);

        $nivel->update($validatedData);

        return redirect()->route('admin.niveis.index')->with('success', 'Nível atualizado com sucesso!');
    }

    /**
     * Remove um nível do banco de dados.
     */
    public function destroy(Nivel $nivel): RedirectResponse
    {
        $nivel->delete();
        return redirect()->route('admin.niveis.index')->with('success', 'Nível excluído com sucesso!');
    }
}