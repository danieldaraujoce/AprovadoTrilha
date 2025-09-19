<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Aluno extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'trilha',
        'nivel_id',
        'tokens',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function planoDeEstudo(): HasOne
    {
        return $this->hasOne(PlanoDeEstudo::class);
    }

    public function historicos(): HasMany
    {
        return $this->hasMany(HistoricoDesempenho::class);
    }
    
    /**
     * Define the relationship with subscriptions.
     */
    public function assinaturas(): HasMany
    {
        return $this->hasMany(Assinatura::class);
    }

    /**
     * ADICIONADO: Um Aluno PODE TER MUITOS Feedbacks.
     */
    public function feedbacks(): HasMany
    {
        return $this->hasMany(FeedbackConteudo::class);
    }

    /**
     * Checks if the student has any active subscription.
     */
    public function temAssinaturaAtiva(): bool
    {
        return $this->assinaturas()
                    ->where('status', 'ativa')
                    ->where('data_fim', '>', now())
                    ->exists();
    }

    /**
     * Um aluno pode se inscrever em muitos cursos.
     */
    public function cursos(): BelongsToMany
    {
        return $this->belongsToMany(Curso::class, 'aluno_curso');
    }

    /**
     * Um aluno tem o progresso de muitas aulas.
     */
    public function progressoAulas(): HasMany
    {
        return $this->hasMany(ProgressoAula::class);
    }
}