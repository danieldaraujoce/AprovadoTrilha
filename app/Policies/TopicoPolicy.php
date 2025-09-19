<?php

namespace App\Policies;

use App\Models\Topico;
use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;

class TopicoPolicy
{
    use HandlesAuthorization;

    /**
     * Determina se o utilizador pode visualizar o tópico.
     * Um aluno só pode ver um tópico se ele pertencer ao seu plano de estudos.
     */
    public function view(User $user, Topico $topico): bool
    {
        // Garante que o tópico pertence ao plano de estudos do aluno autenticado.
        return $user->aluno->id === $topico->planoDeEstudo->aluno_id;
    }

    /**
     * Determina se o utilizador pode atualizar (gerar conteúdo) para o tópico.
     * A lógica é a mesma que para visualizar.
     */
    public function update(User $user, Topico $topico): bool
    {
        // Garante que o tópico pertence ao plano de estudos do aluno autenticado.
        return $user->aluno->id === $topico->planoDeEstudo->aluno_id;
    }
    
    /**
     * Determina se o utilizador pode criar tópicos.
     */
    public function create(User $user): bool
    {
        // Alunos não podem criar tópicos, apenas administradores.
        return $user->role === 'admin';
    }

    /**
     * Determina se o utilizador pode excluir o tópico.
     */
    public function delete(User $user, Topico $topico): bool
    {
        // Alunos não podem excluir tópicos.
        return $user->role === 'admin';
    }
}