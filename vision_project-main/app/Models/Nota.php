<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Nota extends Model
{
    use HasFactory;

    protected $fillable = [
        'avaliacao_id',
        'aluno_id',
        'nota',
        'observacao',
    ];

    protected $casts = [
        'nota' => 'decimal:2',
        'avaliacao_id' => 'integer',
        'aluno_id' => 'integer',
    ];

    /**
     * Avaliação relacionada.
     *
     * @return BelongsTo<Avaliacao, $this>
     */
    public function avaliacao(): BelongsTo
    {
        return $this->belongsTo(Avaliacao::class, 'avaliacao_id');
    }

    /**
     * Aluno relacionado.
     *
     * @return BelongsTo<Aluno, $this>
     */
    public function aluno(): BelongsTo
    {
        return $this->belongsTo(Aluno::class, 'aluno_id');
    }
}
