<?php

namespace App\Jobs;

use App\Models\PlanoDeEstudo;
use App\Models\Trilha;
use App\Services\InteligenciaArtificialService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;

class GerarConteudoTrilhaJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    protected $planoDeEstudo;
    protected $trilha;

    /**
     * CORREÇÃO: O construtor agora aceita a Trilha.
     */
    public function __construct(PlanoDeEstudo $planoDeEstudo, Trilha $trilha)
    {
        $this->planoDeEstudo = $planoDeEstudo;
        $this->trilha = $trilha;
    }

    /**
     * Execute the job.
     */
    public function handle(InteligenciaArtificialService $iaService): void
    {
        $aluno = $this->planoDeEstudo->aluno;
        
        // CORREÇÃO: Busca os tópicos do plano e já carrega o relacionamento com o mestre
        $topicosDoPlano = $this->planoDeEstudo->topicos()->with('masterTopico.areaDeConhecimento')->get();

        foreach ($topicosDoPlano as $topicoPlano) {
            
            // Pega a referência ao MasterTopico
            $masterTopico = $topicoPlano->masterTopico;

            // Pula se não houver tópico mestre associado ou se o conteúdo já foi gerado
            if (!$masterTopico || $topicoPlano->conteudosGerados()->exists()) {
                continue;
            }

            // Passa o MasterTopico e a Trilha para o serviço de IA
            $conteudoGeradoArray = $iaService->gerarConteudoParaTopico($masterTopico, $aluno, $this->trilha);

            if ($conteudoGeradoArray) {
                $topicoPlano->conteudosGerados()->create([
                    'tipo' => 'resumo_exercicios',
                    'conteudo' => $conteudoGeradoArray,
                    'ia_model' => 'gemini-2.0-flash',
                ]);
            } else {
                Log::warning("Falha ao gerar conteúdo para o tópico ID: {$topicoPlano->id} no job.");
            }
            
            sleep(20); 
        }
    }
}