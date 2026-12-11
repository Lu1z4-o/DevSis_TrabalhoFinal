<?php

namespace App\Models;

use Database\Factories\ProfessorFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Professor extends Model
{
    /** @use HasFactory<ProfessorFactory> */
    use HasFactory;

    protected $fillable = [
        'name',
        'cpf',
        'email',
        'telefone',
        'foto',
        'turma_id',
    ];

    protected $hidden = [
        'created_at',
        'updated_at',
    ]; // esconder campos específicos do seu Model quando ele é convertido para um formato de texto (Array ou JSON)//

    protected $casts = [
        'turma_id' => 'integer',
    ]; // alterar o formato de exibição do campo no Model//

    public function turma(): BelongsTo
    {
        return $this->belongsTo(Turmas::class, 'turma_id');
    }

    public function turmas(): BelongsToMany
    {
        return $this->belongsToMany(Turmas::class, 'professor_turma', 'professor_id', 'turma_id');
    }
}
