<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Categoria extends Model
{
    use HasFactory;

    protected $table = 'categorias';
    protected $fillable = ['nome', 'slug', 'descricao', 'categoria_pai_id'];

    /** Uma categoria PODE PERTENCER a uma categoria pai. */
    public function pai() { return $this->belongsTo(Categoria::class, 'categoria_pai_id'); }

    /** Uma categoria PODE TER muitas categorias filhas. */
    public function filhas() { return $this->hasMany(Categoria::class, 'categoria_pai_id'); }

    /** Uma categoria PODE TER muitos cursos. */
    public function cursos() { return $this->belongsToMany(Curso::class, 'categoria_curso'); }

     /**
     * Adiciona a relação com MasterTopico.
     */
    public function masterTopicos(): HasMany
    {
        return $this->hasMany(MasterTopico::class);
    }

    /**
     * Define a relação inversa: uma Categoria pertence a uma Trilha.
     */
    public function trilha(): BelongsTo
    {
        return $this->belongsTo(Trilha::class);
    }
}