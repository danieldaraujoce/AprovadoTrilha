<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AreaDeConhecimento;
use App\Models\Topico; 
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Pagination\LengthAwarePaginator;

class ObmepController extends Controller
{
    /**
     * Exibe a lista de tópicos da trilha OBMEP com paginação.
     */
    public function index(): View
    {
        $perPage = 20;

        // 1. Busca IDs das áreas que são da OBMEP
        $areaIds = AreaDeConhecimento::where('conteudo', 'OBMEP')->pluck('id');

        // 2. Busca todos os tópicos que pertencem a essas áreas
        $allTopicos = Topico::whereIn('area_de_conhecimento_id', $areaIds)
                            ->with('areaDeConhecimento')
                            ->get();
        
        // 3. Agrupa os tópicos para manter a organização visual na página
        $groupedTopicos = $allTopicos->sortBy('areaDeConhecimento.nome')
                                     ->groupBy('areaDeConhecimento.nome');

        // 4. Achata a coleção para poder paginar
        $flatTopicos = $groupedTopicos->flatMap(fn($topicos) => $topicos);

        // 5. Cria a paginação manualmente
        $currentPage = LengthAwarePaginator::resolveCurrentPage();
        $currentPageItems = $flatTopicos->slice(($currentPage - 1) * $perPage, $perPage);

        $paginator = new LengthAwarePaginator(
            $currentPageItems,
            $flatTopicos->count(),
            $perPage,
            $currentPage,
            ['path' => LengthAwarePaginator::resolveCurrentPath()]
        );

        // 6. Reagrupa apenas os itens da página atual para enviar à view
        $groupedForCurrentPage = $currentPageItems->groupBy(fn($topico) => $topico->areaDeConhecimento->nome ?? 'Sem Área');

        return view('admin.obmep.index', [
            'topicosAgrupados' => $groupedForCurrentPage,
            'paginator' => $paginator
        ]);
    }

    /**
     * Mostra o formulário para criar um novo tópico para a OBMEP.
     */
    public function create(): View
    {
        $areas = AreaDeConhecimento::where('conteudo', 'OBMEP')->orderBy('nome')->get();
        return view('admin.obmep.create', compact('areas'));
    }

    /**
     * Salva um novo tópico no banco de dados.
     */
    public function store(Request $request): RedirectResponse
    {
        $validatedData = $request->validate([
            'nome' => 'required|string|max:255|unique:topicos',
            'area_de_conhecimento_id' => 'required|exists:areas_de_conhecimento,id',
            'nivel_dificuldade' => 'required|integer|min:1',
            'prompt_personalizado' => 'nullable|string',
        ]);

        Topico::create($validatedData);

        return redirect()->route('admin.obmep.index')->with('success', 'Tópico adicionado à OBMEP com sucesso!');
    }

    /**
     * Mostra o formulário para editar um tópico existente.
     */
    public function edit(Topico $obmep): View
    {
        $areas = AreaDeConhecimento::where('conteudo', 'OBMEP')->orderBy('nome')->get();
        return view('admin.obmep.edit', ['topico' => $obmep, 'areas' => $areas]);
    }

    /**
     * Atualiza um tópico no banco de dados.
     */
    public function update(Request $request, Topico $obmep): RedirectResponse
    {
        $validatedData = $request->validate([
            'nome' => 'required|string|max:255|unique:topicos,nome,' . $obmep->id,
            'area_de_conhecimento_id' => 'required|exists:areas_de_conhecimento,id',
            'nivel_dificuldade' => 'required|integer|min:1',
            'prompt_personalizado' => 'nullable|string',
        ]);

        $obmep->update($validatedData);

        return redirect()->route('admin.obmep.index')->with('success', 'Tópico da OBMEP atualizado com sucesso!');
    }

    /**
     * Remove um tópico do banco de dados.
     */
    public function destroy(Topico $obmep): RedirectResponse
    {
        $obmep->delete();
        return redirect()->route('admin.obmep.index')->with('success', 'Tópico da OBMEP excluído com sucesso!');
    }
}