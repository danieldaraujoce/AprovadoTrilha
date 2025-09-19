<?php

namespace App\Services;

use App\Models\Aluno;

class ProgressoService
{
    /**
     * Calculates the overall progress of a student's main study plan.
     *
     * @param Aluno $aluno
     * @return array
     */
    public function calcularProgressoGeral(Aluno $aluno): array
    {
        $planoDeEstudo = $aluno->planoDeEstudo;

        if (!$planoDeEstudo) {
            return [
                'percentagem' => 0,
                'texto_progresso' => '0/0 Tópicos'
            ];
        }

        $totalTopicos = $planoDeEstudo->topicos()->count();
        $topicosConcluidos = $planoDeEstudo->topicos()->where('status', 'concluido')->count();

        $percentagem = ($totalTopicos > 0) ? round(($topicosConcluidos / $totalTopicos) * 100) : 0;

        return [
            'percentagem' => $percentagem,
            'texto_progresso' => "{$topicosConcluidos}/{$totalTopicos} Tópicos"
        ];
    }
}