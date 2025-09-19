<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Concurso extends Model
{
    use HasFactory;
    protected $fillable = ['titulo', 'orgao_id', 'banca_id', 'ano', 'edital_url', 'ativo'];

    public function orgao(): BelongsTo {
        return $this->belongsTo(Orgao::class);
    }

    public function banca(): BelongsTo {
        return $this->belongsTo(Banca::class);
    }

    // O "Edital" deste concurso
    public function topicos(): BelongsToMany {
        return $this->belongsToMany(MasterTopico::class, 'concurso_master_topico');
    }
}