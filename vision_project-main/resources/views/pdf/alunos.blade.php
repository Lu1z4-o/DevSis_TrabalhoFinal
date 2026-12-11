<!DOCTYPE html>
        <html lang="pt-BR">
        <head>
        <meta charset="utf-8">
        <title>Relatório de Alunos - Escola de Idiomas Vision</title>
        <style>
 body { font-family: DejaVu Sans, sans-serif; font-size: 11px; color: #1e293b; }
 .header { border-bottom: 2px solid #047857; padding-bottom: 10px; margin-bottom: 16px; }
 .header h1 { margin: 0; font-size: 18px; color: #065f46; }
 .header p { margin: 4px 0 0; font-size: 10px; color: #64748b; }
 table { width: 100%; border-collapse: collapse; margin-top: 10px; }
 th { background-color: #ecfdf5; color: #065f46; text-align: left; padding: 7px 8px; border: 1px solid #cbd5e1; font-size: 10px; text-transform: uppercase; }
 td { padding: 6px 8px; border: 1px solid #e2e8f0; }
 tr:nth-child(even) { background-color: #f8fafc; }
 .badge-ativa { color: #065f46; font-weight: bold; }
 .badge-cancelada { color: #b91c1c; font-weight: bold; }
 .footer { margin-top: 18px; font-size: 10px; color: #64748b; border-top: 1px solid #cbd5e1; padding-top: 8px; }
 </style>
        </head>
        <body>
        <div class="header">
        <h1>Escola de Idiomas Vision — Relatório Geral de Alunos e Cadastros</h1>
        <p>Gerado em {{ now()->format('d/m/Y H:i') }} &bull; Total de registros: {{ $alunos->count() }}</p>
        </div>
        <table>
        <thead>
        <tr>
        <th>ID Único</th>
        <th>Nome Completo</th>
        <th>CPF</th>
        <th>Categoria</th>
        <th>Turma de Idioma</th>
        <th>Telefone</th>
        <th>Responsável</th>
        <th>Status</th>
        </tr>
        </thead>
        <tbody>
 @forelse ($alunos as $aluno)
 <tr>
        <td>{{ $aluno->identificador_unico }}</td>
        <td>{{ $aluno->nome }}</td>
        <td>{{ $aluno->cpf }}</td>
        <td>{{ ucfirst($aluno->categoria) }}</td>
        <td>{{ $aluno->turma?->nome ?? 'Sem turma' }}</td>
        <td>{{ $aluno->telefone ?: '-' }}</td>
        <td>{{ $aluno->nome_responsavel ?: '-' }}</td>
        <td class="{{ $aluno->status_matricula === 'ativa' ? 'badge-ativa' : 'badge-cancelada' }}">
 {{ ucfirst($aluno->status_matricula) }}
 </td>
        </tr>
 @empty
 <tr>
        <td colspan="8" style="text-align: center;">Nenhum aluno cadastrado.</td>
        </tr>
 @endforelse
 </tbody>
        </table>
        <div class="footer">
 Escola de Idiomas Vision &bull; Documento gerado automaticamente pelo módulo de Relatórios PDF (DomPDF).
 </div>
        </body>
        </html>

