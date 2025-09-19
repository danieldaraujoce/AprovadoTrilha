<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Orgao;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class OrgaoController extends Controller
{
    /**
     * Exibe a lista de todos os órgãos.
     */
    public function index()
    {
        $orgaos = Orgao::orderBy('nome')->paginate(15);
        return view('admin.orgaos.index', compact('orgaos'));
    }

    /**
     * Mostra o formulário para criar um novo órgão.
     */
    public function create()
    {
        return view('admin.orgaos.create');
    }

    /**
     * Salva um novo órgão no banco de dados.
     */
    public function store(Request $request)
    {
        $request->validate([
            'nome' => 'required|string|max:255|unique:orgaos',
            'esfera' => 'required|in:Federal,Estadual,Municipal',
        ]);

        Orgao::create([
            'nome' => $request->nome,
            'slug' => Str::slug($request->nome),
            'esfera' => $request->esfera,
        ]);

        return redirect()->route('admin.orgaos.index')->with('success', 'Órgão criado com sucesso!');
    }

    /**
     * Mostra o formulário para editar um órgão existente.
     */
    public function edit(Orgao $orgao)
    {
        return view('admin.orgaos.edit', compact('orgao'));
    }

    /**
     * Atualiza um órgão no banco de dados.
     */
    public function update(Request $request, Orgao $orgao)
    {
        $request->validate([
            'nome' => 'required|string|max:255|unique:orgaos,nome,' . $orgao->id,
            'esfera' => 'required|in:Federal,Estadual,Municipal',
        ]);

        $orgao->update([
            'nome' => $request->nome,
            'slug' => Str::slug($request->nome),
            'esfera' => $request->esfera,
        ]);

        return redirect()->route('admin.orgaos.index')->with('success', 'Órgão atualizado com sucesso!');
    }

    /**
     * Remove um órgão do banco de dados.
     */
    public function destroy(Orgao $orgao)
    {
        // Adicionar verificação se o órgão está em uso por algum concurso, se necessário.
        $orgao->delete();
        return redirect()->route('admin.orgaos.index')->with('success', 'Órgão excluído com sucesso!');
    }
}