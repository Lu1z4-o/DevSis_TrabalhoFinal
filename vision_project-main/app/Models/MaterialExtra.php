<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class MaterialExtra extends Model
{
    use HasFactory;

    protected $table = 'material_extras';

    protected $fillable = [
        'titulo',
        'autor',
        'idioma',
        'descricao',
        'link_digital',
        'imagem',
    ];

    /**
     * Turmas às quais o material extra está vinculado.
     *
     * @return BelongsToMany<Turmas, $this>
     */
    public function turmas(): BelongsToMany
    {
        return $this->belongsToMany(Turmas::class, 'material_extra_turma', 'material_extra_id', 'turma_id');
    }
}
