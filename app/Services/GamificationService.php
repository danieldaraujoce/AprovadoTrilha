<?php

namespace App\Services;

use App\Models\Aluno;
use App\Models\Nivel;

class GamificationService
{
    /**
     * Verifica os tokens de um aluno e, se necessário,
     * atualiza o seu nível para o próximo patamar.
     */
    public function checkAndPromoteLevel(Aluno $aluno)
    {
        $nivelAtual = Nivel::where('nome', $aluno->nivel)->first();

        if (!$nivelAtual) {
            return;
        }

        $proximoNivel = Nivel::where('tokens_necessarios', '>', $nivelAtual->tokens_necessarios)
                           ->orderBy('tokens_necessarios', 'asc')
                           ->first();

        if (!$proximoNivel) {
            return;
        }

        if ($aluno->tokens >= $proximoNivel->tokens_necessarios) {
            $aluno->update(['nivel' => $proximoNivel->nome]);
        }
    }

    /**
     * Calcula os dados da barra de progresso do aluno.
     */
    public function getProgressData(Aluno $aluno): array
    {
        $nivelAtual = Nivel::where('nome', $aluno->nivel)->orderBy('tokens_necessarios', 'asc')->first();
        
        // Se o nível atual não for encontrado, retorna zero
        if (!$nivelAtual) {
            return ['percentagem' => 0, 'texto_progresso' => 'Nível não definido'];
        }

        // Encontra o próximo nível
        $proximoNivel = Nivel::where('tokens_necessarios', '>', $nivelAtual->tokens_necessarios)
                            ->orderBy('tokens_necessarios', 'asc')
                            ->first();

        // Se não houver próximo nível (nível máximo)
        if (!$proximoNivel) {
            return ['percentagem' => 100, 'texto_progresso' => 'Nível Máximo Atingido!'];
        }

        $tokensDoNivelAtual = $nivelAtual->tokens_necessarios;
        $tokensParaProximoNivel = $proximoNivel->tokens_necessarios;

        // Evita divisão por zero se os níveis tiverem os mesmos tokens
        if ($tokensDoNivelAtual >= $tokensParaProximoNivel) {
            return ['percentagem' => 100, 'texto_progresso' => 'Nível Máximo Atingido!'];
        }

        $totalTokensNoNivel = $tokensParaProximoNivel - $tokensDoNivelAtual;
        $tokensGanhosNoNivel = $aluno->tokens - $tokensDoNivelAtual;

        $percentagem = round(($tokensGanhosNoNivel / $totalTokensNoNivel) * 100);

        return [
            'percentagem' => max(0, min(100, $percentagem)), // Garante que a % fica entre 0 e 100
            'texto_progresso' => "{$aluno->tokens} / {$proximoNivel->tokens_necessarios} Tokens para o próximo nível"
        ];
    }
}