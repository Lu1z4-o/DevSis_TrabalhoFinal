<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Aviso extends Model
{
    use HasFactory;

    protected $fillable = [
        'titulo',
        'conteudo',
        'tipo',
        'autor',
        'turma_id',
    ];

    protected $casts = [
        'turma_id' => 'integer',
    ];

    /**
     * Turma alvo do aviso (ou null para todos).
     *
     * @return BelongsTo<Turmas, $this>
     */
    public function turma(): BelongsTo
    {
        return $this->belongsTo(Turmas::class, 'turma_id');
    }
}
