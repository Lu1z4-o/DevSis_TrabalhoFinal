<?php

namespace App\Models;

use Database\Factories\TurmasFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Turmas extends Model
{
    /** @use HasFactory<TurmasFactory> */
    use HasFactory;

    protected $fillable = [
        'nome',
        'ano_letivo',
        'turno',
        'sala',
    ];

    /**
     * Material didático específico vinculado à turma.
     *
     * @return HasOne<Materiais_didaticos, $this>
     */
    public function material(): HasOne
    {
        return $this->hasOne(Materiais_didaticos::class, 'turma_id');
    }

    /**
     * Professores vinculados a esta turma.
     *
     * @return HasMany<Professor, $this>
     */
    public function professores(): HasMany
    {
        return $this->hasMany(Professor::class, 'turma_id');
    }

    public function professoresAlocados(): BelongsToMany
    {
        return $this->belongsToMany(Professor::class, 'professor_turma', 'turma_id', 'professor_id');
    }

    /**
     * Alunos matriculados nesta turma.
     *
     * @return HasMany<Aluno, $this>
     */
    public function alunos(): HasMany
    {
        return $this->hasMany(Aluno::class, 'turma_id');
    }

    /**
     * Aulas vinculadas a esta turma.
     *
     * @return HasMany<Aulas, $this>
     */
    public function aulas(): HasMany
    {
        return $this->hasMany(Aulas::class, 'turma_id');
    }

    /**
     * Materiais extras vinculados a esta turma.
     *
     * @return BelongsToMany<MaterialExtra, $this>
     */
    public function materiaisExtras(): BelongsToMany
    {
        return $this->belongsToMany(MaterialExtra::class, 'material_extra_turma', 'turma_id', 'material_extra_id');
    }

    /**
     * Avaliações da turma.
     *
     * @return HasMany<Avaliacao, $this>
     */
    public function avaliacoes(): HasMany
    {
        return $this->hasMany(Avaliacao::class, 'turma_id');
    }
}
