<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Curso extends Model
{
    protected $table = 'cursos';
    protected $fillable = ['titulo', 'descricao', 'slug', 'thumbnail_url', 'publicado'];

    /** Um curso TEM MUITOS módulos. */
    public function modulos() { return $this->hasMany(Modulo::class)->orderBy('ordem'); }

    /** Um curso PODE PERTENCER a muitas categorias. */
    public function categorias() { return $this->belongsToMany(Categoria::class, 'categoria_curso'); }
}