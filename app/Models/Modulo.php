<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Modulo extends Model
{
    use HasFactory;

    protected $table = 'modulos';

    protected $fillable = [
        'curso_id',
        'titulo',
        'ordem',
    ];

    // Um módulo PERTENCE A UM curso.
    public function curso()
    {
        return $this->belongsTo(Curso::class);
    }

    // Um módulo TEM MUITAS aulas.
    public function aulas()
    {
        return $this->hasMany(Aula::class)->orderBy('ordem');
    }
}