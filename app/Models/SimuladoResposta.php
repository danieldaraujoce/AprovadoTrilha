<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SimuladoResposta extends Model
{
    use HasFactory;

    protected $table = 'simulado_respostas';

    protected $fillable = [
        'simulado_aluno_id',
        'questao_id',
        'alternativa_id',
        'correta',
    ];

    public function simuladoAluno(): BelongsTo
    {
        return $this->belongsTo(SimuladoAluno::class);
    }

    public function questao(): BelongsTo
    {
        return $this->belongsTo(Questao::class);
    }

    public function alternativa(): BelongsTo
    {
        return $this->belongsTo(Alternativa::class);
    }
}