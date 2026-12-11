<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Despesa extends Model
{
    use HasFactory;

    protected $fillable = [
        'tipo',
        'descricao',
        'quantidade',
        'valor',
        'fornecedor',
        'data_registro',
        'observacoes',
    ];

    protected $casts = [
        'quantidade' => 'integer',
        'valor' => 'decimal:2',
        'data_registro' => 'date',
    ];
}
