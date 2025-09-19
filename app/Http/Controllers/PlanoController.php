<?php

namespace App\Http\Controllers;

use App\Models\Plano;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PlanoController extends Controller
{
    /**
     * Exibe a página de planos para os alunos/visitantes.
     */
    public function index(): View
    {
        // Busca apenas os planos que estão marcados como 'ativos' no painel de administração
        // e ordena-os pelo preço, do mais barato para o mais caro.
        $planos = Plano::where('ativo', true)->orderBy('preco')->get();

        return view('planos.index', compact('planos'));
    }
}