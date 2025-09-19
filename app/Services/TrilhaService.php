<?php

namespace App\Services;

use App\Models\PlanoDeEstudo;
use App\Models\Trilha;
use App\Models\Topico;
use App\Models\Concurso;
use App\Jobs\GerarConteudoTrilhaJob;

class TrilhaService
{
    /**
     * Popula o plano de estudos de um aluno com os tópicos de uma trilha
     * buscando os dados do banco de dados.
     * @param PlanoDeEstudo $planoDeEstudo O plano de estudos do aluno.
     * @param Trilha $trilha A trilha específica (ENEM, OBMEP, etc.) a ser populada.
     */
    public function popularPlanoDeEstudo(PlanoDeEstudo $planoDeEstudo, Trilha $trilha): void
    {
        // Busca todos os tópicos mestre associados a esta trilha específica.
        $topicosDoCatalogo = $trilha->topicos()->get();

        $topicosParaInserir = [];
        foreach ($topicosDoCatalogo as $topicoMestre) {
            $topicosParaInserir[] = [
                'plano_de_estudo_id' => $planoDeEstudo->id,
                'nome' => $topicoMestre->nome,
                'area_de_conhecimento_id' => $topicoMestre->area_de_conhecimento_id,
                'status' => 'pendente',
                'nivel_dificuldade' => $topicoMestre->nivel_dificuldade,
                'prompt_personalizado' => $topicoMestre->prompt_personalizado,
                'topico_pai_id' => $topicoMestre->id, 
                'created_at' => now(),
                'updated_at' => now(),
            ];
        }

        if (!empty($topicosParaInserir)) {
            $planoDeEstudo->topicos()->insert($topicosParaInserir);
        }
    }

    /**
     * NOVO MÉTODO: Popula o plano de estudos de um aluno com os tópicos de um CONCURSO.
     */
    public function popularPlanoDeEstudoComConcurso(PlanoDeEstudo $planoDeEstudo, Concurso $concurso): void
    {
        // Busca todos os tópicos mestre associados a este concurso (o "edital").
        $masterTopicos = $concurso->topicos()->get();

        // Pega a trilha "genérica" de concursos para passar ao Job
        $trilhaConcurso = Trilha::where('slug', 'concurso')->first();

        foreach ($masterTopicos as $masterTopico) {
            // Adiciona ou atualiza o tópico no plano do aluno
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
                    'prompt_personalizado' => $masterTopico->prompt_personalizado,
                ]
            );
        }

        // Despacha o Job para a fila, passando a trilha genérica "Concurso"
        // A IA usará o nome da trilha para dar contexto ao conteúdo.
        if ($masterTopicos->isNotEmpty() && $trilhaConcurso) {
            GerarConteudoTrilhaJob::dispatch($planoDeEstudo, $trilhaConcurso);
        }
    }
}