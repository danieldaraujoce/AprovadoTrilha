<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Competencia;
use App\Models\Cargo;
use Illuminate\Http\Request;

class CompetenciaController extends Controller
{
    public function index()
    {
        $competencias = Competencia::with('cargo')->orderBy('nome')->paginate(15);
        return view('admin.competencias.index', compact('competencias'));
    }

    public function create()
    {
        $cargos = Cargo::orderBy('nome')->get();
        return view('admin.competencias.create', compact('cargos'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'cargo_id' => 'required|exists:cargos,id',
            'nome' => 'required|string|max:255',
            'descricao' => 'nullable|string',
        ]);

        Competencia::create($request->all());

        return redirect()->route('admin.competencias.index')->with('success', 'Competência criada com sucesso!');
    }

    public function edit(Competencia $competencia)
    {
        $cargos = Cargo::orderBy('nome')->get();
        return view('admin.competencias.edit', compact('competencia', 'cargos'));
    }

    public function update(Request $request, Competencia $competencia)
    {
        $request->validate([
            'cargo_id' => 'required|exists:cargos,id',
            'nome' => 'required|string|max:255',
            'descricao' => 'nullable|string',
        ]);

        $competencia->update($request->all());

        return redirect()->route('admin.competencias.index')->with('success', 'Competência atualizada com sucesso!');
    }

    public function destroy(Competencia $competencia)
    {
        $competencia->delete();
        return redirect()->route('admin.competencias.index')->with('success', 'Competência excluída com sucesso!');
    }
}