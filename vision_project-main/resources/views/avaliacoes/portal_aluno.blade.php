@extends('main')
@section('titulo', 'Portal do Aluno - Notas e Frequência')
@section('conteudo')
 <section class="space-y-8">
        <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
        <div>
        <h1 class="text-2xl font-semibold text-slate-900">Portal do Aluno: Boletim e Frequência</h1>
        <p class="text-sm text-slate-500 mt-1">Área do estudante para consulta de notas lançadas e registros de presença/faltas.</p>
        </div>
        <div class="flex flex-wrap items-center gap-2">
        @if ($alunoSelecionado)
        <a href="{{ route('relatorios.pdf.boletim', ['aluno_id' => $alunoSelecionado->id]) }}" target="_blank"
 class="inline-flex items-center rounded-md border border-slate-300 bg-white px-3 py-2 text-xs font-semibold text-slate-700 hover:bg-slate-50 shadow-xs">
 Relatório PDF (Boletim)
 </a>
        @endif
        <a href="{{ route('avaliacao.index') }}"
 class="inline-flex items-center rounded-md border border-slate-300 bg-white px-3 py-2 text-xs font-semibold text-slate-700 hover:bg-slate-50 shadow-xs">
 &larr; Voltar para Gestão de Avaliações
 </a>
        </div>
        </div>
        <!-- Seletor de Perfil de Aluno para visualização -->
        <div class="rounded-xl border border-slate-200 bg-white p-4 shadow-xs flex flex-col sm:flex-row sm:items-center gap-3">
        <label for="aluno_id" class="text-xs font-bold uppercase text-slate-700 shrink-0">Consultar como Aluno:</label>
        <form action="{{ route('portal.aluno') }}" method="get" class="flex-1">
        <select id="aluno_id" name="aluno_id" onchange="this.form.submit()"
 class="block w-full rounded-md border border-slate-300 bg-white px-3 py-2 text-sm focus:border-emerald-600 focus:outline-none">
 @foreach ($alunos as $aluno)
 <option value="{{ $aluno->id }}" {{ $alunoSelecionado?->id == $aluno->id ? 'selected' : '' }}>
 {{ $aluno->nome }} ({{ $aluno->identificador_unico }}) - Turma: {{ $aluno->turma?->nome ?? 'Sem turma' }}
 </option>
 @endforeach
 </select>
        </form>
        </div>

 @if ($alunoSelecionado)
 <!-- Resumo Geral do Aluno (Frequência & Desempenho) -->
        <div class="grid gap-6 sm:grid-cols-3">
        <!-- Porcentagem de Frequência -->
        <div class="rounded-xl border border-emerald-200 bg-emerald-50/70 p-5 shadow-xs">
        <span class="text-xs font-semibold text-emerald-800 uppercase tracking-wide">Frequência Geral</span>
        <div class="mt-2 flex items-baseline gap-2">
        <span class="text-3xl font-black {{ $porcentagem >= 75 ? 'text-emerald-950' : 'text-red-700' }}">{{ $porcentagem }}%</span>
        <span class="text-xs text-slate-500 font-medium">(Mínimo exigido: 75%)</span>
        </div>
        <div class="mt-2 text-xs text-slate-600">
 {{ $totalPresencas }} presenças &bull; {{ $totalFaltas }} faltas registradas
 </div>
        </div>
        <!-- Média Geral de Notas -->
        <div class="rounded-xl border border-indigo-200 bg-indigo-50/70 p-5 shadow-xs">
        <span class="text-xs font-semibold text-indigo-800 uppercase tracking-wide">Média das Avaliações</span>
 @php
 $media = $notas->count() > 0 ? round($notas->avg('nota'), 2) : 0;
 @endphp
 <div class="mt-2 text-3xl font-black text-indigo-950">{{ number_format($media, 2, ',', '.') }}</div>
        <div class="mt-2 text-xs text-slate-600">{{ $notas->count() }} avaliação(ões) computada(s)</div>
        </div>
        <!-- Situação Acadêmica -->
        <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-xs">
        <span class="text-xs font-semibold text-slate-500 uppercase tracking-wide">Status de Matrícula</span>
        <div class="mt-2 text-lg font-bold text-slate-900">
 {{ ucfirst($alunoSelecionado->status_matricula) }}
 </div>
        <div class="mt-2 text-xs text-slate-500">Turma: {{ $alunoSelecionado->turma?->nome ?? '-' }}</div>
        </div>
        </div>
        <!-- Tabela de Notas por Avaliação -->
        <div class="rounded-xl border border-slate-200 bg-white p-6 shadow-xs space-y-4">
        <div class="border-b border-slate-100 pb-3 flex items-center justify-between">
        <div>
        <h2 class="text-lg font-bold text-slate-900">Boletim de Desempenho: Notas das Avaliações</h2>
        <p class="text-xs text-slate-500">Visualização detalhada das notas lançadas pelos professores para cada avaliação e trabalho.</p>
        </div>
        </div>
        <div class="overflow-x-auto">
        <table class="min-w-full divide-y divide-slate-200 text-left text-sm">
        <thead class="bg-slate-50 text-xs font-semibold uppercase text-slate-600">
        <tr>
        <th scope="col" class="px-4 py-3">Avaliação</th>
        <th scope="col" class="px-4 py-3">Tipo</th>
        <th scope="col" class="px-4 py-3">Data</th>
        <th scope="col" class="px-4 py-3">Peso</th>
        <th scope="col" class="px-4 py-3">Nota do Aluno</th>
        <th scope="col" class="px-4 py-3">Parecer do Professor</th>
        </tr>
        </thead>
        <tbody class="divide-y divide-slate-100 text-slate-700">
 @forelse ($notas as $nota)
 <tr class="hover:bg-slate-50/70">
        <td class="whitespace-nowrap px-4 py-3 font-semibold text-slate-900">{{ $nota->avaliacao?->titulo ?? '-' }}</td>
        <td class="whitespace-nowrap px-4 py-3">
        <span class="inline-flex rounded-full px-2 py-0.5 text-xs font-semibold bg-slate-100 text-slate-700">
 {{ ucfirst($nota->avaliacao?->tipo ?? '-') }}
 </span>
        </td>
        <td class="whitespace-nowrap px-4 py-3">{{ $nota->avaliacao?->data_aplicacao ? $nota->avaliacao->data_aplicacao->format('d/m/Y') : '-' }}</td>
        <td class="whitespace-nowrap px-4 py-3 font-mono text-xs">{{ number_format($nota->avaliacao?->peso ?? 1, 1) }}</td>
        <td class="whitespace-nowrap px-4 py-3">
        <span class="inline-flex rounded-full px-2.5 py-0.5 text-sm font-bold {{ $nota->nota >= 6.0 ? 'bg-emerald-100 text-emerald-900' : 'bg-red-100 text-red-900' }}">
 {{ number_format($nota->nota, 2, ',', '.') }}
 </span>
        </td>
        <td class="px-4 py-3 text-xs text-slate-600">{{ $nota->observacao ?: 'Sem observações lançadas.' }}</td>
        </tr>
 @empty
 <tr>
        <td colspan="6" class="px-4 py-6 text-center text-slate-500">
 Nenhuma nota lançada para este aluno até o momento.
 </td>
        </tr>
 @endforelse
 </tbody>
        </table>
        </div>
        </div>
        <!-- Tabela de Histórico de Frequência -->
        <div class="rounded-xl border border-slate-200 bg-white p-6 shadow-xs space-y-4">
        <div class="border-b border-slate-100 pb-3">
        <h2 class="text-lg font-bold text-slate-900">Registro Individual de Frequência</h2>
        <p class="text-xs text-slate-500">Histórico de presença aula a aula, faltas e justificativas registradas.</p>
        </div>
        <div class="overflow-x-auto">
        <table class="min-w-full divide-y divide-slate-200 text-left text-sm">
        <thead class="bg-slate-50 text-xs font-semibold uppercase text-slate-600">
        <tr>
        <th scope="col" class="px-4 py-3">Data da Aula</th>
        <th scope="col" class="px-4 py-3">Idioma / Módulo</th>
        <th scope="col" class="px-4 py-3">Status</th>
        <th scope="col" class="px-4 py-3 text-right">Ação</th>
        </tr>
        </thead>
        <tbody class="divide-y divide-slate-100 text-slate-700">
 @forelse ($frequencias as $freq)
 <tr class="hover:bg-slate-50/70">
        <td class="whitespace-nowrap px-4 py-3">{{ $freq->data_aula ? $freq->data_aula->format('d/m/Y') : '-' }}</td>
        <td class="whitespace-nowrap px-4 py-3 font-medium text-slate-900">{{ $freq->disciplina }}</td>
        <td class="whitespace-nowrap px-4 py-3">
 @if ($freq->status === 'presente')
 <span class="inline-flex rounded-full bg-emerald-100 px-2 py-0.5 text-xs font-semibold text-emerald-800">Presente</span>
 @elseif ($freq->status === 'falta')
 <span class="inline-flex rounded-full bg-red-100 px-2 py-0.5 text-xs font-semibold text-red-800">Falta</span>
 @else
 <span class="inline-flex rounded-full bg-amber-100 px-2 py-0.5 text-xs font-semibold text-amber-800">Justificada</span>
 @endif
 </td>
        <td class="whitespace-nowrap px-4 py-3 text-right">
 @if ($freq->turma_id && $freq->data_aula)
 <a href="{{ route('frequencia.index', ['turma_id' => $freq->turma_id, 'data_aula' => $freq->data_aula->format('Y-m-d')]) }}"
 class="rounded-md border border-slate-300 bg-white px-2.5 py-1 text-xs font-medium text-slate-700 hover:bg-slate-50">
 Alterar
 </a>
 @endif
 </td>
        </tr>
 @empty
 <tr>
        <td colspan="4" class="px-4 py-6 text-center text-slate-500">
 Nenhum registro de frequência lançado para este aluno.
 </td>
        </tr>
 @endforelse
 </tbody>
        </table>
        </div>
        </div>
 @endif
 </section>
@stop
