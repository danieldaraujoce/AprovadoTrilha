<?php

namespace App\Http\Controllers\Aluno;

use App\Http\Controllers\Controller;
use App\Models\Trilha;
use App\Models\Curso;
use App\Models\Categoria;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CatalogoController extends Controller
{
    /**
     * Exibe a página com todas as trilhas de estudo disponíveis.
     */
    public function trilhas(): View
    {
        $trilhas = Trilha::where('ativo', true)->orderBy('nome')->get();
        
        return view('aluno.catalogo.index', [
            'titulo' => 'Trilhas de Estudo',
            'descricao' => 'Escolha uma trilha de estudo para focar seus aprendizados.',
            'itens' => $trilhas,
            'rotaItem' => 'aluno.trilha.show' // Rota para o item individual
        ]);
    }

    /**
     * Exibe a página com todos os cursos disponíveis.
     */
    public function cursos(): View
    {
        $cursos = Curso::where('publicado', true)->orderBy('titulo')->get();
        
        return view('aluno.catalogo.index', [
            'titulo' => 'Cursos Disponíveis',
            'descricao' => 'Navegue por nossos cursos e aprimore seus conhecimentos.',
            'itens' => $cursos,
            'rotaItem' => 'aluno.cursos.show' // Rota para o item individual
        ]);
    }

    /**
     * Exibe a página com todas as categorias de cursos.
     */
    public function categorias(): View
    {
        $categorias = Categoria::orderBy('nome')->get();
        
        return view('aluno.catalogo.index', [
            'titulo' => 'Categorias de Cursos',
            'descricao' => 'Encontre cursos agrupados por área de interesse.',
            'itens' => $categorias,
            'rotaItem' => 'aluno.categoria.show' // Rota para o item individual
        ]);
    }
}