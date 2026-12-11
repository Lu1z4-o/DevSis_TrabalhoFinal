<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Frequencia extends Model
{
    use HasFactory;

    protected $fillable = [
        'turma_id',
        'aluno_id',
        'data_aula',
        'status',
        'disciplina',
    ];

    protected $casts = [
        'data_aula' => 'date',
        'turma_id' => 'integer',
        'aluno_id' => 'integer',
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
     * Aluno.
     *
     * @return BelongsTo<Aluno, $this>
     */
    public function aluno(): BelongsTo
    {
        return $this->belongsTo(Aluno::class, 'aluno_id');
    }
}
