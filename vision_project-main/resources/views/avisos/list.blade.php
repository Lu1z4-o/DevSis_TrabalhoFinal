@extends('main')
@section('titulo', 'Mural de Avisos e Comunicações')
@section('conteudo')
 <section class="space-y-6">
        <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
        <div>
        <h1 class="text-2xl font-semibold text-slate-900">Mural de Avisos do Aluno</h1>
        <p class="text-sm text-slate-500 mt-1">Comunicados institucionais, alertas urgentes e alterações de aulas por professores.</p>
        </div>
        <a href="{{ route('aviso.create') }}"
 class="inline-flex items-center justify-center rounded-md bg-emerald-700 px-4 py-2 text-sm font-medium text-white hover:bg-emerald-800 transition-colors shadow-xs">
        <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
        </svg>
 Publicar aviso
 </a>
        </div>
        <!-- Filtros Rápidos de Tipo e Busca -->
        <div class="flex flex-wrap items-center justify-between gap-4 rounded-md border border-slate-200 bg-white p-4 shadow-xs">
        <div class="flex flex-wrap items-center gap-2">
        <span class="text-xs font-semibold text-slate-500 uppercase tracking-wide mr-1">Filtrar:</span>
        <a href="{{ route('aviso.index') }}"
 class="rounded-full px-3 py-1 text-xs font-medium transition-colors {{ empty($tipoFiltro) ? 'bg-slate-900 text-white' : 'bg-slate-100 text-slate-700 hover:bg-slate-200' }}">
 Todos
 </a>
        <a href="{{ route('aviso.index', ['tipo' => 'urgente']) }}"
 class="rounded-full px-3 py-1 text-xs font-medium transition-colors {{ $tipoFiltro === 'urgente' ? 'bg-red-700 text-white' : 'bg-red-100 text-red-800 hover:bg-red-200' }}">
 Alertas Urgentes
 </a>
        <a href="{{ route('aviso.index', ['tipo' => 'aula_alterada']) }}"
 class="rounded-full px-3 py-1 text-xs font-medium transition-colors {{ $tipoFiltro === 'aula_alterada' ? 'bg-amber-700 text-white' : 'bg-amber-100 text-amber-900 hover:bg-amber-200' }}">
 Aulas Alteradas
 </a>
        <a href="{{ route('aviso.index', ['tipo' => 'institucional']) }}"
 class="rounded-full px-3 py-1 text-xs font-medium transition-colors {{ $tipoFiltro === 'institucional' ? 'bg-blue-700 text-white' : 'bg-blue-100 text-blue-800 hover:bg-blue-200' }}">
 Institucionais
 </a>
        <a href="{{ route('aviso.index', ['tipo' => 'coordenacao']) }}"
 class="rounded-full px-3 py-1 text-xs font-medium transition-colors {{ $tipoFiltro === 'coordenacao' ? 'bg-emerald-700 text-white' : 'bg-emerald-100 text-emerald-800 hover:bg-emerald-200' }}">
 Coordenação
 </a>
        </div>
        <form action="{{ route('aviso.search') }}" method="post" class="flex items-center gap-2">
 @csrf
 <input type="hidden" name="tipo" value="titulo">
        <input type="text" name="valor" placeholder="Pesquisar no mural..."
 class="rounded-md border border-slate-300 px-3 py-1.5 text-xs focus:border-emerald-600 focus:outline-none">
        <button type="submit" class="rounded-md border border-slate-300 bg-slate-50 px-3 py-1.5 text-xs font-medium text-slate-700 hover:bg-slate-100">
 Buscar
 </button>
        </form>
        </div>
        <!-- Grade de Cartões do Mural de Avisos -->
        <div class="grid gap-6 md:grid-cols-2 lg:grid-cols-3">
 @forelse ($dados as $item)
 @php
 $cardStyles = [
 'urgente' => 'border-l-4 border-l-red-500 bg-red-50/30',
 'aula_alterada' => 'border-l-4 border-l-amber-500 bg-amber-50/30',
 'coordenacao' => 'border-l-4 border-l-emerald-500 bg-emerald-50/30',
 'institucional' => 'border-l-4 border-l-blue-500 bg-blue-50/30',
 ];
 $badgeStyles = [
 'urgente' => 'bg-red-100 text-red-800 border-red-200',
 'aula_alterada' => 'bg-amber-100 text-amber-900 border-amber-200',
 'coordenacao' => 'bg-emerald-100 text-emerald-800 border-emerald-200',
 'institucional' => 'bg-blue-100 text-blue-800 border-blue-200',
 ];
 $labels = [
 'urgente' => 'Alerta Urgente',
 'aula_alterada' => 'Aula Alterada',
 'coordenacao' => 'Coordenação',
 'institucional' => 'Institucional',
 ];
 @endphp
 <div class="flex flex-col justify-between rounded-xl border border-slate-200 bg-white p-5 shadow-xs transition-shadow hover:shadow-md {{ $cardStyles[$item->tipo] ?? '' }}">
        <div class="space-y-3">
        <div class="flex items-center justify-between gap-2">
        <span class="inline-flex items-center rounded-full border px-2.5 py-0.5 text-[11px] font-semibold {{ $badgeStyles[$item->tipo] ?? 'bg-slate-100 text-slate-700' }}">
 {{ $labels[$item->tipo] ?? ucfirst($item->tipo) }}
 </span>
        <span class="text-[11px] text-slate-400">
 {{ $item->created_at ? $item->created_at->format('d/m/Y H:i') : '' }}
 </span>
        </div>
        <div>
        <h2 class="text-base font-bold text-slate-900 leading-snug">{{ $item->titulo }}</h2>
        <p class="mt-2 text-xs text-slate-600 whitespace-pre-line leading-relaxed">{{ $item->conteudo }}</p>
        </div>
        </div>
        <div class="mt-4 pt-3 border-t border-slate-100 flex items-center justify-between text-xs text-slate-500">
        <div>
        <span class="font-medium text-slate-700">{{ $item->autor }}</span>
 @if ($item->turma)
 <span class="block text-[11px] text-emerald-700">&bull; Turma: {{ $item->turma->nome }}</span>
 @else
 <span class="block text-[11px] text-slate-400">&bull; Para toda a escola</span>
 @endif
 </div>
        <div class="flex items-center gap-1.5">
        <a href="{{ route('aviso.edit', $item) }}" class="rounded p-1 text-slate-500 hover:bg-slate-100 hover:text-slate-800" title="Editar">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z" /></svg>
        </a>
        <form action="{{ route('aviso.destroy', $item) }}" method="post" class="inline">
 @csrf
 @method('DELETE')
 <button type="submit" class="rounded p-1 text-red-500 hover:bg-red-50 hover:text-red-700" title="Excluir" onclick="return confirm('Deseja remover este aviso?')">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" /></svg>
        </button>
        </form>
        </div>
        </div>
        </div>
 @empty
 <div class="col-span-full rounded-xl border border-slate-200 bg-white p-12 text-center text-slate-500">
 Nenhum aviso ou comunicado encontrado no mural da escola.
 </div>
 @endforelse
 </div>
        </section>
@stop
