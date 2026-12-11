@extends('main')
@section('titulo', 'Recursos Digitais e Materiais Didáticos')
@section('conteudo')
 <section class="space-y-6">
        <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
        <div>
        <h1 class="text-2xl font-semibold text-slate-900">Materiais Didáticos & Recursos Digitais</h1>
        <p class="text-sm text-slate-500 mt-1">Apostilas, e-books e recursos digitais com filtro por curso e turma.</p>
        </div>
        <a href="{{ route('material.create') }}"
 class="inline-flex items-center justify-center rounded-md bg-emerald-700 px-4 py-2 text-sm font-medium text-white hover:bg-emerald-800 transition-colors shadow-xs">
        <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
        </svg>
 Novo material
 </a>
        </div>
        <!-- Filtro por Turma do Aluno e Busca Geral -->
        <div class="grid gap-4 md:grid-cols-2">
        <form action="{{ route('material.index') }}" method="get" class="flex items-end gap-3 rounded-md border border-slate-200 bg-white p-4 shadow-xs">
        <div class="flex-1">
        <label for="filtro_turma" class="block text-xs font-semibold uppercase text-slate-600">Filtrar por Turma Matriculada</label>
        <select id="filtro_turma" name="turma_id" onchange="this.form.submit()"
 class="mt-1 block w-full rounded-md border border-slate-300 bg-white px-3 py-2 text-sm focus:border-emerald-600 focus:outline-none focus:ring-2 focus:ring-emerald-600/20">
        <option value="">Todas as turmas e materiais públicos</option>
 @foreach ($turmas as $turma)
 <option value="{{ $turma->id }}" {{ $turmaFiltro == $turma->id ? 'selected' : '' }}>
 {{ $turma->nome }} ({{ ucfirst($turma->turno ?? '') }})
 </option>
 @endforeach
 </select>
        </div>
        </form>
        <form action="{{ route('material.search') }}" method="post"
 class="grid gap-2 rounded-md border border-slate-200 bg-white p-4 sm:grid-cols-[1fr_2fr_auto] sm:items-end shadow-xs">
 @csrf
 <div>
        <label for="tipo" class="block text-xs font-semibold uppercase text-slate-600">Buscar por</label>
        <select id="tipo" name="tipo"
 class="mt-1 block w-full rounded-md border border-slate-300 bg-white px-3 py-2 text-sm focus:border-emerald-600 focus:outline-none focus:ring-2 focus:ring-emerald-600/20">
        <option value="titulo">Título</option>
        <option value="autor">Autor</option>
        </select>
        </div>
        <div>
        <label for="valor" class="block text-xs font-semibold uppercase text-slate-600">Palavra-chave</label>
        <input type="text" id="valor" name="valor" value="{{ old('valor') }}" placeholder="Ex: Phrasal Verbs, TOEFL, Espanhol..."
 class="mt-1 block w-full rounded-md border border-slate-300 px-3 py-2 text-sm focus:border-emerald-600 focus:outline-none focus:ring-2 focus:ring-emerald-600/20">
        </div>
        <button type="submit"
 class="rounded-md border border-slate-300 bg-slate-50 px-4 py-2 text-sm font-medium text-slate-700 hover:bg-slate-100 transition-colors">
 Buscar
 </button>
        </form>
        </div>
        <div class="overflow-x-auto rounded-md border border-slate-200 bg-white shadow-xs">
        <table class="min-w-full divide-y divide-slate-200 text-left text-sm">
        <thead class="bg-slate-50 text-xs font-semibold uppercase text-slate-600">
        <tr>
        <th scope="col" class="px-4 py-3">#</th>
        <th scope="col" class="px-4 py-3">Material Didático</th>
        <th scope="col" class="px-4 py-3">Autor & Edição</th>
        <th scope="col" class="px-4 py-3">Turma Alocada</th>
        <th scope="col" class="px-4 py-3">Recurso Digital</th>
        <th scope="col" class="px-4 py-3 text-right">Ações</th>
        </tr>
        </thead>
        <tbody class="divide-y divide-slate-100 text-slate-700">
 @forelse ($dados as $item)
 <tr class="hover:bg-slate-50/70 transition-colors">
        <th scope="row" class="whitespace-nowrap px-4 py-3 font-medium text-slate-900">{{ $item->id }}</th>
        <td class="px-4 py-3 font-medium text-slate-900">
        <div>{{ $item->titulo }}</div>
 @if ($item->descricao)
 <div class="text-xs text-slate-500 truncate max-w-xs">{{ $item->descricao }}</div>
 @endif
 </td>
        <td class="whitespace-nowrap px-4 py-3">
        <div>{{ $item->autor ?: 'Autor não informado' }}</div>
        <div class="text-xs text-slate-500">{{ $item->edicao ? $item->edicao . 'ª Edição' : 'Edição padrão' }}</div>
        </td>
        <td class="whitespace-nowrap px-4 py-3">
 @if ($item->turma)
 <span class="inline-flex items-center rounded-full bg-emerald-50 border border-emerald-200 px-2.5 py-0.5 text-xs font-medium text-emerald-800">
 {{ $item->turma->nome }}
 </span>
 @else
 <span class="text-xs text-slate-400 italic">Disponível para todos</span>
 @endif
 </td>
        <td class="whitespace-nowrap px-4 py-3">
 @if ($item->arquivo_path)
 <a href="{{ route('material.download', $item) }}"
 class="inline-flex items-center gap-1.5 rounded-md bg-emerald-50 border border-emerald-300 px-3 py-1.5 text-xs font-semibold text-emerald-800 hover:bg-emerald-100 transition-colors">
        <svg class="w-4 h-4 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4" />
        </svg>
 Baixar Arquivo
 </a>
 @elseif ($item->link_digital)
 <a href="{{ $item->link_digital }}" target="_blank" rel="noopener noreferrer"
 class="inline-flex items-center gap-1.5 rounded-md bg-blue-50 border border-blue-300 px-3 py-1.5 text-xs font-semibold text-blue-800 hover:bg-blue-100 transition-colors">
        <svg class="w-4 h-4 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14" />
        </svg>
 Acessar Link
 </a>
 @else
 <span class="text-xs text-slate-400 italic">Sem arquivo anexado</span>
 @endif
 </td>
        <td class="whitespace-nowrap px-4 py-3 text-right">
        <div class="inline-flex items-center gap-2">
        <a class="rounded-md border border-amber-300 px-3 py-1.5 text-xs font-medium text-amber-900 hover:bg-amber-50 transition-colors"
 href="{{ route('material.edit', $item) }}">Editar</a>
        <form action="{{ route('material.destroy', $item) }}" method="post" class="inline">
 @csrf
 @method('DELETE')
 <button type="submit"
 class="rounded-md border border-red-300 px-3 py-1.5 text-xs font-medium text-red-800 hover:bg-red-50 transition-colors"
 onclick="return confirm('Deseja excluir este material didático?')">Excluir</button>
        </form>
        </div>
        </td>
        </tr>
 @empty
 <tr>
        <td colspan="6" class="px-4 py-8 text-center text-slate-500">
 Nenhum material didático encontrado para os filtros selecionados.
 </td>
        </tr>
 @endforelse
 </tbody>
        </table>
        </div>
        </section>
@stop
