@extends('main')
@section('titulo', 'Grade de Funcionários e Escalas de Trabalho')
@section('conteudo')
 <section class="space-y-6">
        <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
        <div>
        <h1 class="text-2xl font-semibold text-slate-900">Grade de Funcionários & Escalas de Trabalho</h1>
        <p class="text-sm text-slate-500 mt-1">Visualização, edição e alteração da escala de trabalho, horários e funções de toda a grade de funcionários.</p>
        </div>
        <a href="{{ route('aluno.index') }}"
 class="inline-flex items-center rounded-md border border-slate-300 bg-white px-3 py-2 text-xs font-semibold text-slate-700 hover:bg-slate-50 shadow-xs">
 &larr; Voltar para Alunos e Funcionários
 </a>
        </div>
        <div class="overflow-x-auto rounded-md border border-slate-200 bg-white shadow-xs">
        <table class="min-w-full divide-y divide-slate-200 text-left text-sm">
        <thead class="bg-slate-50 text-xs font-semibold uppercase text-slate-600">
        <tr>
        <th scope="col" class="px-4 py-3">ID Colaborador</th>
        <th scope="col" class="px-4 py-3">Nome</th>
        <th scope="col" class="px-4 py-3">Categoria</th>
        <th scope="col" class="px-4 py-3">Cargo / Função</th>
        <th scope="col" class="px-4 py-3">Escala de Trabalho</th>
        <th scope="col" class="px-4 py-3">Horário de Turno</th>
        <th scope="col" class="px-4 py-3 text-right">Alterar Escala</th>
        </tr>
        </thead>
        <tbody class="divide-y divide-slate-100 text-slate-700">
 @forelse ($funcionarios as $func)
 <tr class="hover:bg-slate-50/70">
        <td class="whitespace-nowrap px-4 py-3 font-mono text-xs font-bold text-slate-900">{{ $func->identificador_unico }}</td>
        <td class="whitespace-nowrap px-4 py-3 font-medium text-slate-900">{{ $func->nome }}</td>
        <td class="whitespace-nowrap px-4 py-3">
        <span class="inline-flex rounded-full px-2 py-0.5 text-xs font-semibold bg-blue-100 text-blue-800">
 {{ ucfirst($func->categoria) }}
 </span>
        </td>
        <td class="whitespace-nowrap px-4 py-3 font-semibold text-slate-800">
 {{ $func->cargo_funcao ?: 'Docente / Instrutor' }}
 </td>
        <td class="whitespace-nowrap px-4 py-3 text-xs">
        <span class="rounded bg-slate-100 px-2 py-1 font-medium text-slate-700">
 {{ $func->escala_trabalho ?: 'Segunda a Sexta (40h)' }}
 </span>
        </td>
        <td class="whitespace-nowrap px-4 py-3 text-xs font-mono">
 {{ $func->horario_entrada ? substr($func->horario_entrada, 0, 5) : '07:30' }} às {{ $func->horario_saida ? substr($func->horario_saida, 0, 5) : '17:30' }}
 </td>
        <td class="whitespace-nowrap px-4 py-3 text-right">
        <button type="button"
 onclick="const c = prompt('Novo Cargo / Função:', '{{ $func->cargo_funcao ?: 'Coordenador Pedagógico' }}'); if(c) { const e = prompt('Nova Escala:', '{{ $func->escala_trabalho ?: 'Seg a Sex - 40h' }}'); if(e) { document.getElementById('escala-form-{{ $func->id }}').cargo_funcao.value = c; document.getElementById('escala-form-{{ $func->id }}').escala_trabalho.value = e; document.getElementById('escala-form-{{ $func->id }}').submit(); } }"
 class="rounded-md border border-amber-300 px-2.5 py-1 text-xs font-medium text-amber-900 hover:bg-amber-50">
 Editar Escala
 </button>
        <form id="escala-form-{{ $func->id }}" action="{{ route('aluno.atualizar_escala', $func) }}" method="post" class="hidden">
 @csrf
 <input type="hidden" name="cargo_funcao" value="">
        <input type="hidden" name="escala_trabalho" value="">
        <input type="hidden" name="horario_entrada" value="07:30">
        <input type="hidden" name="horario_saida" value="17:30">
        </form>
        </td>
        </tr>
 @empty
 <tr>
        <td colspan="7" class="px-4 py-6 text-center text-slate-500">
 Nenhum funcionário ou docente cadastrado no momento.
 </td>
        </tr>
 @endforelse
 </tbody>
        </table>
        </div>
        </section>
@stop
