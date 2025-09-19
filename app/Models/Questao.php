<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Questao extends Model
{
    use HasFactory;

    protected $fillable = [
        'area_de_conhecimento_id',
        'competencia_enem',
        'enunciado',
        'ano',
        'banca',
    ];

    /**
     * A área de conhecimento a que esta questão pertence.
     */
    public function areaDeConhecimento(): BelongsTo
    {
        return $this->belongsTo(AreaDeConhecimento::class);
    }

    /**
     * As alternativas para esta questão.
     */
    public function alternativas(): HasMany
    {
        return $this->hasMany(Alternativa::class);
    }
}