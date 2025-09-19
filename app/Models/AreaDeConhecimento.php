<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class AreaDeConhecimento extends Model
{
    use HasFactory;

    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'areas_de_conhecimento';

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'nome',
        'conteudo',
    ];

    /**
     * CORRIGIDO: Obtém os tópicos para a área de conhecimento.
     * A relação agora aponta para o model Topico.
     */
    public function topicos(): HasMany
    {
        return $this->hasMany(Topico::class, 'area_de_conhecimento_id');
    }
}