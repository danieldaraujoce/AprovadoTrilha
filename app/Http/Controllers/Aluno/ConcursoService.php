<?php

namespace App\Services\Aluno;

use App\Models\PlanoDeEstudo;
use App\Models\Concurso;
use App\Jobs\GerarConteudoConcursoJob;

class ConcursoService
{
    /**
     * Popula o plano de estudos de um aluno com os tópicos de um concurso específico.
     */
    public function iniciarPlanoDeEstudoPorConcurso(PlanoDeEstudo $planoDeEstudo, Concurso $concurso): void
    {
        // Busca todos os tópicos mestre associados a este concurso (o "edital").
        $masterTopicos = $concurso->topicos()->get();

        foreach ($masterTopicos as $masterTopico) {
            // Adiciona ou atualiza o tópico no plano do aluno, garantindo que não haja duplicatas
            $planoDeEstudo->topicos()->updateOrCreate(
                [
                    'master_topico_id' => $masterTopico->id,
                    'plano_de_estudo_id' => $planoDeEstudo->id,
                ],
                [
                    'nome' => $masterTopico->nome,
                    'area_conhecimento' => $masterTopico->areaDeConhecimento->nome ?? 'Indefinida',
                    'status' => 'pendente',
                    'nivel_dificuldade' => $masterTopico->nivel_dificuldade,
                ]
            );
        }

        // Despacha o Job específico para CONCURSOS
        if ($masterTopicos->isNotEmpty()) {
            GerarConteudoConcursoJob::dispatch($planoDeEstudo, $concurso);
        }
    }
}