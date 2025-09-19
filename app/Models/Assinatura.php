<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Assinatura extends Model
{
    protected $table = 'assinaturas';
    protected $fillable = ['aluno_id', 'plano_id', 'data_inicio', 'data_fim', 'status', 'is_vitalicio', 'gateway_transacao_id'];

    public function aluno() { return $this->belongsTo(Aluno::class); }
    public function plano() { return $this->belongsTo(Plano::class); }
}