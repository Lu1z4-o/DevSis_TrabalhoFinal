@extends('main')
@section('titulo', 'Avaliações e Simulados')
@section('conteudo')
 <section class="space-y-6">
        <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
        <div>
        <h1 class="text-2xl font-semibold text-slate-900">Avaliações & Simulados</h1>
        <p class="text-sm text-slate-500 mt-1">Plano de ensino, provas, trabalhos e banco de questões para simulados.</p>
        </div>
        <div class="flex flex-wrap items-center gap-2">
        <a href="{{ route('frequencia.index') }}"
 class="inline-flex items-center rounded-md border border-slate-300 bg-white px-3 py-2 text-xs font-semibold text-slate-700 hover:bg-slate-50 shadow-xs">
 Chamada de Frequência
 </a>
        <a href="{{ route('portal.aluno') }}"
 class="inline-flex items-center rounded-md border border-emerald-300 bg-emerald-50 px-3 py-2 text-xs font-semibold text-emerald-800 hover:bg-emerald-100 shadow-xs">
 Portal do Aluno / Boletim
 </a>
        <a href="{{ route('relatorios.pdf.boletim') }}" target="_blank"
 class="inline-flex items-center rounded-md border border-slate-300 bg-white px-3 py-2 text-xs font-semibold text-slate-700 hover:bg-slate-50 shadow-xs">
 PDF Boletim
 </a>
        <a href="{{ route('avaliacao.create') }}"
 class="inline-flex items-center rounded-md bg-emerald-700 px-4 py-2 text-sm font-medium text-white hover:bg-emerald-800 transition-colors shadow-xs">
        <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
        </svg>
 Nova avaliação / simulado
 </a>
        </div>
        </div>
        <!-- Filtro por Turma e Busca Textual -->
        <form action="{{ route('avaliacao.index') }}" method="get" class="grid gap-3 rounded-md border border-slate-200 bg-white p-4 shadow-xs md:grid-cols-[1fr_1fr_auto_auto] md:items-end">
        <div>
        <label for="turma_id" class="block text-xs font-semibold uppercase text-slate-600">Filtrar por Turma</label>
        <select id="turma_id" name="turma_id" onchange="this.form.submit()"
 class="mt-1 block w-full rounded-md border border-slate-300 bg-white px-3 py-2 text-xs focus:border-emerald-600 focus:outline-none">
        <option value="">Todas as turmas</option>
 @foreach ($turmas as $turma)
 <option value="{{ $turma->id }}" {{ $turmaId == $turma->id ? 'selected' : '' }}>
 {{ $turma->nome }} ({{ ucfirst($turma->turno ?? '') }})
 </option>
 @endforeach
 </select>
        </div>
        <div>
        <label for="busca" class="block text-xs font-semibold uppercase text-slate-600">Buscar Avaliação ou Simulado</label>
        <input type="text" id="busca" name="busca" value="{{ $busca ?? '' }}" placeholder="Ex: TOEFL, Speaking, simulado..."
 class="mt-1 block w-full rounded-md border border-slate-300 px-3 py-2 text-xs focus:border-emerald-600 focus:outline-none">
        </div>
        <button type="submit" class="rounded-md border border-slate-300 bg-slate-50 px-4 py-2 text-xs font-semibold text-slate-700 hover:bg-slate-100">
 Buscar
 </button>
        <a href="{{ route('avaliacao.index') }}" class="rounded-md px-3 py-2 text-xs font-medium text-slate-600 hover:text-slate-900 text-center">
 Limpar
 </a>
        </form>
        <div class="overflow-x-auto rounded-md border border-slate-200 bg-white shadow-xs">
        <table class="min-w-full divide-y divide-slate-200 text-left text-sm">
        <thead class="bg-slate-50 text-xs font-semibold uppercase text-slate-600">
        <tr>
        <th scope="col" class="px-4 py-3">#</th>
        <th scope="col" class="px-4 py-3">Título da Avaliação</th>
        <th scope="col" class="px-4 py-3">Tipo</th>
        <th scope="col" class="px-4 py-3">Turma</th>
        <th scope="col" class="px-4 py-3">Data de Aplicação</th>
        <th scope="col" class="px-4 py-3">Peso</th>
        <th scope="col" class="px-4 py-3">Lançamento de Notas</th>
        <th scope="col" class="px-4 py-3 text-right">Ações</th>
        </tr>
        </thead>
        <tbody class="divide-y divide-slate-100 text-slate-700">
 @forelse ($dados as $item)
 <tr class="hover:bg-slate-50/70 transition-colors">
        <th scope="row" class="whitespace-nowrap px-4 py-3 font-medium text-slate-900">{{ $item->id }}</th>
        <td class="px-4 py-3 font-medium text-slate-900">
        <div>{{ $item->titulo }}</div>
 @if ($item->criterios_correcao)
 <div class="text-[11px] text-slate-500 truncate max-w-xs">Critérios: {{ $item->criterios_correcao }}</div>
 @endif
 </td>
        <td class="whitespace-nowrap px-4 py-3">
 @php
 $tiposBadges = [
 'prova' => 'bg-indigo-100 text-indigo-800',
 'trabalho' => 'bg-emerald-100 text-emerald-800',
 'simulado' => 'bg-amber-100 text-amber-900 font-bold',
 ];
 @endphp
 <span class="inline-flex rounded-full px-2.5 py-0.5 text-xs font-semibold {{ $tiposBadges[$item->tipo] ?? 'bg-slate-100 text-slate-700' }}">
 {{ ucfirst($item->tipo) }}
 </span>
        </td>
        <td class="whitespace-nowrap px-4 py-3">
        <span class="text-xs font-medium text-slate-800">{{ $item->turma?->nome ?? '-' }}</span>
        </td>
        <td class="whitespace-nowrap px-4 py-3">
 {{ $item->data_aplicacao ? $item->data_aplicacao->format('d/m/Y') : '-' }}
 </td>
        <td class="whitespace-nowrap px-4 py-3 font-mono text-xs">
 Peso {{ number_format($item->peso, 1) }}
 </td>
        <td class="whitespace-nowrap px-4 py-3">
        <a href="{{ route('avaliacao.lancar_notas', $item) }}"
 class="inline-flex items-center gap-1.5 rounded-md bg-emerald-50 border border-emerald-300 px-3 py-1.5 text-xs font-semibold text-emerald-800 hover:bg-emerald-100 shadow-xs">
        <svg class="size-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" /></svg>
 Lançar Notas ({{ $item->notas->count() }})
 </a>
        </td>
        <td class="whitespace-nowrap px-4 py-3 text-right">
        <div class="inline-flex items-center gap-2">
        <a class="rounded-md border border-amber-300 px-3 py-1.5 text-xs font-medium text-amber-900 hover:bg-amber-50"
 href="{{ route('avaliacao.edit', $item) }}">Editar</a>
        <form action="{{ route('avaliacao.destroy', $item) }}" method="post" class="inline">
 @csrf
 @method('DELETE')
 <button type="submit"
 class="rounded-md border border-red-300 px-3 py-1.5 text-xs font-medium text-red-800 hover:bg-red-50"
 onclick="return confirm('Deseja excluir esta avaliação?')">Excluir</button>
        </form>
        </div>
        </td>
        </tr>
 @empty
 <tr>
        <td colspan="8" class="px-4 py-8 text-center text-slate-500">
 Nenhuma avaliação ou simulado cadastrado.
 </td>
        </tr>
 @endforelse
 </tbody>
        </table>
        </div>
        </section>
@stop
