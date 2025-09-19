<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PlanoDeEstudo extends Model
{
    protected $table = 'planos_de_estudo';

    protected $fillable = [
        'aluno_id',
        'titulo',
        'descricao',
        'status',
    ];

    /**
     * Um plano de estudos PERTENCE A UM aluno.
     */
    public function aluno()
    {
        return $this->belongsTo(Aluno::class);
    }

    /**
     * Um plano de estudos TEM MUITOS tópicos.
     */
    public function topicos()
    {
        return $this->hasMany(Topico::class);
    }
}