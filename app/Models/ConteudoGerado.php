<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ConteudoGerado extends Model
{
    use HasFactory;

    protected $table = 'conteudos_gerados';

    protected $fillable = [
        'topico_id',
        'tipo',
        'conteudo',
        'ia_model',
        'status',
    ];

    // Converte a coluna 'conteudo' de JSON para array/objeto PHP automaticamente
    protected $casts = [
        'conteudo' => 'array',
    ];

    // Um conteúdo gerado PERTENCE A UM tópico.
    public function topico()
    {
        return $this->belongsTo(Topico::class);
    }
}