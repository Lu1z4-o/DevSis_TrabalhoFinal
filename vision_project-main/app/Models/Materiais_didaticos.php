<?php

namespace App\Models;

use Database\Factories\MateriaisDidaticosFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Materiais_didaticos extends Model
{
    /** @use HasFactory<MateriaisDidaticosFactory> */
    use HasFactory;

    protected $table = 'materiais_didaticos';

    protected $fillable = [
        'titulo',
        'autor',
        'edicao',
        'turma_id',
        'descricao',
        'arquivo_path',
        'link_digital',
    ];

    protected $casts = [
        'turma_id' => 'integer',
    ];

    /**
     * Turma à qual o material está vinculado.
     *
     * @return BelongsTo<Turmas, $this>
     */
    public function turma(): BelongsTo
    {
        return $this->belongsTo(Turmas::class, 'turma_id');
    }
}
