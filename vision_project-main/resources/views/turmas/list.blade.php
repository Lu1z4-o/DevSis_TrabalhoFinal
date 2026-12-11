@extends('main')
@section('titulo', 'Listagem de Turmas')
@section('conteudo')
 <section class="space-y-6">
        <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
        <div>
        <h1 class="text-2xl font-semibold text-slate-900">Turmas</h1>
        <p class="text-sm text-slate-500 mt-1">Gerenciamento de turmas, turnos, salas e alocações de ensino.</p>
        </div>
        <a href="{{ route('turma.create') }}"
 class="inline-flex items-center justify-center rounded-md bg-emerald-700 px-4 py-2 text-sm font-medium text-white hover:bg-emerald-800 transition-colors shadow-xs">
        <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
        </svg>
 Nova turma
 </a>
        </div>
        <form action="{{ route('turma.search') }}" method="post"
 class="grid gap-4 rounded-md border border-slate-200 bg-white p-4 md:grid-cols-[1fr_2fr_auto_auto] md:items-end">
 @csrf
 <div>
        <label for="tipo" class="block text-sm font-medium text-slate-700">Buscar por</label>
        <select id="tipo" name="tipo"
 class="mt-1 block w-full rounded-md border border-slate-300 bg-white px-3 py-2 text-sm focus:border-emerald-600 focus:outline-none focus:ring-2 focus:ring-emerald-600/20">
        <option value="nome" {{ old('tipo', request('tipo')) === 'nome' ? 'selected' : '' }}>Nome da Turma</option>
        <option value="ano_letivo" {{ old('tipo', request('tipo')) === 'ano_letivo' ? 'selected' : '' }}>Ano Letivo</option>
        <option value="turno" {{ old('tipo', request('tipo')) === 'turno' ? 'selected' : '' }}>Turno</option>
        <option value="sala" {{ old('tipo', request('tipo')) === 'sala' ? 'selected' : '' }}>Sala</option>
        </select>
        </div>
        <div>
        <label for="valor" class="block text-sm font-medium text-slate-700">Termo de pesquisa</label>
        <input type="text" id="valor" name="valor" value="{{ old('valor', request('valor')) }}" placeholder="Pesquise por nome, ano, turno ou sala..."
 class="mt-1 block w-full rounded-md border border-slate-300 px-3 py-2 text-sm focus:border-emerald-600 focus:outline-none focus:ring-2 focus:ring-emerald-600/20">
        </div>
        <button type="submit"
 class="rounded-md border border-slate-300 bg-slate-50 px-4 py-2 text-sm font-medium text-slate-700 hover:bg-slate-100 transition-colors">
 Buscar
 </button>
        <a href="{{ route('turma.index') }}"
 class="rounded-md border border-transparent px-3 py-2 text-sm font-medium text-slate-600 hover:text-slate-900 text-center">
 Limpar
 </a>
        </form>
        <div class="overflow-x-auto rounded-md border border-slate-200 bg-white shadow-xs">
        <table class="min-w-full divide-y divide-slate-200 text-left text-sm">
        <thead class="bg-slate-50 text-xs font-semibold uppercase text-slate-600">
        <tr>
        <th scope="col" class="px-4 py-3">#</th>
        <th scope="col" class="px-4 py-3">Nome da Turma</th>
        <th scope="col" class="px-4 py-3">Ano Letivo</th>
        <th scope="col" class="px-4 py-3">Turno</th>
        <th scope="col" class="px-4 py-3">Sala</th>
        <th scope="col" class="px-4 py-3">Material Específico</th>
        <th scope="col" class="px-4 py-3">Professores</th>
        <th scope="col" class="px-4 py-3 text-right">Ações</th>
        </tr>
        </thead>
        <tbody class="divide-y divide-slate-100 text-slate-700">
 @forelse ($dados as $item)
 <tr class="hover:bg-slate-50/70 transition-colors">
        <th scope="row" class="whitespace-nowrap px-4 py-3 font-medium text-slate-900">{{ $item->id }}</th>
        <td class="whitespace-nowrap px-4 py-3 font-medium text-slate-900">{{ $item->nome }}</td>
        <td class="whitespace-nowrap px-4 py-3">{{ $item->ano_letivo ?: '-' }}</td>
        <td class="whitespace-nowrap px-4 py-3">
 @php
 $turnosLabels = [
 'manha' => ['label' => 'Manhã', 'color' => 'bg-amber-100 text-amber-800'],
 'tarde' => ['label' => 'Tarde', 'color' => 'bg-orange-100 text-orange-800'],
 'noite' => ['label' => 'Noite', 'color' => 'bg-indigo-100 text-indigo-800'],
 'integral' => ['label' => 'Integral', 'color' => 'bg-emerald-100 text-emerald-800'],
 ];
 $badge = $turnosLabels[$item->turno] ?? ['label' => ucfirst($item->turno ?? '-'), 'color' => 'bg-slate-100 text-slate-700'];
 @endphp
 <span class="inline-flex items-center rounded-full px-2.5 py-0.5 text-xs font-medium {{ $badge['color'] }}">
 {{ $badge['label'] }}
 </span>
        </td>
        <td class="whitespace-nowrap px-4 py-3">{{ $item->sala ?: 'Não definida' }}</td>
        <td class="px-4 py-3">
 @if ($item->material)
 <span class="inline-flex items-center rounded-md bg-emerald-50 border border-emerald-200 px-2.5 py-1 text-xs font-medium text-emerald-800">
 {{ $item->material->titulo }}
 </span>
 @else
 <span class="text-xs text-slate-400 italic">Sem material exclusivo</span>
 @endif
 </td>
        <td class="px-4 py-3">
 @if ($item->professores->isNotEmpty())
 <div class="flex flex-wrap gap-1">
 @foreach ($item->professores as $prof)
 <span class="inline-flex items-center gap-1 text-xs font-medium text-blue-800 bg-blue-50 border border-blue-200 px-2 py-0.5 rounded-md">
 {{ $prof->name }}
 </span>
 @endforeach
 </div>
 @else
 <span class="text-xs text-slate-400 italic">Sem professor</span>
 @endif
 </td>
        <td class="whitespace-nowrap px-4 py-3 text-right">
        <div class="inline-flex items-center gap-2">
        <a class="rounded-md border border-amber-300 px-3 py-1.5 text-xs font-medium text-amber-900 hover:bg-amber-50 transition-colors"
 href="{{ route('turma.edit', $item) }}">Editar</a>
        <form action="{{ route('turma.destroy', $item) }}" method="post" class="inline">
 @csrf
 @method('DELETE')
 <button type="submit"
 class="rounded-md border border-red-300 px-3 py-1.5 text-xs font-medium text-red-800 hover:bg-red-50 transition-colors"
 onclick="return confirm('Tem certeza que deseja excluir esta turma?')">Excluir</button>
        </form>
        </div>
        </td>
        </tr>
 @empty
 <tr>
        <td colspan="8" class="px-4 py-8 text-center text-slate-500">
 Nenhuma turma encontrada.
 </td>
        </tr>
 @endforelse
 </tbody>
        </table>
        </div>
        </section>
@stop
