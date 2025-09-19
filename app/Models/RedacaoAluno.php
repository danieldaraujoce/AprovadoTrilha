<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class RedacaoAluno extends Model {
    
    use HasFactory;
    
    protected $fillable = 
    [
        'aluno_id', 
        'redacao_tema_id', 
        'conteudo', 
        'status', 
        'versao'
    ];
    
    public function aluno(): BelongsTo 
    { 
        return $this->belongsTo(Aluno::class); 
    }
    
    public function tema(): BelongsTo 
    { 
        return $this->belongsTo(RedacaoTema::class, 'redacao_tema_id'); 
    }
    
    public function correcoes(): HasMany 
    { 
        return $this->hasMany(RedacaoCorrecao::class); 
    }
    
    public function ultimaCorrecao() 
    { 
        return $this->hasOne(RedacaoCorrecao::class)->latestOfMany(); 
    }
}