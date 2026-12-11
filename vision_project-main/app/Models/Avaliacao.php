<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Avaliacao extends Model
{
    use HasFactory;

    protected $table = 'avaliacoes';

    protected $fillable = [
        'titulo',
        'tipo',
        'turma_id',
        'criterios_correcao',
        'data_aplicacao',
        'peso',
        'banco_questoes',
        'gabarito',
        'prazo_final',
    ];

    protected $casts = [
        'data_aplicacao' => 'date',
        'prazo_final' => 'datetime',
        'peso' => 'decimal:2',
        'turma_id' => 'integer',
    ];

    /**
     * Turma da avaliação.
     *
     * @return BelongsTo<Turmas, $this>
     */
    public function turma(): BelongsTo
    {
        return $this->belongsTo(Turmas::class, 'turma_id');
    }

    /**
     * Notas lançadas para esta avaliação.
     *
     * @return HasMany<Nota, $this>
     */
    public function notas(): HasMany
    {
        return $this->hasMany(Nota::class, 'avaliacao_id');
    }
}
