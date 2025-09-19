<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Alternativa extends Model
{
    use HasFactory;

    protected $fillable = [
        'questao_id',
        'letra',
        'texto',
        'correta',
    ];

    /**
     * A questão a que esta alternativa pertence.
     */
    public function questao(): BelongsTo
    {
        return $this->belongsTo(Questao::class);
    }
}