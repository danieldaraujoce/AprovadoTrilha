<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AreaDeConhecimento;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;

class AreaDeConhecimentoController extends Controller
{
    public function index(): View
    {
        // Busca todas as áreas, ordena pelo campo 'conteudo' e depois por 'nome',
        // e finalmente agrupa pelo campo 'conteudo'.
        $areasAgrupadas = AreaDeConhecimento::orderBy('conteudo', 'asc')
            ->orderBy('nome', 'asc')
            ->get()
            ->groupBy('conteudo');

        return view('admin.areas-de-conhecimento.index', compact('areasAgrupadas'));
    }

    public function create(): View
    {
        return view('admin.areas-de-conhecimento.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validatedData = $request->validate([
            'nome' => 'required|string|max:255|unique:areas_de_conhecimento',
            'conteudo' => 'nullable|string',
        ]);

        AreaDeConhecimento::create($validatedData);
        return redirect()->route('admin.areas-de-conhecimento.index')->with('success', 'Área de Conhecimento criada com sucesso!');
    }

    public function edit(AreaDeConhecimento $areas_de_conhecimento): View
    {
        return view('admin.areas-de-conhecimento.edit', ['area' => $areas_de_conhecimento]);
    }

    public function update(Request $request, AreaDeConhecimento $areas_de_conhecimento): RedirectResponse
    {
        $validatedData = $request->validate([
            'nome' => 'required|string|max:255|unique:areas_de_conhecimento,nome,' . $areas_de_conhecimento->id,
            'conteudo' => 'nullable|string',
        ]);

        $areas_de_conhecimento->update($validatedData);
        return redirect()->route('admin.areas-de-conhecimento.index')->with('success', 'Área de Conhecimento atualizada com sucesso!');
    }

    public function destroy(AreaDeConhecimento $areas_de_conhecimento): RedirectResponse
    {
        if ($areas_de_conhecimento->masterTopicos()->count() > 0) {
            return back()->with('error', 'Não é possível excluir esta área, pois ela está associada a tópicos.');
        }

        $areas_de_conhecimento->delete();
        return redirect()->route('admin.areas-de-conhecimento.index')->with('success', 'Área de Conhecimento excluída com sucesso!');
    }
}