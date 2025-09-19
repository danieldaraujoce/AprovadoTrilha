<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class HistoricoDesempenho extends Model
{
    use HasFactory;

    // Define o nome da tabela manualmente para evitar problemas com pluralização
    protected $table = 'historico_de_desempenho';

    protected $fillable = [
        'aluno_id',
        'topico_id',
        'conteudo_gerado_id',
        'acertos',
        'total_questoes',
        'percentual_acerto',
        'respostas_json',
        'data_avaliacao',
    ];

    // Converte a coluna JSON para array automaticamente
    protected $casts = [
        'respostas_json' => 'array',
        'data_avaliacao' => 'datetime',
    ];

    // --- RELACIONAMENTOS ---

    // Um histórico PERTENCE A UM aluno.
    public function aluno()
    {
        return $this->belongsTo(Aluno::class);
    }

    // Um histórico PERTENCE A UM tópico.
    public function topico()
    {
        return $this->belongsTo(Topico::class);
    }

    // Um histórico PERTENCE A UM conteúdo gerado específico.
    public function conteudoGerado()
    {
        return $this->belongsTo(ConteudoGerado::class);
    }
}