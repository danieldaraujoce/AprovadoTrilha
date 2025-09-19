<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\PlanoDeEstudo;
use App\Models\Trilha;
use Illuminate\Support\Facades\DB;

class FixPlanoTrilhaId extends Command
{
    protected $signature = 'app:fix-plano-trilha-id';
    protected $description = 'Associa uma trilha padrão a planos de estudo que não possuem uma.';

    public function handle()
    {
        $this->info('Iniciando a correção dos planos de estudo...');

        // Pega a trilha do ENEM como padrão. Se não existir, falha com erro.
        $trilhaPadrao = Trilha::where('slug', 'enem')->first();

        if (!$trilhaPadrao) {
            $this->error('A trilha padrão "ENEM" não foi encontrada. Crie-a antes de rodar este comando.');
            return 1;
        }

        // Encontra todos os planos de estudo onde trilha_id é NULL
        $planosSemTrilha = PlanoDeEstudo::whereNull('trilha_id')->get();

        if ($planosSemTrilha->isEmpty()) {
            $this->info('Nenhum plano de estudo com trilha nula encontrado. Tudo certo!');
            return 0;
        }

        $this->info("Encontrados {$planosSemTrilha->count()} planos de estudo para corrigir.");

        // Usa uma transação para garantir que tudo ocorra corretamente
        DB::transaction(function () use ($planosSemTrilha, $trilhaPadrao) {
            foreach ($planosSemTrilha as $plano) {
                $plano->trilha_id = $trilhaPadrao->id;
                $plano->save();
                $this->line("Plano de Estudo ID {$plano->id} corrigido.");
            }
        });

        $this->info('Correção finalizada com sucesso!');
        return 0;
    }
}