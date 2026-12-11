<?php

namespace App\Models;

use Database\Factories\EventosFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Eventos extends Model
{
    /** @use HasFactory<EventosFactory> */
    use HasFactory;

    protected $fillable = [
        'titulo',
        'descricao',
        'inicio_em',
        'fim_em',
        'local',
        'imagem',
        'limite_participantes',
    ];

    protected $casts = [
        'inicio_em' => 'datetime',
        'fim_em' => 'datetime',
        'limite_participantes' => 'integer',
    ];

    /**
     * Inscrições registradas para este evento.
     *
     * @return HasMany<InscricaoEvento, $this>
     */
    public function inscricoes(): HasMany
    {
        return $this->hasMany(InscricaoEvento::class, 'evento_id');
    }

    /**
     * Vagas restantes para o evento.
     */
    public function getVagasRestantesAttribute(): int
    {
        $inscritos = $this->inscricoes()->count() + (int) $this->inscricoes()->sum('convidados_extras');

        return max(0, $this->limite_participantes - $inscritos);
    }
}
