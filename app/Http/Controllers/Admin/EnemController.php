<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AreaDeConhecimento;
use App\Models\Topico; // Alterado de MasterTopico para Topico
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Pagination\LengthAwarePaginator;

class EnemController extends Controller
{
    /**
     * Exibe a lista de tópicos da trilha ENEM com paginação.
     */
    public function index(): View
    {
        $perPage = 20;

        // Busca IDs das áreas que são do ENEM
        $areaIds = AreaDeConhecimento::where('conteudo', 'ENEM')->pluck('id');

        // Busca todos os tópicos que pertencem a essas áreas
        $allTopicos = Topico::whereIn('area_de_conhecimento_id', $areaIds)
                            ->with('areaDeConhecimento')
                            ->get();
        
        // Agrupa os tópicos para manter a organização visual na página
        $groupedTopicos = $allTopicos->sortBy('areaDeConhecimento.nome')
                                     ->groupBy('areaDeConhecimento.nome');

        // Achata a coleção para poder paginar
        $flatTopicos = $groupedTopicos->flatMap(fn($topicos) => $topicos);

        // Cria a paginação manualmente
        $currentPage = LengthAwarePaginator::resolveCurrentPage();
        $currentPageItems = $flatTopicos->slice(($currentPage - 1) * $perPage, $perPage);

        $paginator = new LengthAwarePaginator(
            $currentPageItems,
            $flatTopicos->count(),
            $perPage,
            $currentPage,
            ['path' => LengthAwarePaginator::resolveCurrentPath()]
        );

        // Reagrupa apenas os itens da página atual para enviar à view
        $groupedForCurrentPage = $currentPageItems->groupBy(fn($topico) => $topico->areaDeConhecimento->nome ?? 'Sem Área');

        return view('admin.enem.index', [
            'topicosAgrupados' => $groupedForCurrentPage,
            'paginator' => $paginator
        ]);
    }

    /**
     * Mostra o formulário para criar um novo tópico para o ENEM.
     */
    public function create(): View
    {
        $areas = AreaDeConhecimento::where('conteudo', 'ENEM')->orderBy('nome')->get();
        return view('admin.enem.create', compact('areas'));
    }

    /**
     * Salva um novo tópico no banco de dados.
     */
    public function store(Request $request): RedirectResponse
    {
        $validatedData = $request->validate([
            'nome' => 'required|string|max:255|unique:topicos', // Corrigido para 'topicos'
            'area_de_conhecimento_id' => 'required|exists:areas_de_conhecimento,id',
            'nivel_dificuldade' => 'required|integer|min:1',
            'prompt_personalizado' => 'nullable|string',
        ]);

        // Cria o tópico diretamente. Não há mais anexo a trilhas.
        Topico::create($validatedData);

        return redirect()->route('admin.enem.index')->with('success', 'Tópico adicionado ao ENEM com sucesso!');
    }

    /**
     * Mostra o formulário para editar um tópico existente.
     */
    public function edit(Topico $enem): View
    {
        $areas = AreaDeConhecimento::where('conteudo', 'ENEM')->orderBy('nome')->get();
        return view('admin.enem.edit', ['topico' => $enem, 'areas' => $areas]);
    }

    /**
     * Atualiza um tópico no banco de dados.
     */
    public function update(Request $request, Topico $enem): RedirectResponse
    {
        $validatedData = $request->validate([
            'nome' => 'required|string|max:255|unique:topicos,nome,' . $enem->id, // Corrigido para 'topicos'
            'area_de_conhecimento_id' => 'required|exists:areas_de_conhecimento,id',
            'nivel_dificuldade' => 'required|integer|min:1',
            'prompt_personalizado' => 'nullable|string',
        ]);

        $enem->update($validatedData);

        return redirect()->route('admin.enem.index')->with('success', 'Tópico do ENEM atualizado com sucesso!');
    }

    /**
     * Remove um tópico do banco de dados.
     */
    public function destroy(Topico $enem): RedirectResponse
    {
        $enem->delete();
        return redirect()->route('admin.enem.index')->with('success', 'Tópico do ENEM excluído com sucesso!');
    }
}