<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasManyThrough;

class Trilha extends Model
{
    use HasFactory;
    protected $table = 'trilhas';
    protected $fillable = ['nome', 'slug', 'descricao', 'ativo'];

    public function planos(): BelongsToMany
    {
        return $this->belongsToMany(Plano::class, 'plano_trilha');
    }

    public function areasDeConhecimento(): HasMany
    {
        return $this->hasMany(AreaDeConhecimento::class, 'conteudo', 'slug');
    }

    public function topicos(): HasManyThrough
    {
        return $this->hasManyThrough(
            Topico::class,
            AreaDeConhecimento::class,
            'conteudo',
            'area_de_conhecimento_id',
            'slug',
            'id'
        )
        // CORREÇÃO APLICADA AQUI:
        ->whereNull('topicos.plano_de_estudo_id')
        ->select('topicos.*');
    }
}