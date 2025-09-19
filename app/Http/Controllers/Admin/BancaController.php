<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Banca;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class BancaController extends Controller
{
    public function index()
    {
        $bancas = Banca::orderBy('nome')->paginate(15);
        // A view para esta lista precisa ser criada em:
        // resources/views/admin/bancas/index.blade.php
        return view('admin.bancas.index', compact('bancas'));
    }

    public function create()
    {
        // A view para o formulário de criação precisa ser criada em:
        // resources/views/admin/bancas/create.blade.php
        return view('admin.bancas.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nome' => 'required|string|max:255|unique:bancas',
        ]);

        Banca::create([
            'nome' => $request->nome,
            'slug' => Str::slug($request->nome),
        ]);

        return redirect()->route('admin.bancas.index')->with('success', 'Banca criada com sucesso!');
    }

    public function edit(Banca $banca)
    {
        // A view para o formulário de edição precisa ser criada em:
        // resources/views/admin/bancas/edit.blade.php
        return view('admin.bancas.edit', compact('banca'));
    }

    public function update(Request $request, Banca $banca)
    {
        $request->validate([
            'nome' => 'required|string|max:255|unique:bancas,nome,' . $banca->id,
        ]);

        $banca->update([
            'nome' => $request->nome,
            'slug' => Str::slug($request->nome),
        ]);

        return redirect()->route('admin.bancas.index')->with('success', 'Banca atualizada com sucesso!');
    }

    public function destroy(Banca $banca)
    {
        // Adicionar verificação se a banca está em uso antes de deletar, se necessário.
        $banca->delete();
        return redirect()->route('admin.bancas.index')->with('success', 'Banca excluída com sucesso!');
    }
}