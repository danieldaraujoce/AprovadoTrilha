<?php

namespace App\Http\Controllers;

use App\Models\Categoria;
use Illuminate\Http\Request;

class CategoriaController extends Controller
{
    /**
     * Exibe uma categoria e os cursos publicados associados a ela.
     */
    public function show(Categoria $categoria)
    {
        // Carrega a categoria com seus cursos já filtrados (apenas publicados)
        $categoria->load(['cursos' => function ($query) {
            $query->where('publicado', true);
        }]);

        return view('aluno.categoria.show', compact('categoria'));
    }
}