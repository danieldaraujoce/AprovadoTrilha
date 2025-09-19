<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProgressoAula extends Model
{
    use HasFactory;

    protected $table = 'progresso_aulas';

    protected $fillable = [
        'aluno_id',
        'aula_id',
        'concluido',
    ];

    // Desativa o 'created_at' para esta tabela, pois só temos 'updated_at'
    const CREATED_AT = null;

    // Um registro de progresso PERTENCE A UM aluno.
    public function aluno()
    {
        return $this->belongsTo(Aluno::class);
    }

    // Um registro de progresso PERTENCE A UMA aula.
    public function aula()
    {
        return $this->belongsTo(Aula::class);
    }
}