<?php

namespace App\Models;

use ArielMejiaDev\LarapexCharts\LarapexChart;
use ArielMejiaDev\LarapexCharts\PieChart;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Mensalidade extends Model
{
    use HasFactory;

    protected $fillable = [
        'aluno_nome',
        'aluno_cpf',
        'mes_referencia',
        'valor_original',
        'desconto',
        'valor_final',
        'status',
        'data_vencimento',
        'data_pagamento',
        'forma_pagamento',
        'pix_copia_cola',
        'codigo_barras',
        'desconto_motivo',
    ];

    protected $casts = [
        'valor_original' => 'decimal:2',
        'desconto' => 'decimal:2',
        'valor_final' => 'decimal:2',
        'data_vencimento' => 'date',
        'data_pagamento' => 'datetime',
    ];

    /**
     * Calcula a distribuição percentual das mensalidades por status (pago, pendente, atrasado).
     *
     * @return array{pago: float, pendente: float, atrasado: float, total: int}
     */
    public static function percentuaisPorStatus(): array
    {
        $qtdPago = self::where('status', 'pago')->count();
        $qtdPendente = self::where('status', 'pendente')->count();
        $qtdAtrasado = self::where('status', 'atrasado')->count();
        $total = $qtdPago + $qtdPendente + $qtdAtrasado;

        return [
            'pago' => $total > 0 ? round(($qtdPago / $total) * 100, 1) : 0.0,
            'pendente' => $total > 0 ? round(($qtdPendente / $total) * 100, 1) : 0.0,
            'atrasado' => $total > 0 ? round(($qtdAtrasado / $total) * 100, 1) : 0.0,
            'total' => $total,
        ];
    }

    public static function criarGraficoPercentualStatus(?array $percentuais = null): PieChart
    {
        $percentuais ??= self::percentuaisPorStatus();

        return (new LarapexChart)->pieChart()
            ->setTitle('Percentual de Mensalidades (%)')
            ->setHeight(256)
            ->setDataLabels(true)
            ->setLabels(['Pago (%)', 'Pendente (%)', 'Atrasado (%)'])
            ->setDataset([
                $percentuais['pago'],
                $percentuais['pendente'],
                $percentuais['atrasado'],
            ])
            ->setColors(['#059669', '#d97706', '#dc2626']);
    }
}
