<?php

namespace App\Http\Controllers\Aluno;

use App\Http\Controllers\Controller;
use App\Models\Plano;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Support\Facades\Auth;

class PlanoController extends Controller
{
    /**
     * Exibe a página de planos para os alunos.
     */
    public function index(): View
    {
        // CORREÇÃO: Adicionado o with('trilhas') para carregar as trilhas associadas a cada plano.
        $planos = Plano::with('trilhas')->where('ativo', true)->orderBy('preco')->get();
        
        $aluno = Auth::user()->aluno;
        $assinaturaAtiva = $aluno ? $aluno->temAssinaturaAtiva() : false;

        return view('planos.index', compact('planos', 'assinaturaAtiva'));
    }
}