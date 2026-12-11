<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Aluno extends Model
{
    use HasFactory;

    protected $fillable = [
        'identificador_unico',
        'nome',
        'cpf',
        'data_nascimento',
        'telefone',
        'endereco',
        'categoria',
        'cargo_funcao',
        'escala_trabalho',
        'horario_entrada',
        'horario_saida',
        'turma_id',
        'status_matricula',
        'data_cancelamento',
        'motivo_cancelamento',
        'nome_responsavel',
        'telefone_responsavel',
        'email_responsavel',
        'parentesco_responsavel',
        'ultimo_acesso_em',
        'anonimizado',
    ];

    protected $casts = [
        'data_nascimento' => 'date',
        'data_cancelamento' => 'date',
        'ultimo_acesso_em' => 'datetime',
        'anonimizado' => 'boolean',
        'turma_id' => 'integer',
    ];

    /**
     * Turma em que o aluno está matriculado.
     *
     * @return BelongsTo<Turmas, $this>
     */
    public function turma(): BelongsTo
    {
        return $this->belongsTo(Turmas::class, 'turma_id');
    }

    /**
     * Notas do aluno.
     *
     * @return HasMany<Nota, $this>
     */
    public function notas(): HasMany
    {
        return $this->hasMany(Nota::class, 'aluno_id');
    }

    /**
     * Registros de frequência do aluno.
     *
     * @return HasMany<Frequencia, $this>
     */
    public function frequencias(): HasMany
    {
        return $this->hasMany(Frequencia::class, 'aluno_id');
    }

    /**
     * Calcula o percentual de presença.
     */
    public function getPorcentagemFrequenciaAttribute(): float
    {
        $total = $this->frequencias()->count();
        if ($total === 0) {
            return 100.0;
        }

        $presencas = $this->frequencias()->whereIn('status', ['presente', 'justificada'])->count();

        return round(($presencas / $total) * 100, 1);
    }
}
