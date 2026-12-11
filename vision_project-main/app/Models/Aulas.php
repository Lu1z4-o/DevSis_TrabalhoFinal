<?php

namespace App\Models;

use Database\Factories\AulasFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Aulas extends Model
{
    /** @use HasFactory<AulasFactory> */
    use HasFactory;

    protected $fillable = [
        'titulo',
        'turma_id',
        'professor_id',
        'professor_substituto_id',
        'sala',
        'descricao',
        'alteracao_conteudo',
        'data_hora',
        'horario_inicio',
        'horario_fim',
    ];

    protected $casts = [
        'data_hora' => 'datetime',
        'turma_id' => 'integer',
        'professor_id' => 'integer',
        'professor_substituto_id' => 'integer',
    ];

    /**
     * Turma da aula.
     *
     * @return BelongsTo<Turmas, $this>
     */
    public function turma(): BelongsTo
    {
        return $this->belongsTo(Turmas::class, 'turma_id');
    }

    /**
     * Professor titular.
     *
     * @return BelongsTo<Professor, $this>
     */
    public function professor(): BelongsTo
    {
        return $this->belongsTo(Professor::class, 'professor_id');
    }

    /**
     * Professor substituto.
     *
     * @return BelongsTo<Professor, $this>
     */
    public function professorSubstituto(): BelongsTo
    {
        return $this->belongsTo(Professor::class, 'professor_substituto_id');
    }
}
