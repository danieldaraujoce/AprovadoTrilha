<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class FeedbackConteudo extends Model
{
    use HasFactory;

    protected $table = 'feedback_conteudo';

    protected $fillable = [
        'aluno_id',
        'conteudo_gerado_id',
        'nota',
        'comentario',
    ];

    public function aluno(): BelongsTo
    {
        return $this->belongsTo(Aluno::class);
    }

    public function conteudoGerado(): BelongsTo
    {
        return $this->belongsTo(ConteudoGerado::class);
    }
}