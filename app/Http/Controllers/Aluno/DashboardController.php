<?php

namespace App\Http\Controllers\Aluno;

use App\Http\Controllers\Controller;
use App\Models\Trilha;
use App\Models\TransacaoToken;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index(): View|\Illuminate\Http\RedirectResponse
    {
        $aluno = Auth::user()->aluno()->with([
            'user',
            'planoDeEstudo.topicos',
            'historicos' => function ($query) {
                $query->with('topico')->latest('data_avaliacao')->take(3);
            },
            'assinaturas' => function ($query) {
                $query->where('status', 'ativa')
                      ->where('data_fim', '>', now())
                      ->with('plano.trilhas');
            }
        ])->first();

        if (!$aluno) {
            return redirect()->route('home');
        }
        
        if (!$aluno->trilha) {
            return redirect()->route('aluno.onboarding.create');
        }

        $planoDeEstudo = $aluno->planoDeEstudo;
        
        $statTopicosConcluidos = $planoDeEstudo ? $planoDeEstudo->topicos()->where('status', 'concluido')->count() : 0;
        $statTokensGanhos = TransacaoToken::where('aluno_id', $aluno->id)->where('tipo', 'ganho')->sum('quantidade');
        $statCursosIniciados = 0; // Placeholder
        
        $proximoTopico = null;
        if ($planoDeEstudo) {
            $trilhaPrincipalSlug = match($aluno->trilha) {
                'fundamentos', 'avanco', 'performance' => 'enem',
                default => $aluno->trilha,
            };
            $trilhaPrincipal = Trilha::where('slug', $trilhaPrincipalSlug)->first();

            if ($trilhaPrincipal) {
                // **INÍCIO DA CORREÇÃO**
                // 1. Pega os IDs dos tópicos do CATÁLOGO da trilha principal
                $topicosPaiIdsDaTrilha = $trilhaPrincipal->topicos()->pluck('id');

                // 2. Encontra o primeiro tópico PENDENTE no plano do aluno que corresponde aos tópicos da trilha
                $proximoTopico = $planoDeEstudo->topicos()
                    ->where('status', 'pendente')
                    ->whereIn('topico_pai_id', $topicosPaiIdsDaTrilha) // Usa a nova coluna de referência
                    ->orderBy('id', 'asc')
                    ->first();
                // **FIM DA CORREÇÃO**
            }
        }
        
        $conquistasRecentes = $aluno->historicos;
        
        $secoesDeConteudo = collect();
        $assinaturaAtiva = $aluno->assinaturas->first();

        if ($assinaturaAtiva && $assinaturaAtiva->plano) {
            $trilhasDoPlano = $assinaturaAtiva->plano->trilhas;

            $secoesDeConteudo = $trilhasDoPlano->map(function ($trilha) {
                $routeName = 'aluno.' . $trilha->slug . '.index';
                
                if ($trilha->slug === 'concursos' || $trilha->slug === 'cursos') {
                    $routeName = 'aluno.' . $trilha->slug . '.index';
                }

                return (object) [
                    'slug' => $trilha->slug,
                    'titulo' => $trilha->nome,
                    'descricao' => $trilha->descricao,
                    'rota' => Route::has($routeName) ? route($routeName) : '#'
                ];
            });
        }

        $progressData = (new \App\Services\ProgressoService())->calcularProgressoGeral($aluno);

        return view('aluno.dashboard', compact(
            'aluno', 'proximoTopico', 'conquistasRecentes',
            'secoesDeConteudo', 'progressData', 'statTopicosConcluidos',
            'statTokensGanhos', 'statCursosIniciados'
        ));
    }
}