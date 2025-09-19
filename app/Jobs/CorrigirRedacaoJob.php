<?php

namespace App\Jobs;

use App\Models\RedacaoAluno;
use App\Services\InteligenciaArtificialService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class CorrigirRedacaoJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;
    
    public function __construct(public RedacaoAluno $redacao) 
    {

    
    }

    public function handle(InteligenciaArtificialService $iaService): void
    {
        $this->redacao->update(['status' => 'corrigindo']);
        $correcaoArray = $iaService->corrigirRedacao($this->redacao);

        if ($correcaoArray) {
            $this->redacao->correcoes()->create([
                'nota_c1' => $correcaoArray['notas']['c1'],
                'nota_c2' => $correcaoArray['notas']['c2'],
                'nota_c3' => $correcaoArray['notas']['c3'],
                'nota_c4' => $correcaoArray['notas']['c4'],
                'nota_c5' => $correcaoArray['notas']['c5'],
                'nota_final' => array_sum($correcaoArray['notas']),
                'feedback_geral' => $correcaoArray['feedback_geral'],
                'feedback_competencias' => $correcaoArray['feedback_competencias'],
            ]);
            $this->redacao->update(['status' => 'corrigida']);
        } else {
            $this->redacao->update(['status' => 'falha']);
        }
    }
}