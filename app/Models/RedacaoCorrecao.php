<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class RedacaoCorrecao extends Model {
    
    use HasFactory;

    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'redacao_correcoes'; 

    protected $fillable = 
    [
        'redacao_aluno_id', 
        'nota_c1', 'nota_c2', 
        'nota_c3', 'nota_c4', 
        'nota_c5', 'nota_final', 
        'feedback_geral', 
        'feedback_competencias'];
    
    protected $casts = 
    [
        'feedback_competencias' => 'array'
    ];
    
    public function redacaoAluno(): BelongsTo 
    { 
        return $this->belongsTo(RedacaoAluno::class); 
    }
}