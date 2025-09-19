<?php

namespace App\Jobs;

use App\Models\ConteudoGerado;
use App\Models\Trilha;
use App\Services\InteligenciaArtificialService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;

class GerarConteudoTopicoJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    /**
     * O construtor agora espera receber o objeto ConteudoGerado.
     */
    public function __construct(public ConteudoGerado $conteudo, public Trilha $trilha)
    {
    }

    /**
     * Executa o job.
     */
    public function handle(InteligenciaArtificialService $iaService): void
    {
        try {
            $topicoDoAluno = $this->conteudo->topico;

            // Verificação de segurança para garantir que o tópico associado existe.
            if (!$topicoDoAluno) {
                Log::error("Job falhou: O Tópico associado ao ConteudoGerado ID {$this->conteudo->id} não foi encontrado.");
                $this->conteudo->update(['status' => 'falha']);
                return;
            }

            $aluno = $topicoDoAluno->planoDeEstudo->aluno;
            $topicoPai = $topicoDoAluno->pai;

            if (!$topicoPai) {
                Log::error("Job falhou: Tópico Pai não encontrado para o Tópico do Aluno ID {$topicoDoAluno->id}");
                $this->conteudo->update(['status' => 'falha']);
                return;
            }

            $conteudoGeradoArray = $iaService->gerarConteudoParaTrilha($topicoPai, $aluno, $this->trilha);

            if ($conteudoGeradoArray) {
                $this->conteudo->update([
                    'conteudo' => $conteudoGeradoArray,
                    'ia_model' => 'gemini-1.5-flash',
                    'status' => 'concluido',
                ]);
            } else {
                Log::warning("Falha ao gerar conteúdo (retorno nulo da IA) para o tópico ID: {$topicoDoAluno->id}");
                $this->conteudo->update(['status' => 'falha']);
            }
        } catch (\Exception $e) {
            Log::error("Exceção no GerarConteudoTopicoJob para ConteudoGerado ID {$this->conteudo->id}: " . $e->getMessage());
            // Garante que o status seja atualizado mesmo em caso de exceção inesperada.
            if (isset($this->conteudo)) {
                $this->conteudo->update(['status' => 'falha']);
            }
        }
    }
}