<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Topico;
use App\Models\AreaDeConhecimento;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Pagination\LengthAwarePaginator;

class TopicoController extends Controller
{
    public function index(): View
    {
        // **INÍCIO DA MODIFICAÇÃO PARA PAGINAÇÃO**
        $perPage = 20; // Itens por página, conforme solicitado

        // 1. Pega todos os tópicos com suas áreas
        $allTopicos = Topico::with('areaDeConhecimento')->get();

        // 2. Agrupa para poder ordenar por trilha
        $grouped = $allTopicos->groupBy(fn($topico) => $topico->areaDeConhecimento->conteudo ?? 'Outros');
        
        // 3. Define a ordem customizada das trilhas
        $order = ['ENEM', 'OBMEP', 'SPAECE', 'SAEB'];
        $sortedAndGrouped = collect();
        foreach ($order as $trilha) {
            if ($grouped->has($trilha)) {
                $sortedAndGrouped->put($trilha, $grouped->pull($trilha));
            }
        }
        // Adiciona os grupos restantes
        foreach ($grouped as $key => $value) {
            $sortedAndGrouped->put($key, $value);
        }

        // 4. Achata a coleção ordenada para criar a paginação
        $sortedFlatTopicos = $sortedAndGrouped->flatMap(fn($topicos) => $topicos);

        // 5. Cria a instância do paginador manualmente
        $currentPage = LengthAwarePaginator::resolveCurrentPage();
        $currentPageItems = $sortedFlatTopicos->slice(($currentPage - 1) * $perPage, $perPage);
        $paginator = new LengthAwarePaginator(
            $currentPageItems,
            $sortedFlatTopicos->count(),
            $perPage,
            $currentPage,
            ['path' => LengthAwarePaginator::resolveCurrentPath()]
        );

        // 6. Agrupa novamente apenas os itens da página atual para a view
        $groupedForCurrentPage = $currentPageItems->groupBy(fn($topico) => $topico->areaDeConhecimento->conteudo ?? 'Outros');

        return view('admin.topicos.index', [
            'groupedTopicos' => $groupedForCurrentPage,
            'paginator' => $paginator
        ]);
        // **FIM DA MODIFICAÇÃO**
    }

    // ... (restante do controller permanece o mesmo)
    public function create(): View
    {
        $allAreas = AreaDeConhecimento::all()->groupBy('conteudo');
        $order = ['ENEM', 'OBMEP', 'SPAECE', 'SAEB'];
        $groupedAreas = collect();

        foreach ($order as $trilha) {
            if ($allAreas->has($trilha)) {
                $groupedAreas->put($trilha, $allAreas->pull($trilha));
            }
        }

        foreach ($allAreas as $key => $value) {
            $groupedAreas->put($key ?: 'Outros', $value);
        }
        
        return view('admin.topicos.create', ['areas' => $groupedAreas]);
    }

    public function edit(Topico $topico): View
    {
        $allAreas = AreaDeConhecimento::all()->groupBy('conteudo');
        $order = ['ENEM', 'OBMEP', 'SPAECE', 'SAEB'];
        $groupedAreas = collect();

        foreach ($order as $trilha) {
            if ($allAreas->has($trilha)) {
                $groupedAreas->put($trilha, $allAreas->pull($trilha));
            }
        }

        foreach ($allAreas as $key => $value) {
            $groupedAreas->put($key ?: 'Outros', $value);
        }

        return view('admin.topicos.edit', [
            'topico' => $topico,
            'areas' => $groupedAreas
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validatedData = $request->validate([
            'nome' => 'required|string|max:255|unique:topicos',
            'area_de_conhecimento_id' => 'required|exists:areas_de_conhecimento,id',
            'nivel_dificuldade' => 'required|integer|min:1',
            'prompt_personalizado' => 'nullable|string',
        ]);

        Topico::create($validatedData);
        return redirect()->route('admin.topicos.index')->with('success', 'Tópico criado com sucesso!');
    }

    public function update(Request $request, Topico $topico): RedirectResponse
    {
        $validatedData = $request->validate([
            'nome' => 'required|string|max:255|unique:topicos,nome,' . $topico->id,
            'area_de_conhecimento_id' => 'required|exists:areas_de_conhecimento,id',
            'nivel_dificuldade' => 'required|integer|min:1',
            'prompt_personalizado' => 'nullable|string',
        ]);
        
        $topico->update($validatedData);
        return redirect()->route('admin.topicos.index')->with('success', 'Tópico atualizado com sucesso!');
    }

    public function destroy(Topico $topico): RedirectResponse
    {
        $topico->delete();
        return redirect()->route('admin.topicos.index')->with('success', 'Tópico excluído com sucesso!');
    }
}