@extends('main')
@section('titulo', 'Materiais Extras por Turma e Idioma')
@section('conteudo')
 <section class="space-y-6">
        <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
        <div>
        <h1 class="text-2xl font-semibold text-slate-900">Materiais Extras & Complementares</h1>
        <p class="text-sm text-slate-500 mt-1">Materiais complementares compartilhados entre turmas, adicionados por professores e administradores.</p>
        </div>
        <a href="{{ route('material-extra.create') }}"
 class="inline-flex items-center justify-center rounded-md bg-emerald-700 px-4 py-2 text-sm font-medium text-white hover:bg-emerald-800 transition-colors shadow-xs">
        <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
        </svg>
 Novo material extra
 </a>
        </div>
        <!-- Filtro por Turma Relacionada e Busca Geral -->
        <div class="grid gap-4 md:grid-cols-2">
        <form action="{{ route('material-extra.index') }}" method="get" class="flex items-end gap-3 rounded-md border border-slate-200 bg-white p-4 shadow-xs">
        <div class="flex-1">
        <label for="filtro_turma" class="block text-xs font-semibold uppercase text-slate-600">Filtrar por Turma Relacionada</label>
        <select id="filtro_turma" name="turma_id" onchange="this.form.submit()"
 class="mt-1 block w-full rounded-md border border-slate-300 bg-white px-3 py-2 text-sm focus:border-emerald-600 focus:outline-none focus:ring-2 focus:ring-emerald-600/20">
        <option value="">Todas as turmas</option>
 @foreach ($turmas as $turma)
 <option value="{{ $turma->id }}" {{ (string) ($turmaFiltro ?? '') === (string) $turma->id ? 'selected' : '' }}>
 {{ $turma->nome }} ({{ ucfirst($turma->turno ?? '') }})
 </option>
 @endforeach
 </select>
        </div>
        @if (! empty($turmaFiltro))
        <a href="{{ route('material-extra.index') }}"
 class="rounded-md border border-slate-300 px-3 py-2 text-xs font-medium text-slate-600 hover:bg-slate-50">
 Limpar
 </a>
        @endif
        </form>
        <form action="{{ route('material-extra.search') }}" method="post"
 class="grid gap-2 rounded-md border border-slate-200 bg-white p-4 sm:grid-cols-[1fr_2fr_auto_auto] sm:items-end shadow-xs">
 @csrf
 @if (! empty($turmaFiltro))
 <input type="hidden" name="turma_id" value="{{ $turmaFiltro }}">
 @endif
 <div>
        <label for="tipo" class="block text-xs font-semibold uppercase text-slate-600">Buscar por</label>
        <select id="tipo" name="tipo"
 class="mt-1 block w-full rounded-md border border-slate-300 bg-white px-3 py-2 text-sm focus:border-emerald-600 focus:outline-none focus:ring-2 focus:ring-emerald-600/20">
        <option value="titulo" {{ old('tipo') === 'titulo' ? 'selected' : '' }}>Título</option>
        <option value="autor" {{ old('tipo') === 'autor' ? 'selected' : '' }}>Autor / Professor</option>
        <option value="idioma" {{ old('tipo') === 'idioma' ? 'selected' : '' }}>Idioma</option>
        </select>
        </div>
        <div>
        <label for="valor" class="block text-xs font-semibold uppercase text-slate-600">Palavra-chave</label>
        <input type="text" id="valor" name="valor" value="{{ old('valor') }}" placeholder="Ex: Podcast, Inglês, Pronúncia..."
 class="mt-1 block w-full rounded-md border border-slate-300 px-3 py-2 text-sm focus:border-emerald-600 focus:outline-none focus:ring-2 focus:ring-emerald-600/20">
        </div>
        <button type="submit"
 class="rounded-md border border-slate-300 bg-slate-50 px-4 py-2 text-sm font-medium text-slate-700 hover:bg-slate-100 transition-colors">
 Buscar
 </button>
        <a href="{{ route('material-extra.index') }}"
 class="rounded-md px-3 py-2 text-sm font-medium text-slate-600 hover:text-slate-900 text-center">
 Limpar
 </a>
        </form>
        </div>
        <div class="overflow-x-auto rounded-md border border-slate-200 bg-white shadow-xs">
        <table class="min-w-full divide-y divide-slate-200 text-left text-sm">
        <thead class="bg-slate-50 text-xs font-semibold uppercase text-slate-600">
        <tr>
        <th scope="col" class="px-4 py-3">#</th>
        <th scope="col" class="px-4 py-3">Imagem</th>
        <th scope="col" class="px-4 py-3">Material Extra</th>
        <th scope="col" class="px-4 py-3">Autor / Idioma</th>
        <th scope="col" class="px-4 py-3">Turmas Vinculadas</th>
        <th scope="col" class="px-4 py-3">Link</th>
        <th scope="col" class="px-4 py-3 text-right">Ações</th>
        </tr>
        </thead>
        <tbody class="divide-y divide-slate-100 text-slate-700">
 @forelse ($dados as $item)
 <tr class="hover:bg-slate-50/70 transition-colors">
        <th scope="row" class="whitespace-nowrap px-4 py-3 font-medium text-slate-900">{{ $item->id }}</th>
        <td class="px-4 py-3">
 @if ($item->imagem)
 <img src="{{ \Illuminate\Support\Facades\Storage::url($item->imagem) }}"
 class="h-12 w-20 rounded-md object-cover border border-slate-200"
 alt="Imagem de {{ $item->titulo }}">
 @else
 <div class="h-12 w-20 rounded-md bg-slate-100 border border-slate-200 flex items-center justify-center text-slate-400 text-[10px]">
 Sem imagem
 </div>
 @endif
 </td>
        <td class="px-4 py-3 font-medium text-slate-900">
        <div>{{ $item->titulo }}</div>
 @if ($item->descricao)
 <div class="text-xs text-slate-500 truncate max-w-xs">{{ $item->descricao }}</div>
 @endif
 </td>
        <td class="whitespace-nowrap px-4 py-3">
        <div class="font-medium text-slate-800">{{ $item->autor }}</div>
 @if ($item->idioma)
 <span class="mt-0.5 inline-flex items-center rounded bg-indigo-50 border border-indigo-200 px-2 py-0.5 text-[11px] font-semibold text-indigo-800">
 {{ $item->idioma }}
 </span>
 @endif
 </td>
        <td class="px-4 py-3">
 @if ($item->turmas->isNotEmpty())
 <div class="flex flex-wrap gap-1 max-w-xs">
 @foreach ($item->turmas as $turma)
 <span class="inline-flex items-center rounded-full bg-emerald-50 border border-emerald-200 px-2 py-0.5 text-[11px] font-medium text-emerald-800">
 {{ $turma->nome }}
 </span>
 @endforeach
 </div>
 @else
 <span class="text-xs text-slate-400 italic">Nenhuma turma vinculada</span>
 @endif
 </td>
        <td class="whitespace-nowrap px-4 py-3">
 @if ($item->link_digital)
 <a href="{{ $item->link_digital }}" target="_blank" rel="noopener noreferrer"
 class="inline-flex items-center gap-1.5 rounded-md bg-blue-50 border border-blue-300 px-3 py-1.5 text-xs font-semibold text-blue-800 hover:bg-blue-100 transition-colors">
 <svg class="w-4 h-4 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
 <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14" />
 </svg>
 Acessar Link
 </a>
 @else
 <span class="text-xs text-slate-400 italic">Sem link</span>
 @endif
 </td>
        <td class="whitespace-nowrap px-4 py-3 text-right">
        <div class="inline-flex items-center gap-2">
        <a class="rounded-md border border-amber-300 px-3 py-1.5 text-xs font-medium text-amber-900 hover:bg-amber-50 transition-colors"
 href="{{ route('material-extra.edit', $item) }}">Editar</a>
        <form action="{{ route('material-extra.destroy', $item) }}" method="post" class="inline">
 @csrf
 @method('DELETE')
 <button type="submit"
 class="rounded-md border border-red-300 px-3 py-1.5 text-xs font-medium text-red-800 hover:bg-red-50 transition-colors"
 onclick="return confirm('Deseja excluir este material extra?')">Excluir</button>
        </form>
        </div>
        </td>
        </tr>
 @empty
 <tr>
        <td colspan="7" class="px-4 py-8 text-center text-slate-500">
 Nenhum material extra encontrado para os filtros selecionados.
 </td>
        </tr>
 @endforelse
 </tbody>
        </table>
        </div>
        </section>
@stop
