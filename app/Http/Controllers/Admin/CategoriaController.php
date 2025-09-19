<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Categoria;
use App\Models\Trilha;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;

class CategoriaController extends Controller
{
    public function index()
    {
        $categorias = Categoria::latest()->paginate(15);
        return view('admin.categorias.index', compact('categorias'));
    }

    public function create(): View
    {
        // Busca todas as trilhas para o formulário
        $trilhas = Trilha::orderBy('nome')->get();
        return view('admin.categorias.create', compact('trilhas'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validatedData = $request->validate([
            'nome' => 'required|string|max:255|unique:categorias',
            'descricao' => 'nullable|string',
            'trilha_id' => 'nullable|exists:trilhas,id', // Valida o novo campo
        ]);

        $validatedData['slug'] = Str::slug($validatedData['nome']);
        Categoria::create($validatedData);

        return redirect()->route('admin.categorias.index')->with('success', 'Categoria criada com sucesso!');
    }

    /**
     * Mostra o formulário para editar uma categoria existente.
     */
    public function edit(Categoria $categoria): View
    {
        // Busca todas as trilhas para o formulário
        $trilhas = Trilha::orderBy('nome')->get();
        return view('admin.categorias.edit', compact('categoria', 'trilhas'));
    }

    public function update(Request $request, Categoria $categoria): RedirectResponse
    {
        $validatedData = $request->validate([
            'nome' => 'required|string|max:255|unique:categorias,nome,' . $categoria->id,
            'descricao' => 'nullable|string',
            'trilha_id' => 'nullable|exists:trilhas,id',
        ]);

        $validatedData['slug'] = Str::slug($validatedData['nome']);
        $categoria->update($validatedData);

        return redirect()->route('admin.categorias.index')->with('success', 'Categoria atualizada com sucesso!');
    }

    /**
    * Remove a categoria do banco de dados.
    */
    public function destroy(Categoria $categoria)
    {
        $categoria->delete();
        return redirect()->route('admin.categorias.index')->with('success', 'Categoria excluída com sucesso!');
    }
}