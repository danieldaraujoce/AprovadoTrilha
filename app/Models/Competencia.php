<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Competencia extends Model
{
    use HasFactory;
    protected $table = 'competencias';

    // ATUALIZADO: para refletir a nova estrutura da tabela
    protected $fillable = [
        'cargo_id',
        'nome',
        'descricao',
    ];

    /**
     * Uma Competência (matéria) AGORA PERTENCE A UM Cargo.
     */
    public function cargo(): BelongsTo
    {
        return $this->belongsTo(Cargo::class);
    }

    // A relação com Tópicos permanece, pois uma competência terá vários tópicos
    public function topicos()
    {
        return $this->belongsToMany(Topico::class, 'topico_competencia');
    }
}