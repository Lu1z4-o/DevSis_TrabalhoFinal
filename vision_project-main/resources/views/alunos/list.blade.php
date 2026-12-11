@extends('main')
@section('titulo', 'Gestão de Alunos e Funcionários')
@section('conteudo')
 <section class="space-y-6">
        <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
        <div>
        <h1 class="text-2xl font-semibold text-slate-900">Alunos e Funcionários</h1>
        <p class="text-sm text-slate-500 mt-1">Cadastro unificado de perfis, identificador único e cancelamento de matrículas.</p>
        </div>
        <div class="flex flex-wrap items-center gap-2">
        <form action="{{ route('aluno.anonimizar') }}" method="post" class="inline">
 @csrf
 <button type="submit"
 class="inline-flex items-center rounded-md border border-slate-300 bg-white px-3 py-2 text-xs font-semibold text-slate-700 hover:bg-slate-50 shadow-xs"
 onclick="return confirm('Deseja executar a rotina de auditoria LGPD para anonimizar cadastros inativos há mais de 365 dias?')">
 Executar LGPD
 </button>
        </form>
        <a href="{{ route('aluno.grade_funcionarios') }}"
 class="inline-flex items-center rounded-md border border-blue-300 bg-blue-50 px-3 py-2 text-xs font-semibold text-blue-800 hover:bg-blue-100 shadow-xs">
 Grade de Funcionários
 </a>
        <a href="{{ route('aluno.contatos_por_turma') }}"
 class="inline-flex items-center rounded-md border border-emerald-300 bg-emerald-50 px-3 py-2 text-xs font-semibold text-emerald-800 hover:bg-emerald-100 shadow-xs">
 Contatos por Turma
 </a>
        <a href="{{ route('relatorios.pdf.alunos') }}" target="_blank"
 class="inline-flex items-center rounded-md border border-slate-300 bg-white px-3 py-2 text-xs font-semibold text-slate-700 hover:bg-slate-50 shadow-xs">
 Relatório PDF
 </a>
        <a href="{{ route('aluno.create') }}"
 class="inline-flex items-center rounded-md bg-emerald-700 px-4 py-2 text-sm font-medium text-white hover:bg-emerald-800 transition-colors shadow-xs">
        <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
        </svg>
 Novo cadastro
 </a>
        </div>
        </div>
        <!-- Filtros Rápidos de Categoria e Pesquisa -->
        <div class="flex flex-wrap items-center justify-between gap-4 rounded-md border border-slate-200 bg-white p-4 shadow-xs">
        <div class="flex flex-wrap items-center gap-2">
        <span class="text-xs font-semibold text-slate-500 uppercase tracking-wide mr-1">Filtrar categoria:</span>
        <a href="{{ route('aluno.index') }}"
 class="rounded-full px-3 py-1 text-xs font-medium transition-colors {{ empty($categoriaFiltro) ? 'bg-slate-900 text-white' : 'bg-slate-100 text-slate-700 hover:bg-slate-200' }}">
 Todos
 </a>
        <a href="{{ route('aluno.index', ['categoria' => 'aluno']) }}"
 class="rounded-full px-3 py-1 text-xs font-medium transition-colors {{ $categoriaFiltro === 'aluno' ? 'bg-emerald-700 text-white' : 'bg-emerald-100 text-emerald-800 hover:bg-emerald-200' }}">
 Alunos
 </a>
        <a href="{{ route('aluno.index', ['categoria' => 'professor']) }}"
 class="rounded-full px-3 py-1 text-xs font-medium transition-colors {{ $categoriaFiltro === 'professor' ? 'bg-blue-700 text-white' : 'bg-blue-100 text-blue-800 hover:bg-blue-200' }}">
 Professores
 </a>
        <a href="{{ route('aluno.index', ['categoria' => 'administrador']) }}"
 class="rounded-full px-3 py-1 text-xs font-medium transition-colors {{ $categoriaFiltro === 'administrador' ? 'bg-purple-700 text-white' : 'bg-purple-100 text-purple-800 hover:bg-purple-200' }}">
 Administradores
 </a>
        <a href="{{ route('aluno.index', ['categoria' => 'socio']) }}"
 class="rounded-full px-3 py-1 text-xs font-medium transition-colors {{ $categoriaFiltro === 'socio' ? 'bg-amber-700 text-white' : 'bg-amber-100 text-amber-900 hover:bg-amber-200' }}">
 Sócios
 </a>
        </div>
        <form action="{{ route('aluno.search') }}" method="post" class="flex items-center gap-2">
 @csrf
 <select name="tipo" class="rounded-md border border-slate-300 bg-white px-2 py-1.5 text-xs">
        <option value="nome">Nome</option>
        <option value="cpf">CPF</option>
        <option value="identificador_unico">ID Único</option>
        </select>
        <input type="text" name="valor" placeholder="Pesquisar..." class="rounded-md border border-slate-300 px-3 py-1.5 text-xs focus:border-emerald-600 focus:outline-none">
        <button type="submit" class="rounded-md border border-slate-300 bg-slate-50 px-3 py-1.5 text-xs font-medium text-slate-700 hover:bg-slate-100">
 Buscar
 </button>
        </form>
        </div>
        <div class="overflow-x-auto rounded-md border border-slate-200 bg-white shadow-xs">
        <table class="min-w-full divide-y divide-slate-200 text-left text-sm">
        <thead class="bg-slate-50 text-xs font-semibold uppercase text-slate-600">
        <tr>
        <th scope="col" class="px-4 py-3">ID Único</th>
        <th scope="col" class="px-4 py-3">Nome Completo</th>
        <th scope="col" class="px-4 py-3">CPF</th>
        <th scope="col" class="px-4 py-3">Categoria</th>
        <th scope="col" class="px-4 py-3">Turma</th>
        <th scope="col" class="px-4 py-3">Matrícula</th>
        <th scope="col" class="px-4 py-3 text-right">Ações</th>
        </tr>
        </thead>
        <tbody class="divide-y divide-slate-100 text-slate-700">
 @forelse ($dados as $item)
 <tr class="hover:bg-slate-50/70 transition-colors {{ $item->status_matricula === 'cancelada' ? 'opacity-60 bg-slate-50' : '' }}">
        <th scope="row" class="whitespace-nowrap px-4 py-3 font-mono text-xs font-bold text-slate-900">{{ $item->identificador_unico }}</th>
        <td class="whitespace-nowrap px-4 py-3 font-medium text-slate-900">
        <div>{{ $item->nome }}</div>
 @if ($item->nome_responsavel)
 <div class="text-[11px] text-slate-500">Resp: {{ $item->nome_responsavel }} ({{ $item->telefone_responsavel }})</div>
 @endif
 </td>
        <td class="whitespace-nowrap px-4 py-3">{{ $item->cpf }}</td>
        <td class="whitespace-nowrap px-4 py-3">
 @php
 $catBadges = [
 'aluno' => 'bg-emerald-100 text-emerald-800',
 'professor' => 'bg-blue-100 text-blue-800',
 'administrador' => 'bg-purple-100 text-purple-800',
 'socio' => 'bg-amber-100 text-amber-900 font-bold',
 ];
 @endphp
 <span class="inline-flex items-center rounded-full px-2 py-0.5 text-xs font-semibold {{ $catBadges[$item->categoria] ?? 'bg-slate-100 text-slate-700' }}">
 {{ ucfirst($item->categoria) }}
 </span>
        </td>
        <td class="whitespace-nowrap px-4 py-3">
 {{ $item->turma?->nome ?? '-' }}
 </td>
        <td class="whitespace-nowrap px-4 py-3">
 @if ($item->status_matricula === 'ativa')
 <span class="inline-flex items-center rounded-full bg-emerald-50 border border-emerald-200 px-2 py-0.5 text-[11px] font-medium text-emerald-800">
 Ativa
 </span>
 @else
 <span class="inline-flex items-center rounded-full bg-red-100 text-red-800 px-2 py-0.5 text-[11px] font-medium">
 Cancelada ({{ $item->data_cancelamento ? $item->data_cancelamento->format('d/m/Y') : '' }})
 </span>
 @endif
 </td>
        <td class="whitespace-nowrap px-4 py-3 text-right">
        <div class="inline-flex items-center gap-2">
        <a class="rounded-md border border-amber-300 px-3 py-1.5 text-xs font-medium text-amber-900 hover:bg-amber-50"
 href="{{ route('aluno.edit', $item) }}">Editar</a>

 @if ($item->categoria === 'aluno' && $item->status_matricula === 'ativa')
 <button type="button"
 onclick="const motivo = prompt('Informe o motivo do cancelamento da matrícula:'); if(motivo) { document.getElementById('cancel-form-{{ $item->id }}').motivo_cancelamento.value = motivo; document.getElementById('cancel-form-{{ $item->id }}').submit(); }"
 class="rounded-md border border-orange-300 px-2.5 py-1.5 text-xs font-medium text-orange-900 hover:bg-orange-50"
 title="Cancelar Matrícula">
 Cancelar Matrícula
 </button>
        <form id="cancel-form-{{ $item->id }}" action="{{ route('aluno.cancelar_matricula', $item) }}" method="post" class="hidden">
 @csrf
 <input type="hidden" name="motivo_cancelamento" value="">
        </form>
 @endif

 <form action="{{ route('aluno.destroy', $item) }}" method="post" class="inline">
 @csrf
 @method('DELETE')
 <button type="submit"
 class="rounded-md border border-red-300 px-2.5 py-1.5 text-xs font-medium text-red-800 hover:bg-red-50"
 onclick="return confirm('Deseja excluir este cadastro?')">Excluir</button>
        </form>
        </div>
        </td>
        </tr>
 @empty
 <tr>
        <td colspan="7" class="px-4 py-8 text-center text-slate-500">
 Nenhum cadastro encontrado.
 </td>
        </tr>
 @endforelse
 </tbody>
        </table>
        </div>
        </section>
@stop
