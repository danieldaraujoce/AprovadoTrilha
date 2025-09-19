<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Concurso;
use App\Models\Banca;
use App\Models\Orgao;
use App\Models\MasterTopico;
use Illuminate\Http\Request;

class ConcursoController extends Controller
{
    public function index()
    {
        $concursos = Concurso::with(['banca', 'orgao'])->orderBy('ano', 'desc')->paginate(15);
        return view('admin.concursos.index', compact('concursos'));
    }

    public function create()
    {
        $bancas = Banca::orderBy('nome')->get();
        $orgaos = Orgao::orderBy('nome')->get();
        
        // CORREÇÃO: Busca apenas tópicos cuja Área de Conhecimento pertence a CONCURSO.
        $topicosCatalogo = MasterTopico::whereHas('areaDeConhecimento', function ($query) {
                $query->where('conteudo', 'CONCURSO');
            })
            ->with('areaDeConhecimento')
            ->orderBy('nome')
            ->get()
            ->groupBy('areaDeConhecimento.nome');

        return view('admin.concursos.create', compact('bancas', 'orgaos', 'topicosCatalogo'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'titulo' => 'required|string|max:255',
            'orgao_id' => 'required|exists:orgaos,id',
            'banca_id' => 'required|exists:bancas,id',
            'ano' => 'required|digits:4|integer|min:2000',
            'edital_url' => 'nullable|url',
            'ativo' => 'boolean',
        ]);

        $concurso = Concurso::create($request->all());

        return redirect()->route('admin.concursos.edit', $concurso->id)->with('success', 'Concurso criado! Agora adicione os tópicos ao edital.');
    }
    
    public function show(Concurso $concurso)
    {
        $concurso->load('topicos.areaDeConhecimento');
        $topicosAgrupados = $concurso->topicos->groupBy('areaDeConhecimento.nome');
        return view('admin.concursos.show', compact('concurso', 'topicosAgrupados'));
    }

    public function edit(Concurso $concurso)
    {
        $bancas = Banca::orderBy('nome')->get();
        $orgaos = Orgao::orderBy('nome')->get();
        
        // CORREÇÃO: Busca apenas tópicos cuja Área de Conhecimento pertence a CONCURSO.
        $topicosCatalogo = MasterTopico::whereHas('areaDeConhecimento', function ($query) {
                $query->where('conteudo', 'CONCURSO');
            })
            ->with('areaDeConhecimento')
            ->orderBy('nome')
            ->get()
            ->groupBy('areaDeConhecimento.nome');
        
        $topicosDoConcursoIds = $concurso->topicos()->pluck('master_topicos.id')->toArray();

        return view('admin.concursos.edit', compact('concurso', 'bancas', 'orgaos', 'topicosCatalogo', 'topicosDoConcursoIds'));
    }

    public function update(Request $request, Concurso $concurso)
    {
        $request->validate([
            'titulo' => 'required|string|max:255',
            'orgao_id' => 'required|exists:orgaos,id',
            'banca_id' => 'required|exists:bancas,id',
            'ano' => 'required|digits:4|integer|min:2000',
            'edital_url' => 'nullable|url',
            'ativo' => 'boolean',
            'topicos' => 'nullable|array',
            'topicos.*' => 'exists:master_topicos,id',
        ]);

        $concurso->update($request->except('topicos'));

        if ($request->has('topicos')) {
            $concurso->topicos()->sync($request->topicos);
        } else {
            $concurso->topicos()->sync([]);
        }

        return redirect()->route('admin.concursos.index')->with('success', 'Concurso e edital atualizados com sucesso!');
    }

    public function destroy(Concurso $concurso)
    {
        $concurso->delete();
        return redirect()->route('admin.concursos.index')->with('success', 'Concurso excluído com sucesso!');
    }
}