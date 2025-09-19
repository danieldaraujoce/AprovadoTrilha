<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AnotacaoAluno extends Model
{
    use HasFactory;

    protected $table = 'anotacoes_aluno';

    protected $fillable = [
        'aluno_id',
        'topico_id',
        'conteudo',
    ];

    public function aluno(): BelongsTo
    {
        return $this->belongsTo(Aluno::class);
    }

    public function topico(): BelongsTo
    {
        return $this->belongsTo(Topico::class);
    }
}