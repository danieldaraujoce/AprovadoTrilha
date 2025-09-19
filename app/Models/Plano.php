<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

    class Plano extends Model
    {
        use HasFactory;

    protected $table = 'planos';

    protected $fillable = [
        'nome', 
        'preco', 
        'duracao_em_dias', 
        'descricao', 
        'ativo'
    ];

/**
     * Um Plano pode ter muitas Trilhas.
     */
    public function trilhas(): BelongsToMany
    {
        return $this->belongsToMany(Trilha::class, 'plano_trilha');
    }

}