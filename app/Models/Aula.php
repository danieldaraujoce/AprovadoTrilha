<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Aula extends Model
{
    use HasFactory;

    protected $table = 'aulas';

    protected $fillable = [
        'modulo_id',
        'titulo',
        'descricao',
        'video_url',
        'duracao_em_segundos',
        'ordem',
    ];

    // Uma aula PERTENCE A UM módulo.
    public function modulo()
    {
        return $this->belongsTo(Modulo::class);
    }
}