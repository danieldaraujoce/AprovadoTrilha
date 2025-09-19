<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class OrdemController extends Controller
{
    public function update(Request $request)
    {
        $request->validate([
            'ids' => 'required|array',
            'modelo' => 'required|string', // Ex: 'App\Models\Modulo'
        ]);

        $modelo = $request->modelo;
        
        // Verifica se a classe do modelo existe para segurança
        if (!class_exists($modelo)) {
            return response()->json(['message' => 'Modelo inválido.'], 400);
        }

        foreach ($request->ids as $index => $id) {
            $modelo::where('id', $id)->update(['ordem' => $index]);
        }

        return response()->json(['message' => 'Ordem atualizada com sucesso!']);
    }
}