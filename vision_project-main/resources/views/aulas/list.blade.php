@extends('main')
@section('titulo', 'Calendário Geral de Aulas e Salas')
@section('conteudo')
 <section class="space-y-6">
        <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
        <div>
        <h1 class="text-2xl font-semibold text-slate-900">Calendário de Aulas & Salas Físicas</h1>
        <p class="text-sm text-slate-500 mt-1">Gestão de horários, alocação de salas sem choque e substituição de professores.</p>
        </div>
        <div class="flex flex-wrap items-center gap-2">
        <a href="{{ route('relatorios.pdf.calendario_aulas', array_filter(['professor_id' => $professorId, 'busca' => $busca])) }}" target="_blank"
 class="inline-flex items-center justify-center rounded-md border border-slate-300 bg-white px-3 py-2 text-xs font-semibold text-slate-700 hover:bg-slate-50 transition-colors shadow-xs">
 Relatório PDF
 </a>
        <a href="{{ route('aula.create') }}"
 class="inline-flex items-center justify-center rounded-md bg-emerald-700 px-4 py-2 text-sm font-medium text-white hover:bg-emerald-800 transition-colors shadow-xs">
        <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
        </svg>
 Alocar nova aula
 </a>
        </div>
        </div>
        <!-- Filtro por Professor e Busca Textual -->
        <form action="{{ route('aula.index') }}" method="get" class="grid gap-3 rounded-md border border-slate-200 bg-white p-4 shadow-xs md:grid-cols-[1fr_1fr_auto_auto] md:items-end">
        <div>
        <label for="professor_id" class="block text-xs font-semibold uppercase text-slate-600">Calendário por Docente</label>
        <select id="professor_id" name="professor_id" onchange="this.form.submit()"
 class="mt-1 block w-full rounded-md border border-slate-300 bg-white px-3 py-2 text-xs focus:border-emerald-600 focus:outline-none">
        <option value="">Calendário Geral da Escola (Todas as Aulas)</option>
 @foreach ($professores as $prof)
 <option value="{{ $prof->id }}" {{ $professorId == $prof->id ? 'selected' : '' }}>
 {{ $prof->name }}
 </option>
 @endforeach
 </select>
        </div>
        <div>
        <label for="busca" class="block text-xs font-semibold uppercase text-slate-600">Buscar Aula, Sala ou Turma</label>
        <input type="text" id="busca" name="busca" value="{{ $busca ?? '' }}" placeholder="Ex: Speaking, Cambridge, Inglês B1..."
 class="mt-1 block w-full rounded-md border border-slate-300 px-3 py-2 text-xs focus:border-emerald-600 focus:outline-none">
        </div>
        <button type="submit" class="rounded-md border border-slate-300 bg-slate-50 px-4 py-2 text-xs font-semibold text-slate-700 hover:bg-slate-100">
 Buscar
 </button>
        <a href="{{ route('aula.index') }}" class="rounded-md px-3 py-2 text-xs font-medium text-slate-600 hover:text-slate-900 text-center">
 Limpar
 </a>
        </form>
        <div class="overflow-x-auto rounded-md border border-slate-200 bg-white shadow-xs">
        <table class="min-w-full divide-y divide-slate-200 text-left text-sm">
        <thead class="bg-slate-50 text-xs font-semibold uppercase text-slate-600">
        <tr>
        <th scope="col" class="px-4 py-3">Data & Horário</th>
        <th scope="col" class="px-4 py-3">Idioma / Aula</th>
        <th scope="col" class="px-4 py-3">Turma</th>
        <th scope="col" class="px-4 py-3">Sala Física</th>
        <th scope="col" class="px-4 py-3">Professor Titular</th>
        <th scope="col" class="px-4 py-3">Substituto</th>
        <th scope="col" class="px-4 py-3 text-right">Ações</th>
        </tr>
        </thead>
        <tbody class="divide-y divide-slate-100 text-slate-700">
 @forelse ($dados as $item)
 <tr class="hover:bg-slate-50/70 transition-colors {{ $item->professor_substituto_id ? 'bg-amber-50/30' : '' }}">
        <td class="whitespace-nowrap px-4 py-3">
        <div class="font-bold text-slate-900">{{ $item->data_hora ? $item->data_hora->format('d/m/Y') : '-' }}</div>
        <div class="text-xs text-slate-500 font-mono">{{ substr($item->horario_inicio, 0, 5) }} às {{ substr($item->horario_fim, 0, 5) }}</div>
        </td>
        <td class="px-4 py-3 font-medium text-slate-900">
        <div>{{ $item->titulo }}</div>
 @if ($item->alteracao_conteudo)
 <div class="text-[11px] text-amber-800 font-medium mt-0.5"> Alteração: {{ $item->alteracao_conteudo }}</div>
 @endif
 </td>
        <td class="whitespace-nowrap px-4 py-3">
        <span class="inline-flex rounded-full px-2 py-0.5 text-xs font-semibold bg-emerald-50 text-emerald-800 border border-emerald-200">
 {{ $item->turma?->nome ?? '-' }}
 </span>
        </td>
        <td class="whitespace-nowrap px-4 py-3 font-semibold text-slate-800">
 {{ $item->sala }}
 </td>
        <td class="whitespace-nowrap px-4 py-3">
 {{ $item->professor?->name ?? '-' }}
 </td>
        <td class="whitespace-nowrap px-4 py-3">
 @if ($item->professorSubstituto)
 <span class="inline-flex items-center gap-1 rounded-full bg-amber-100 text-amber-900 px-2 py-0.5 text-xs font-bold">
 Subst: {{ $item->professorSubstituto->name }}
 </span>
 @else
 <span class="text-xs text-slate-400 italic">Titular Presente</span>
 @endif
 </td>
        <td class="whitespace-nowrap px-4 py-3 text-right">
        <div class="inline-flex items-center gap-2">
        <a class="rounded-md border border-amber-300 px-3 py-1.5 text-xs font-medium text-amber-900 hover:bg-amber-50"
 href="{{ route('aula.edit', $item) }}">Editar / Substituir</a>
        <form action="{{ route('aula.destroy', $item) }}" method="post" class="inline">
 @csrf
 @method('DELETE')
 <button type="submit"
 class="rounded-md border border-red-300 px-2.5 py-1.5 text-xs font-medium text-red-800 hover:bg-red-50"
 onclick="return confirm('Deseja cancelar esta aula?')">Excluir</button>
        </form>
        </div>
        </td>
        </tr>
 @empty
 <tr>
        <td colspan="7" class="px-4 py-8 text-center text-slate-500">
 Nenhuma aula alocada no calendário.
 </td>
        </tr>
 @endforelse
 </tbody>
        </table>
        </div>
        </section>
@stop
