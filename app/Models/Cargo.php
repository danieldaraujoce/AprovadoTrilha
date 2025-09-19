<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Cargo extends Model
{
    use HasFactory;
    protected $fillable = ['nome', 'descricao'];

    /**
     * Um Cargo POSSUI MUITAS Competências (matérias).
     */
    public function competencias(): HasMany
    {
        return $this->hasMany(Competencia::class);
    }
}