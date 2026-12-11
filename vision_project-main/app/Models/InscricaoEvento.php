<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class InscricaoEvento extends Model
{
    use HasFactory;

    protected $table = 'inscricoes_eventos';

    protected $fillable = [
        'evento_id',
        'nome_aluno',
        'email_aluno',
        'convidados_extras',
        'restricoes_alimentares',
        'confirmado',
    ];

    protected $casts = [
        'convidados_extras' => 'integer',
        'confirmado' => 'boolean',
    ];

    /**
     * Evento ao qual esta inscrição pertence.
     *
     * @return BelongsTo<Eventos, $this>
     */
    public function evento(): BelongsTo
    {
        return $this->belongsTo(Eventos::class, 'evento_id');
    }
}
