<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\RedacaoTema;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;

class RedacaoTemaController extends Controller
{
    public function index(): View
    {
        $temas = RedacaoTema::latest()->paginate(15);
        return view('admin.redacao.index', compact('temas'));
    }

    public function create(): View
    {
        return view('admin.redacao.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'titulo' => 'required|string|max:255|unique:redacao_temas',
            'descricao' => 'required|string|max:500',
            'textos_apoio' => 'required|string',
            'ativo' => 'sometimes|boolean',
        ]);

        $validated['ativo'] = $request->has('ativo');
        RedacaoTema::create($validated);

        return redirect()->route('admin.redacao-temas.index')->with('success', 'Tema de redação criado com sucesso!');
    }

    // CORRIGIDO: A variável agora é $redacao_tema
    public function edit(RedacaoTema $redacao_tema): View
    {
        return view('admin.redacao.edit', ['tema' => $redacao_tema]);
    }

    // CORRIGIDO: A variável agora é $redacao_tema
    public function update(Request $request, RedacaoTema $redacao_tema): RedirectResponse
    {
        $validated = $request->validate([
            'titulo' => 'required|string|max:255|unique:redacao_temas,titulo,' . $redacao_tema->id,
            'descricao' => 'required|string|max:500',
            'textos_apoio' => 'required|string',
            'ativo' => 'sometimes|boolean',
        ]);

        $validated['ativo'] = $request->has('ativo');
        $redacao_tema->update($validated);

        return redirect()->route('admin.redacao-temas.index')->with('success', 'Tema de redação atualizado com sucesso!');
    }

    // CORRIGIDO: A variável agora é $redacao_tema
    public function destroy(RedacaoTema $redacao_tema): RedirectResponse
    {
        $redacao_tema->delete();
        return redirect()->route('admin.redacao-temas.index')->with('success', 'Tema de redação excluído com sucesso!');
    }
}