<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="utf-8">
    <title>{{ $title }} - Escola de Idiomas Vision</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 11px; color: #1e293b; }
        .header { border-bottom: 2px solid #047857; padding-bottom: 10px; margin-bottom: 16px; }
        .header h1 { margin: 0; font-size: 18px; color: #065f46; }
        .header p { margin: 4px 0 0; font-size: 10px; color: #64748b; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th { background-color: #ecfdf5; color: #065f46; text-align: left; padding: 7px 8px; border: 1px solid #cbd5e1; font-size: 10px; text-transform: uppercase; }
        td { padding: 6px 8px; border: 1px solid #e2e8f0; vertical-align: top; }
        tr:nth-child(even) { background-color: #f8fafc; }
        .subst { color: #b45309; font-weight: bold; }
        .titular { color: #065f46; }
        .obs { font-size: 9px; color: #92400e; margin-top: 2px; }
        .footer { margin-top: 18px; font-size: 10px; color: #64748b; border-top: 1px solid #cbd5e1; padding-top: 8px; }
    </style>
</head>
<body>
    <div class="header">
        <h1>Escola de Idiomas Vision — {{ $title }}</h1>
        <p>
            Gerado em {{ $date }} &bull; Total de aulas agendadas: {{ $aulas->count() }}
            @if ($professorFiltro)
                &bull; Docente: {{ $professorFiltro->name }}
            @endif
            @if ($busca !== '')
                &bull; Filtro: "{{ $busca }}"
            @endif
        </p>
    </div>

    <table>
        <thead>
            <tr>
                <th>Data</th>
                <th>Horário</th>
                <th>Idioma / Aula</th>
                <th>Turma</th>
                <th>Sala Física</th>
                <th>Professor Titular</th>
                <th>Substituto / Observações</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($aulas as $aula)
                <tr>
                    <td><strong>{{ $aula->data_hora ? $aula->data_hora->format('d/m/Y') : '-' }}</strong></td>
                    <td>{{ substr((string) $aula->horario_inicio, 0, 5) }} às {{ substr((string) $aula->horario_fim, 0, 5) }}</td>
                    <td>
                        <div><strong>{{ $aula->titulo }}</strong></div>
                        @if ($aula->descricao)
                            <div style="font-size: 9px; color: #64748b;">{{ $aula->descricao }}</div>
                        @endif
                    </td>
                    <td>{{ $aula->turma?->nome ?? '-' }}</td>
                    <td><strong>{{ $aula->sala }}</strong></td>
                    <td class="titular">{{ $aula->professor?->name ?? '-' }}</td>
                    <td>
                        @if ($aula->professorSubstituto)
                            <div class="subst">Subst: {{ $aula->professorSubstituto->name }}</div>
                        @else
                            <span style="color: #64748b;">Titular Presente</span>
                        @endif
                        @if ($aula->alteracao_conteudo)
                            <div class="obs">Alteração: {{ $aula->alteracao_conteudo }}</div>
                        @endif
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" style="text-align: center;">Nenhuma aula alocada no calendário.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div class="footer">
        Escola de Idiomas Vision &bull; Documento gerado automaticamente pelo módulo de Relatórios PDF (DomPDF).
    </div>
</body>
</html>
