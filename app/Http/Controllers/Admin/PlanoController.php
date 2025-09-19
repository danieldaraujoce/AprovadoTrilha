<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Plano;
use App\Models\Trilha;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;

class PlanoController extends Controller
{
    /**
     * Exibe uma lista dos planos e as métricas.
     */
    public function index(): View
    {
        $planos = Plano::latest()->paginate(10);
        // Busca as informações dinâmicas para os cards
        $totalPlanos = Plano::count();
        $planosAtivos = Plano::where('ativo', true)->count();

        return view('admin.planos.index', compact('planos', 'totalPlanos', 'planosAtivos'));
    }

    /**
     * Mostra o formulário para criar um novo plano.
     */
    public function create(): View
    {
        $trilhas = Trilha::orderBy('nome')->get(); // Busca as trilhas para o formulário
        return view('admin.planos.create', compact('trilhas'));
    }

    /**
     * Guarda um novo plano no banco de dados.
     */
    public function store(Request $request): RedirectResponse
    {
        $validatedData = $request->validate([
            'nome' => 'required|string|max:255|unique:planos',
            'preco' => 'required|numeric|min:0',
            'duracao_em_dias' => 'required|integer|min:1',
            'descricao' => 'nullable|string',
            'trilhas' => 'nullable|array', // Valida o array de trilhas
            'trilhas.*' => 'exists:trilhas,id', // Valida cada ID da trilha
        ]);

        $plano = Plano::create($validatedData);
        $plano->trilhas()->sync($request->input('trilhas', [])); // Salva as associações

        return redirect()->route('admin.planos.index')->with('success', 'Plano criado com sucesso!');
    }

    /**
     * Mostra o formulário para editar um plano existente.
     */
    public function edit(Plano $plano): View
    {
        $trilhas = Trilha::orderBy('nome')->get();
        $plano->load('trilhas'); // Garante que as trilhas associadas sejam carregadas
        return view('admin.planos.edit', compact('plano', 'trilhas'));
    }

    /**
     * Atualiza um plano no banco de dados.
     */
    public function update(Request $request, Plano $plano): RedirectResponse
    {
        $validatedData = $request->validate([
            'nome' => 'required|string|max:255|unique:planos,nome,' . $plano->id,
            'preco' => 'required|numeric|min:0',
            'duracao_em_dias' => 'required|integer|min:1',
            'descricao' => 'nullable|string',
            'trilhas' => 'nullable|array',
            'trilhas.*' => 'exists:trilhas,id',
        ]);

        $plano->update($validatedData);
        $plano->trilhas()->sync($request->input('trilhas', [])); // Atualiza as associações

        return redirect()->route('admin.planos.index')->with('success', 'Plano atualizado com sucesso!');
    }

    /**
     * Remove um plano do banco de dados.
     */
    public function destroy(Plano $plano): RedirectResponse
    {
        $plano->delete();
        return redirect()->route('admin.planos.index')->with('success', 'Plano excluído com sucesso!');
    }
}