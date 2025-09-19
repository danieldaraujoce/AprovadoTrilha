<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Simulado extends Model
{
    use HasFactory;

    protected $fillable = [
        'titulo',
        'descricao',
        'duracao_minutos',
        'ativo',
    ];

    /**
     * As questões que pertencem a este simulado.
     */
    public function questoes(): BelongsToMany
    {
        return $this->belongsToMany(Questao::class, 'simulado_questao');
    }

    /**
     * As tentativas dos alunos neste simulado.
     */
    public function tentativasAlunos(): HasMany
    {
        return $this->hasMany(SimuladoAluno::class);
    }
}