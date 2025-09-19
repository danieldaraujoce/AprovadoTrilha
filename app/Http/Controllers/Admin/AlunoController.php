<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Plano;
use App\Models\Curso;
use App\Models\Assinatura;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class AlunoController extends Controller
{
    /**
     * Exibe uma lista paginada e pesquisável de alunos.
     */
    public function index(Request $request): View
    {
        $search = $request->input('search');
        $query = User::where('role', 'aluno')->with('aluno.assinaturas');

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('first_name', 'like', "%{$search}%")
                  ->orWhere('last_name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%");
            });
        }
        $alunos = $query->latest()->paginate(15)->withQueryString();
        return view('admin.alunos.index', compact('alunos', 'search'));
    }

    /**
     * Exibe a página de detalhes de um aluno específico.
     */
    public function show(User $user): View
    {
        // Carrega todos os relacionamentos necessários para a página de detalhes
        $user->load([
            'aluno.assinaturas.plano', 
            'aluno.planoDeEstudo.topicos',
            'aluno.cursos.modulos.aulas',
            'aluno.progressoAulas'
        ]);

        // A linha que faltava: buscar a lista de todos os cursos
        $cursos = Curso::where('publicado', true)->orderBy('titulo')->get();

        return view('admin.alunos.show', ['aluno' => $user, 'cursos' => $cursos]);
    }

    /**
     * Mostra o formulário para editar um aluno.
     */
    public function edit(User $user): View
    {
        $planos = Plano::where('ativo', true)->orderBy('nome')->get();
        $cursos = Curso::where('publicado', true)->orderBy('titulo')->get();
        $user->load('aluno.assinaturas', 'aluno.cursos');

        return view('admin.alunos.edit', [
            'aluno' => $user,
            'planos' => $planos,
            'cursos' => $cursos,
        ]);
    }

    /**
     * Atualiza os dados do aluno e gerencia sua assinatura.
     */
    public function update(Request $request, User $user): RedirectResponse
    {
        $validatedUserData = $request->validate([
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:users,email,' . $user->id,
            'celular' => 'nullable|string|max:20',
        ]);

        $validatedSubscriptionData = $request->validate([
            'plano_id' => 'nullable|exists:planos,id',
            'revogar_assinatura' => 'nullable|boolean',
        ]);

        $validatedCourseData = $request->validate([
            'cursos' => 'nullable|array',
            'cursos.*' => 'exists:cursos,id',
        ]);

        DB::transaction(function () use ($validatedUserData, $validatedSubscriptionData, $validatedCourseData, $user) {
            $user->update($validatedUserData);
            $assinaturaAtual = $user->aluno->assinaturas()->first();

            if (isset($validatedSubscriptionData['revogar_assinatura']) && $validatedSubscriptionData['revogar_assinatura']) {
                if ($assinaturaAtual) {
                    $assinaturaAtual->update(['status' => 'cancelada', 'data_fim' => Carbon::now()]);
                }
            } 
            elseif (isset($validatedSubscriptionData['plano_id'])) {
                $plano = Plano::find($validatedSubscriptionData['plano_id']);
                if ($assinaturaAtual) {
                    $assinaturaAtual->update(['status' => 'inativa']);
                }
                Assinatura::create([
                    'aluno_id' => $user->aluno->id,
                    'plano_id' => $plano->id,
                    'status' => 'ativa',
                    'data_inicio' => Carbon::now(),
                    'data_fim' => Carbon::now()->addMonths($plano->duracao_meses),
                ]);
            }
            $user->aluno->cursos()->sync($validatedCourseData['cursos'] ?? []);
        });

        return redirect()->route('admin.alunos.show', $user->id)->with('success', 'Aluno atualizado com sucesso!');
    }
}