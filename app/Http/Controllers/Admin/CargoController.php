<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Cargo;
use Illuminate\Http\Request;

class CargoController extends Controller
{
    public function index()
    {
        $cargos = Cargo::orderBy('nome')->paginate(15);
        return view('admin.cargos.index', compact('cargos'));
    }

    public function create()
    {
        return view('admin.cargos.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nome' => 'required|string|max:255|unique:cargos',
            'descricao' => 'nullable|string',
        ]);

        Cargo::create($request->all());

        return redirect()->route('admin.cargos.index')->with('success', 'Cargo criado com sucesso!');
    }

    public function edit(Cargo $cargo)
    {
        return view('admin.cargos.edit', compact('cargo'));
    }

    public function update(Request $request, Cargo $cargo)
    {
        $request->validate([
            'nome' => 'required|string|max:255|unique:cargos,nome,' . $cargo->id,
            'descricao' => 'nullable|string',
        ]);

        $cargo->update($request->all());

        return redirect()->route('admin.cargos.index')->with('success', 'Cargo atualizado com sucesso!');
    }

    public function destroy(Cargo $cargo)
    {
        $cargo->delete();
        return redirect()->route('admin.cargos.index')->with('success', 'Cargo excluído com sucesso!');
    }
}