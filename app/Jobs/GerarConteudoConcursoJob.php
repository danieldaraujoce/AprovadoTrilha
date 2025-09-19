<?php

namespace App\Jobs;

use App\Models\PlanoDeEstudo;
use App\Models\Concurso;
use App\Models\Topico;
use App\Services\InteligenciaArtificialService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;

class GerarConteudoConcursoJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    protected $planoDeEstudo;
    protected $concurso;

    /**
     * Create a new job instance.
     */
    public function __construct(PlanoDeEstudo $planoDeEstudo, Concurso $concurso)
    {
        $this->planoDeEstudo = $planoDeEstudo;
        $this->concurso = $concurso;
    }

    /**
     * Execute the job.
     */
    public function handle(InteligenciaArtificialService $iaService): void
    {
        $aluno = $this->planoDeEstudo->aluno;
        $topicosPaiDoConcursoIds = $this->concurso->topicos()->pluck('id');
        
         $topicosDoPlano = $this->planoDeEstudo->topicos()
            ->whereIn('topico_pai_id', $topicosPaiDoConcursoIds)
            ->with('pai.areaDeConhecimento')
            ->get();

        foreach ($topicosDoPlano as $topicoPlano) {
            $topicoPai = $topicoPlano->pai;

            if (!$topicoPai || $topicoPlano->conteudosGerados()->exists()) {
                continue;
            }

            $conteudoGeradoArray = $iaService->gerarConteudoParaConcurso($topicoPai, $aluno, $this->concurso);

            if ($conteudoGeradoArray) {
                $topicoPlano->conteudosGerados()->create([
                    'tipo' => 'resumo_exercicios',
                    'conteudo' => json_encode($conteudoGeradoArray),
                    'ia_model' => 'gemini-1.5-flash',
                ]);
            } else {
                Log::warning("Falha ao gerar conteúdo de CONCURSO para o tópico ID: {$topicoPlano->id}");
            }
            
            sleep(20);
        }
    }
}