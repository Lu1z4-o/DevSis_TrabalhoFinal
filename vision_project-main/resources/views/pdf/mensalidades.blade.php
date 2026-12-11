<!DOCTYPE html>
        <html lang="pt-BR">
        <head>
        <meta charset="utf-8">
        <title>Relatório de Mensalidades - Escola de Idiomas Vision</title>
        <style>
 body { font-family: DejaVu Sans, sans-serif; font-size: 11px; color: #1e293b; }
 .header { border-bottom: 2px solid #047857; padding-bottom: 10px; margin-bottom: 16px; }
 .header h1 { margin: 0; font-size: 18px; color: #065f46; }
 .header p { margin: 4px 0 0; font-size: 10px; color: #64748b; }
 .resumo { width: 100%; margin-bottom: 14px; border-collapse: collapse; }
 .resumo td { border: 1px solid #cbd5e1; padding: 8px; background: #f8fafc; width: 33.3%; }
 .resumo .label { font-size: 9px; text-transform: uppercase; color: #64748b; display: block; }
 .resumo .val { font-size: 14px; font-weight: bold; margin-top: 3px; }
 table.dados { width: 100%; border-collapse: collapse; margin-top: 10px; }
 table.dados th { background-color: #ecfdf5; color: #065f46; text-align: left; padding: 7px 8px; border: 1px solid #cbd5e1; font-size: 10px; text-transform: uppercase; }
 table.dados td { padding: 6px 8px; border: 1px solid #e2e8f0; }
 table.dados tr:nth-child(even) { background-color: #f8fafc; }
 .pago { color: #065f46; font-weight: bold; }
 .pendente { color: #b45309; font-weight: bold; }
 .atrasado { color: #b91c1c; font-weight: bold; }
 .footer { margin-top: 18px; font-size: 10px; color: #64748b; border-top: 1px solid #cbd5e1; padding-top: 8px; }
 </style>
        </head>
        <body>
        <div class="header">
        <h1>Escola de Idiomas Vision — Relatório Financeiro de Mensalidades</h1>
        <p>Gerado em {{ now()->format('d/m/Y H:i') }} &bull; Total de cobranças: {{ $mensalidades->count() }}</p>
        </div>
        <table class="resumo">
        <tr>
        <td>
        <span class="label">Total Recebido (Pago)</span>
        <div class="val" style="color:#065f46;">R$ {{ number_format($totais['recebido'], 2, ',', '.') }}</div>
        </td>
        <td>
        <span class="label">Total Pendente</span>
        <div class="val" style="color:#b45309;">R$ {{ number_format($totais['pendente'], 2, ',', '.') }}</div>
        </td>
        <td>
        <span class="label">Total em Atraso</span>
        <div class="val" style="color:#b91c1c;">R$ {{ number_format($totais['atrasado'], 2, ',', '.') }}</div>
        </td>
        </tr>
        </table>
        <table class="dados">
        <thead>
        <tr>
        <th>#</th>
        <th>Aluno</th>
        <th>CPF</th>
        <th>Mês Ref.</th>
        <th>Vencimento</th>
        <th>Original</th>
        <th>Desconto</th>
        <th>Valor Final</th>
        <th>Status</th>
        </tr>
        </thead>
        <tbody>
 @forelse ($mensalidades as $m)
 <tr>
        <td>{{ $m->id }}</td>
        <td>{{ $m->aluno_nome }}</td>
        <td>{{ $m->aluno_cpf }}</td>
        <td>{{ $m->mes_referencia }}</td>
        <td>{{ $m->data_vencimento ? $m->data_vencimento->format('d/m/Y') : '-' }}</td>
        <td>R$ {{ number_format($m->valor_original, 2, ',', '.') }}</td>
        <td>R$ {{ number_format($m->desconto, 2, ',', '.') }}</td>
        <td><strong>R$ {{ number_format($m->valor_final, 2, ',', '.') }}</strong></td>
        <td class="{{ $m->status }}">{{ ucfirst($m->status) }}</td>
        </tr>
 @empty
 <tr>
        <td colspan="9" style="text-align: center;">Nenhuma mensalidade encontrada.</td>
        </tr>
 @endforelse
 </tbody>
        </table>
        <div class="footer">
 Escola de Idiomas Vision Ltda &bull; Documento gerado automaticamente pelo módulo de Relatórios PDF (DomPDF).
 </div>
        </body>
        </html>

