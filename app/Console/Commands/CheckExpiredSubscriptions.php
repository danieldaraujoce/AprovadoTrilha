<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Assinatura; // Importar o model Assinatura
use Carbon\Carbon; // Importar o Carbon

class CheckExpiredSubscriptions extends Command
{
    /**
     * O nome e a assinatura do comando no terminal.
     */
    protected $signature = 'subscriptions:check-expired';

    /**
     * A descrição do comando.
     */
    protected $description = 'Verifica e atualiza o status de assinaturas que expiraram';

    /**
     * Executa a lógica do comando.
     */
    public function handle()
    {
        $this->info('A verificar assinaturas expiradas...');

        // 1. Encontra todas as assinaturas que estão 'ativas' mas cuja data de fim já passou.
        $expiredSubscriptions = Assinatura::where('status', 'ativa')
                                          ->where('data_fim', '<', Carbon::now());

        // 2. Obtém a contagem para o relatório
        $count = $expiredSubscriptions->count();

        if ($count > 0) {
            // 3. Atualiza o status de todas as assinaturas encontradas para 'expirada'
            $expiredSubscriptions->update(['status' => 'expirada']);
            $this->info("{$count} assinatura(s) expirada(s) foram atualizadas com sucesso.");
        } else {
            $this->info('Nenhuma assinatura expirada encontrada.');
        }

        return 0;
    }
}