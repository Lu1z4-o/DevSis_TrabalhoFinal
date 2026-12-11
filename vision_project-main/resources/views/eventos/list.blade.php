@extends('main')
@section('titulo', 'Eventos Culturais')
@section('conteudo')
 <section class="space-y-6">
        <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
        <div>
        <h1 class="text-2xl font-semibold text-slate-900">Eventos Culturais</h1>
        <p class="text-sm text-slate-500 mt-1">Agenda cultural, clubes de conversação, imersões internacionais e inscrições de alunos.</p>
        </div>
        <a href="{{ route('evento.create') }}"
 class="inline-flex items-center justify-center rounded-md bg-emerald-700 px-4 py-2 text-sm font-medium text-white hover:bg-emerald-800 transition-colors shadow-xs">
        <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
        </svg>
 Novo evento
 </a>
        </div>
        <form action="{{ route('evento.search') }}" method="post"
 class="grid gap-4 rounded-md border border-slate-200 bg-white p-4 md:grid-cols-[1fr_2fr_auto_auto] md:items-end shadow-xs">
 @csrf
 <div>
        <label for="tipo" class="block text-sm font-medium text-slate-700">Buscar por</label>
        <select id="tipo" name="tipo"
 class="mt-1 block w-full rounded-md border border-slate-300 bg-white px-3 py-2 text-sm focus:border-emerald-600 focus:outline-none focus:ring-2 focus:ring-emerald-600/20">
        <option value="titulo" {{ old('tipo') === 'titulo' ? 'selected' : '' }}>Título do Evento</option>
        <option value="local" {{ old('tipo') === 'local' ? 'selected' : '' }}>Local</option>
        </select>
        </div>
        <div>
        <label for="valor" class="block text-sm font-medium text-slate-700">Pesquisar</label>
        <input type="text" id="valor" name="valor" value="{{ old('valor') }}" placeholder="Nome do evento ou espaço..."
 class="mt-1 block w-full rounded-md border border-slate-300 px-3 py-2 text-sm focus:border-emerald-600 focus:outline-none focus:ring-2 focus:ring-emerald-600/20">
        </div>
        <button type="submit"
 class="rounded-md border border-slate-300 bg-slate-50 px-4 py-2 text-sm font-medium text-slate-700 hover:bg-slate-100 transition-colors">
 Buscar
 </button>
        <a href="{{ route('evento.index') }}"
 class="rounded-md border border-transparent px-3 py-2 text-sm font-medium text-slate-600 hover:text-slate-900 text-center">
 Limpar
 </a>
        </form>
        <div class="overflow-x-auto rounded-md border border-slate-200 bg-white shadow-xs">
        <table class="min-w-full divide-y divide-slate-200 text-left text-sm">
        <thead class="bg-slate-50 text-xs font-semibold uppercase text-slate-600">
        <tr>
        <th scope="col" class="px-4 py-3">#</th>
        <th scope="col" class="px-4 py-3">Banner</th>
        <th scope="col" class="px-4 py-3">Evento</th>
        <th scope="col" class="px-4 py-3">Início</th>
        <th scope="col" class="px-4 py-3">Local</th>
        <th scope="col" class="px-4 py-3">Capacidade / Vagas</th>
        <th scope="col" class="px-4 py-3">Inscrições</th>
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
 Sem foto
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
 {{ $item->inicio_em ? $item->inicio_em->format('d/m/Y H:i') : '-' }}
 </td>
        <td class="whitespace-nowrap px-4 py-3">{{ $item->local }}</td>
        <td class="whitespace-nowrap px-4 py-3">
 @php
 $vagas = $item->vagas_restantes;
 @endphp
 <span class="inline-flex items-center rounded-full px-2.5 py-0.5 text-xs font-medium {{ $vagas > 0 ? 'bg-emerald-100 text-emerald-800' : 'bg-red-100 text-red-800' }}">
 {{ $vagas }} / {{ $item->limite_participantes }} vagas
 </span>
        </td>
        <td class="whitespace-nowrap px-4 py-3">
        <a href="{{ route('evento.inscrever', $item) }}"
 class="inline-flex items-center gap-1 rounded bg-indigo-50 border border-indigo-200 px-2.5 py-1 text-xs font-medium text-indigo-700 hover:bg-indigo-100 transition-colors">
        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z" />
        </svg>
 Inscrever Aluno ({{ $item->inscricoes_count }})
 </a>
        </td>
        <td class="whitespace-nowrap px-4 py-3 text-right">
        <div class="inline-flex items-center gap-2">
        <a class="rounded-md border border-amber-300 px-3 py-1.5 text-xs font-medium text-amber-900 hover:bg-amber-50 transition-colors"
 href="{{ route('evento.edit', $item) }}">Editar</a>
        <form action="{{ route('evento.destroy', $item) }}" method="post" class="inline">
 @csrf
 @method('DELETE')
 <button type="submit"
 class="rounded-md border border-red-300 px-3 py-1.5 text-xs font-medium text-red-800 hover:bg-red-50 transition-colors"
 onclick="return confirm('Deseja excluir este evento cultural?')">Excluir</button>
        </form>
        </div>
        </td>
        </tr>
 @empty
 <tr>
        <td colspan="8" class="px-4 py-8 text-center text-slate-500">
 Nenhum evento cultural cadastrado.
 </td>
        </tr>
 @endforelse
 </tbody>
        </table>
        </div>
        </section>
@stop
