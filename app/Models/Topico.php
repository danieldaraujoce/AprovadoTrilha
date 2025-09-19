<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Topico extends Model
{
    protected $table = 'topicos';

    protected $fillable = [
        'plano_de_estudo_id',
        'topico_pai_id',
        'nome',
        'area_de_conhecimento_id', 
        'status',
        'nivel_dificuldade',
        'prompt_personalizado',
    ];

    public function planoDeEstudo(): BelongsTo
    {
        return $this->belongsTo(PlanoDeEstudo::class);
    }

    public function areaDeConhecimento(): BelongsTo
    {
        return $this->belongsTo(AreaDeConhecimento::class, 'area_de_conhecimento_id');
    }

    public function conteudosGerados(): HasMany
    {
        return $this->hasMany(ConteudoGerado::class);
    }

    public function competencias(): BelongsToMany
    {
        return $this->belongsToMany(Competencia::class, 'topico_competencia');
    }

    public function preRequisitos(): BelongsToMany
    {
        return $this->belongsToMany(Topico::class, 'dependencias_topicos', 'topico_id', 'pre_requisito_id');
    }

    public function desbloqueiaTopicos(): BelongsToMany
    {
        return $this->belongsToMany(Topico::class, 'dependencias_topicos', 'pre_requisito_id', 'topico_id');
    }

    public function anotacoes(): HasMany
    {
        return $this->hasMany(AnotacaoAluno::class);
    }

    public function pai(): BelongsTo
    {
        return $this->belongsTo(Topico::class, 'topico_pai_id');
    }
    
}