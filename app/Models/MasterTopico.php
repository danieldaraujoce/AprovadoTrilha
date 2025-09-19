<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Cviebrock\EloquentSluggable\Sluggable;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Support\Str;

class MasterTopico extends Model
{
    use HasFactory;

    protected $fillable = [
        'nome',
        'slug',
        'area_de_conhecimento_id',
        'descricao',
        'nivel_dificuldade',
        'prompt_personalizado',
    ];

    /**
     * Define a relação com AreaDeConhecimento.
     */
    public function areaDeConhecimento(): BelongsTo
    {
        return $this->belongsTo(AreaDeConhecimento::class);
    }

    /**
     * ADICIONADO: Define a relação: um Tópico Mestre PODE PERTENCER A MUITAS Trilhas.
     */
    public function trilhas(): BelongsToMany
    {
        return $this->belongsToMany(Trilha::class, 'trilha_master_topico');
    }

     /**
     * Boot the model.
     */
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($topico) {
            $topico->slug = Str::slug($topico->nome);
        });

        static::updating(function ($topico) {
            $topico->slug = Str::slug($topico->nome);
        });
    }

    /**
     * Retorna a configuração do sluggable.
     *
     * @return array
     */
    public function sluggable(): array
    {
        return [
            'slug' => [
                'source' => 'nome'
            ]
        ];
    }

}