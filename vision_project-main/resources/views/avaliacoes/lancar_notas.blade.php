@extends('main')
@section('titulo', 'Lançamento de Notas - ' . $avaliacao->titulo)
@section('conteudo')
 <section class="mx-auto max-w-4xl space-y-6">
        <div class="rounded-xl border border-emerald-200 bg-emerald-50/60 p-6 space-y-2">
        <span class="text-xs font-semibold text-emerald-800 uppercase tracking-wide"> &bull; Lançamento de Notas dos Alunos</span>
        <h1 class="text-2xl font-bold text-slate-900">{{ $avaliacao->titulo }}</h1>
        <div class="flex flex-wrap gap-4 pt-1 text-xs text-slate-700">
        <span><strong>Turma:</strong> {{ $avaliacao->turma?->nome }}</span>
        <span><strong>Tipo:</strong> {{ ucfirst($avaliacao->tipo) }}</span>
        <span><strong>Data:</strong> {{ $avaliacao->data_aplicacao ? $avaliacao->data_aplicacao->format('d/m/Y') : '-' }}</span>
        <span><strong>Peso:</strong> {{ number_format($avaliacao->peso, 1) }}</span>
        </div>
        <p class="text-xs text-emerald-700 font-medium pt-1">
 Atenção: Conforme regulamento da escola de idiomas, as notas inseridas devem estar estritamente no intervalo numérico de <strong>0,00 a 10,00</strong>.
 </p>
        </div>
        <form action="{{ route('avaliacao.salvar_notas', $avaliacao) }}" method="post"
 class="space-y-6 rounded-md border border-slate-200 bg-white p-6 shadow-xs">
 @csrf

 <div class="overflow-x-auto">
        <table class="min-w-full divide-y divide-slate-200 text-left text-sm">
        <thead class="bg-slate-50 text-xs font-semibold uppercase text-slate-600">
        <tr>
        <th scope="col" class="px-4 py-3">ID Único</th>
        <th scope="col" class="px-4 py-3">Nome do Aluno</th>
        <th scope="col" class="px-4 py-3 w-36">Nota (0 a 10) <span class="text-red-500">*</span></th>
        <th scope="col" class="px-4 py-3">Observações / Parecer do Professor</th>
        </tr>
        </thead>
        <tbody class="divide-y divide-slate-100 text-slate-700">
 @forelse ($avaliacao->turma->alunos as $aluno)
 @php
 $notaAtual = $notasExistentes->get($aluno->id);
 @endphp
 <tr class="hover:bg-slate-50/70">
        <td class="whitespace-nowrap px-4 py-3 font-mono text-xs">{{ $aluno->identificador_unico }}</td>
        <td class="whitespace-nowrap px-4 py-3 font-medium text-slate-900">{{ $aluno->nome }}</td>
        <td class="whitespace-nowrap px-4 py-3">
        <input type="number" step="0.01" min="0" max="10"
 name="notas[{{ $aluno->id }}]"
 value="{{ old('notas.' . $aluno->id, $notaAtual?->nota) }}"
 placeholder="0.00"
 class="w-full rounded-md border border-slate-300 px-3 py-1.5 text-sm font-semibold text-slate-900 focus:border-emerald-600 focus:outline-none">
        </td>
        <td class="px-4 py-3">
        <input type="text" name="observacoes[{{ $aluno->id }}]"
 value="{{ old('observacoes.' . $aluno->id, $notaAtual?->observacao) }}"
 placeholder="Comentário sobre o desempenho..."
 class="w-full rounded-md border border-slate-300 px-3 py-1.5 text-xs text-slate-700 focus:border-emerald-600 focus:outline-none">
        </td>
        </tr>
 @empty
 <tr>
        <td colspan="4" class="px-4 py-6 text-center text-slate-500">
 Nenhum aluno ativo matriculado nesta turma para lançamento.
 </td>
        </tr>
 @endforelse
 </tbody>
        </table>
        </div>
        <div class="flex flex-wrap items-center gap-3 border-t border-slate-200 pt-5">
        <button type="submit"
 class="rounded-md bg-emerald-700 px-5 py-2 text-sm font-semibold text-white hover:bg-emerald-800 transition-colors shadow-xs">
 Salvar e Atualizar Notas dos Alunos
 </button>
        <a href="{{ route('avaliacao.index') }}"
 class="rounded-md border border-slate-300 px-4 py-2 text-sm font-medium text-slate-700 hover:bg-slate-50 transition-colors">
 Cancelar
 </a>
        </div>
        </form>
        </section>
@stop
