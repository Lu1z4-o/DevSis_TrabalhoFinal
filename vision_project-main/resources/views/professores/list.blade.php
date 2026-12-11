@extends('main')
@section('titulo', 'Listagem de Professores')
@section('conteudo')
 <section class="space-y-6">
        <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
        <div>
        <h1 class="text-2xl font-semibold text-slate-900">Professores</h1>
        <p class="text-sm text-slate-500 mt-1">Gerenciamento do corpo docente, contatos, turmas alocadas e fotos.</p>
        </div>
        <a href="{{ route('professor.create') }}"
 class="inline-flex items-center justify-center rounded-md bg-emerald-700 px-4 py-2 text-sm font-medium text-white hover:bg-emerald-800 transition-colors shadow-xs">
        <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
        </svg>
 Novo professor
 </a>
        </div>
        <form action="{{ route('professor.search') }}" method="post"
 class="grid gap-4 rounded-md border border-slate-200 bg-white p-4 md:grid-cols-[1fr_2fr_auto_auto] md:items-end shadow-xs">
 @csrf
 <div>
        <label for="tipo" class="block text-sm font-medium text-slate-700">Buscar por</label>
        <select id="tipo" name="tipo"
 class="mt-1 block w-full rounded-md border border-slate-300 bg-white px-3 py-2 text-sm focus:border-emerald-600 focus:outline-none focus:ring-2 focus:ring-emerald-600/20">
        <option value="name">Nome</option>
        <option value="cpf">CPF</option>
        <option value="email">E-mail</option>
        <option value="telefone">Telefone</option>
        </select>
        </div>
        <div>
        <label for="valor" class="block text-sm font-medium text-slate-700">Valor</label>
        <input type="text" id="valor" name="valor" value="{{ old('valor') }}" placeholder="Pesquisar..."
 class="mt-1 block w-full rounded-md border border-slate-300 px-3 py-2 text-sm focus:border-emerald-600 focus:outline-none focus:ring-2 focus:ring-emerald-600/20">
        </div>
        <button type="submit"
 class="rounded-md border border-slate-300 bg-slate-50 px-4 py-2 text-sm font-medium text-slate-700 hover:bg-slate-100 transition-colors">
 Buscar
 </button>
        <a href="{{ route('professor.index') }}"
 class="rounded-md border border-transparent px-3 py-2 text-sm font-medium text-slate-600 hover:text-slate-900 text-center">
 Limpar
 </a>
        </form>
        <div class="overflow-x-auto rounded-md border border-slate-200 bg-white shadow-xs">
        <table class="min-w-full divide-y divide-slate-200 text-left text-sm">
        <thead class="bg-slate-50 text-xs font-semibold uppercase text-slate-600">
        <tr>
        <th scope="col" class="px-4 py-3">#</th>
        <th scope="col" class="px-4 py-3">Foto</th>
        <th scope="col" class="px-4 py-3">Nome</th>
        <th scope="col" class="px-4 py-3">CPF</th>
        <th scope="col" class="px-4 py-3">E-mail</th>
        <th scope="col" class="px-4 py-3">Telefone</th>
        <th scope="col" class="px-4 py-3">Turma Alocada</th>
        <th scope="col" class="px-4 py-3 text-right">Ações</th>
        </tr>
        </thead>
        <tbody class="divide-y divide-slate-100 text-slate-700">
 @forelse ($dados as $item)
 <tr class="hover:bg-slate-50/70 transition-colors">
        <th scope="row" class="whitespace-nowrap px-4 py-3 font-medium text-slate-900">{{ $item->id }}</th>
        <td class="px-4 py-3">
 @if ($item->foto)
 <img src="{{ \Illuminate\Support\Facades\Storage::url($item->foto) }}"
 class="size-10 rounded-full object-cover border border-slate-200" width="40" height="40"
 alt="Foto de {{ $item->name }}">
 @else
 <div class="size-10 rounded-full bg-slate-100 border border-slate-200 flex items-center justify-center text-slate-400">
        <svg class="size-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
        </svg>
        </div>
 @endif
 </td>
        <td class="whitespace-nowrap px-4 py-3 font-medium text-slate-900">{{ $item->name }}</td>
        <td class="whitespace-nowrap px-4 py-3">{{ $item->cpf }}</td>
        <td class="whitespace-nowrap px-4 py-3">{{ $item->email ?: '-' }}</td>
        <td class="whitespace-nowrap px-4 py-3">{{ $item->telefone ?: '-' }}</td>
        <td class="whitespace-nowrap px-4 py-3">
 @if ($item->turmas->isNotEmpty())
 <div class="flex flex-wrap gap-1">
 @foreach ($item->turmas as $turma)
 <span class="inline-flex items-center rounded-full bg-emerald-50 border border-emerald-200 px-2.5 py-0.5 text-xs font-medium text-emerald-800">
 {{ $turma->nome }}
 </span>
 @endforeach
 </div>
 @elseif ($item->turma)
 <span class="inline-flex items-center rounded-full bg-emerald-50 border border-emerald-200 px-2.5 py-0.5 text-xs font-medium text-emerald-800">
 {{ $item->turma->nome }}
 </span>
 @else
 <span class="text-xs text-slate-400 italic">Sem turma</span>
 @endif
 </td>
        <td class="whitespace-nowrap px-4 py-3 text-right">
        <div class="inline-flex items-center gap-2">
        <a class="rounded-md border border-amber-300 px-3 py-1.5 text-xs font-medium text-amber-900 hover:bg-amber-50 transition-colors"
 href="{{ route('professor.edit', $item) }}">Editar</a>
        <form action="{{ route('professor.destroy', $item) }}" method="post" class="inline">
 @csrf
 @method('DELETE')
 <button type="submit"
 class="rounded-md border border-red-300 px-3 py-1.5 text-xs font-medium text-red-800 hover:bg-red-50 transition-colors"
 onclick="return confirm('Deseja excluir este professor?')">Excluir</button>
        </form>
        </div>
        </td>
        </tr>
 @empty
 <tr>
        <td colspan="8" class="px-4 py-8 text-center text-slate-500">
 Nenhum professor encontrado.
 </td>
        </tr>
 @endforelse
 </tbody>
        </table>
        </div>
        </section>
@stop
