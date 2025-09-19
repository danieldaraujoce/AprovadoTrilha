<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TransacaoToken extends Model
{
    protected $table = 'transacoes_tokens';
    public $timestamps = false; // Desativa updated_at
    const UPDATED_AT = null;

    protected $fillable = ['aluno_id', 'tipo', 'quantidade', 'descricao'];

    protected $casts = [ 'created_at' => 'datetime' ];

    public function aluno() { return $this->belongsTo(Aluno::class); }
}