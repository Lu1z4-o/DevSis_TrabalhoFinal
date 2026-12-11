<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="utf-8">
    <title>{{ $title }} - Escola de Idiomas Vision</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 11px; color: #1e293b; }
        .header { border-bottom: 2px solid #047857; padding-bottom: 10px; margin-bottom: 16px; }
        .header h1 { margin: 0; font-size: 17px; color: #065f46; }
        .header p { margin: 4px 0 0; font-size: 10px; color: #64748b; }
        .boletim-box { border: 1px solid #cbd5e1; border-radius: 4px; padding: 12px; margin-bottom: 18px; page-break-inside: avoid; }
        .aluno-info { width: 100%; border-collapse: collapse; margin-bottom: 10px; }
        .aluno-info td { border: 1px solid #cbd5e1; padding: 6px 8px; background: #f8fafc; font-size: 10px; }
        .aluno-info .label { font-size: 9px; text-transform: uppercase; color: #64748b; display: block; }
        .aluno-info .val { font-size: 12px; font-weight: bold; color: #0f172a; margin-top: 2px; }
        h2 { font-size: 12px; color: #065f46; margin: 10px 0 6px; text-transform: uppercase; }
        table.dados { width: 100%; border-collapse: collapse; margin-top: 4px; }
        table.dados th { background-color: #ecfdf5; color: #065f46; text-align: left; padding: 6px 8px; border: 1px solid #cbd5e1; font-size: 9px; text-transform: uppercase; }
        table.dados td { padding: 5px 8px; border: 1px solid #e2e8f0; font-size: 10px; }
        table.dados tr:nth-child(even) { background-color: #f8fafc; }
        .nota-ok { color: #065f46; font-weight: bold; }
        .nota-baixa { color: #b91c1c; font-weight: bold; }
        .presente { color: #065f46; font-weight: bold; }
        .falta { color: #b91c1c; font-weight: bold; }
        .justificada { color: #b45309; font-weight: bold; }
        .footer { margin-top: 18px; font-size: 10px; color: #64748b; border-top: 1px solid #cbd5e1; padding-top: 8px; }
    </style>
</head>
<body>
    <div class="header">
        <h1>Escola de Idiomas Vision — {{ $title }}</h1>
        <p>Gerado em {{ $date }} &bull; Total de boletins: {{ $boletins->count() }}</p>
    </div>

    @forelse ($boletins as $boletim)
        @php
            $aluno = $boletim['aluno'];
        @endphp
        <div class="boletim-box">
            <table class="aluno-info">
                <tr>
                    <td style="width: 34%;">
                        <span class="label">Aluno (ID: {{ $aluno->identificador_unico }})</span>
                        <div class="val">{{ $aluno->nome }}</div>
                    </td>
                    <td style="width: 26%;">
                        <span class="label">Turma / Idioma</span>
                        <div class="val">{{ $aluno->turma?->nome ?? 'Sem turma' }}</div>
                    </td>
                    <td style="width: 20%;">
                        <span class="label">Média Geral</span>
                        <div class="val" style="color: {{ $boletim['media'] >= 6.0 ? '#065f46' : '#b91c1c' }};">
                            {{ number_format($boletim['media'], 2, ',', '.') }}
                        </div>
                    </td>
                    <td style="width: 20%;">
                        <span class="label">Frequência ({{ $boletim['totalPresencas'] }}/{{ $boletim['totalAulas'] }})</span>
                        <div class="val" style="color: {{ $boletim['porcentagem'] >= 75 ? '#065f46' : '#b91c1c' }};">
                            {{ number_format($boletim['porcentagem'], 1, ',', '.') }}%
                        </div>
                    </td>
                </tr>
            </table>

            <h2>Notas das Avaliações</h2>
            <table class="dados">
                <thead>
                    <tr>
                        <th>Avaliação</th>
                        <th>Tipo</th>
                        <th>Data</th>
                        <th>Peso</th>
                        <th>Nota</th>
                        <th>Parecer do Professor</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($boletim['notas'] as $nota)
                        <tr>
                            <td>{{ $nota->avaliacao?->titulo ?? '-' }}</td>
                            <td>{{ ucfirst($nota->avaliacao?->tipo ?? '-') }}</td>
                            <td>{{ $nota->avaliacao?->data_aplicacao ? $nota->avaliacao->data_aplicacao->format('d/m/Y') : '-' }}</td>
                            <td>{{ number_format((float) ($nota->avaliacao?->peso ?? 1), 1, ',', '.') }}</td>
                            <td class="{{ $nota->nota >= 6.0 ? 'nota-ok' : 'nota-baixa' }}">
                                {{ number_format((float) $nota->nota, 2, ',', '.') }}
                            </td>
                            <td>{{ $nota->observacao ?: 'Sem observações.' }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" style="text-align: center;">Nenhuma nota lançada até o momento.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>

            <h2>Histórico de Frequência ({{ $boletim['totalPresencas'] }} presenças &bull; {{ $boletim['totalFaltas'] }} faltas)</h2>
            <table class="dados">
                <thead>
                    <tr>
                        <th>Data da Aula</th>
                        <th>Idioma / Módulo</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($boletim['frequencias'] as $freq)
                        <tr>
                            <td>{{ $freq->data_aula ? $freq->data_aula->format('d/m/Y') : '-' }}</td>
                            <td>{{ $freq->disciplina }}</td>
                            <td class="{{ $freq->status }}">{{ ucfirst($freq->status) }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="3" style="text-align: center;">Nenhum registro de frequência lançado.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    @empty
        <p style="text-align: center; color: #64748b;">Nenhum aluno encontrado para geração do boletim.</p>
    @endforelse

    <div class="footer">
        Escola de Idiomas Vision &bull; Documento gerado automaticamente pelo módulo de Relatórios PDF (DomPDF).
    </div>
</body>
</html>
