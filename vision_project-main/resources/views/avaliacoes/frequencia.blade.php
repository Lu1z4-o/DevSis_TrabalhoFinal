@extends('main')
@section('titulo', 'Registro de Frequência / Chamada')
@section('conteudo')
 <section class="space-y-6">
        <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
        <div>
        <h1 class="text-2xl font-semibold text-slate-900">Registro de Frequência da Aula</h1>
        <p class="text-sm text-slate-500 mt-1">Lista de chamada automática para registro de presenças e faltas da turma.</p>
        </div>
        <a href="{{ route('avaliacao.index') }}"
 class="inline-flex items-center rounded-md border border-slate-300 bg-white px-3 py-2 text-xs font-semibold text-slate-700 hover:bg-slate-50 shadow-xs">
 &larr; Voltar para Avaliações
 </a>
        </div>
        <!-- Seletor de Turma da Chamada -->
        <div class="flex items-center gap-2 overflow-x-auto pb-2 border-b border-slate-200">
 @foreach ($turmas as $turma)
 <a href="{{ route('frequencia.index', ['turma_id' => $turma->id, 'data_aula' => $dataAula]) }}"
 class="whitespace-nowrap rounded-lg px-4 py-2 text-xs font-semibold transition-all shadow-xs {{ ($turmaSelecionada?->id == $turma->id) ? 'bg-emerald-800 text-white ring-2 ring-emerald-600' : 'bg-white text-slate-700 border border-slate-200 hover:bg-slate-50' }}">
 {{ $turma->nome }}
 </a>
 @endforeach
 </div>

 @if ($turmaSelecionada)
 @if ($datasRegistradas->isNotEmpty())
 <div class="flex flex-wrap items-center gap-2 rounded-lg border border-slate-200 bg-slate-50 px-4 py-2.5 text-xs">
        <span class="font-semibold text-slate-600">Chamadas já registradas nesta turma:</span>
 @foreach ($datasRegistradas as $dataSalva)
 <a href="{{ route('frequencia.index', ['turma_id' => $turmaSelecionada->id, 'data_aula' => $dataSalva]) }}"
 class="rounded-md px-2.5 py-1 font-medium transition-colors {{ $dataSalva === $dataAula ? 'bg-emerald-700 text-white' : 'bg-white text-slate-700 border border-slate-300 hover:bg-slate-100' }}">
 {{ date('d/m/Y', strtotime($dataSalva)) }}
 </a>
 @endforeach
 </div>
 @endif

 <form action="{{ route('frequencia.salvar') }}" method="post"
 class="space-y-6 rounded-md border border-slate-200 bg-white p-6 shadow-xs">
 @csrf
 <input type="hidden" name="turma_id" value="{{ $turmaSelecionada->id }}">

 @if ($errors->any())
 <div class="rounded-md border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-900" role="alert">
        <p class="font-semibold">Não foi possível salvar a frequência:</p>
        <ul class="mt-1 list-disc pl-5 space-y-0.5">
 @foreach ($errors->all() as $error)
 <li>{{ $error }}</li>
 @endforeach
 </ul>
        </div>
 @endif

        <div class="grid gap-4 sm:grid-cols-2 bg-slate-50 p-4 rounded-lg border border-slate-200">
        <div>
        <label for="disciplina" class="block text-xs font-semibold uppercase text-slate-700">Idioma / Habilidade <span class="text-red-500">*</span></label>
        <input type="text" id="disciplina" name="disciplina" value="{{ old('disciplina', $disciplinaAtual) }}"
 class="mt-1 block w-full rounded-md border border-slate-300 px-3 py-2 text-xs focus:border-emerald-600 focus:outline-none" required>
        </div>
        <div>
        <label for="data_aula" class="block text-xs font-semibold uppercase text-slate-700">Data da Aula Ministrada <span class="text-red-500">*</span></label>
        <input type="date" id="data_aula" name="data_aula" value="{{ old('data_aula', $dataAula) }}"
 onchange="window.location.href='{{ route('frequencia.index', ['turma_id' => $turmaSelecionada->id]) }}&data_aula=' + encodeURIComponent(this.value)"
 class="mt-1 block w-full rounded-md border border-slate-300 px-3 py-2 text-xs focus:border-emerald-600 focus:outline-none" required>
        <p class="mt-1 text-[11px] text-slate-500">Ao alterar a data, a chamada já salva para esse dia é carregada automaticamente.</p>
        </div>
        </div>
        <div class="overflow-x-auto">
        <table class="min-w-full divide-y divide-slate-200 text-left text-sm">
        <thead class="bg-slate-50 text-xs font-semibold uppercase text-slate-600">
        <tr>
        <th scope="col" class="px-4 py-3">ID Aluno</th>
        <th scope="col" class="px-4 py-3">Nome do Aluno</th>
        <th scope="col" class="px-4 py-3">Situação Atual</th>
        <th scope="col" class="px-4 py-3 text-center">Status da Presença</th>
        </tr>
        </thead>
        <tbody class="divide-y divide-slate-100 text-slate-700">
 @forelse ($turmaSelecionada->alunos as $aluno)
 @php
 $registroSalvo = $frequenciasExistentes->get($aluno->id);
 $statusSelecionado = old("frequencias.{$aluno->id}", $registroSalvo?->status ?? 'presente');
 @endphp
 <tr class="hover:bg-slate-50/70">
        <td class="whitespace-nowrap px-4 py-3 font-mono text-xs">{{ $aluno->identificador_unico }}</td>
        <td class="whitespace-nowrap px-4 py-3 font-medium text-slate-900">{{ $aluno->nome }}</td>
        <td class="whitespace-nowrap px-4 py-3">
 @if ($registroSalvo)
 @if ($registroSalvo->status === 'presente')
 <span class="inline-flex rounded-full bg-emerald-100 px-2 py-0.5 text-xs font-semibold text-emerald-800">Salvo: Presente</span>
 @elseif ($registroSalvo->status === 'falta')
 <span class="inline-flex rounded-full bg-red-100 px-2 py-0.5 text-xs font-semibold text-red-800">Salvo: Falta</span>
 @else
 <span class="inline-flex rounded-full bg-amber-100 px-2 py-0.5 text-xs font-semibold text-amber-800">Salvo: Justificada</span>
 @endif
 @else
 <span class="text-xs text-slate-400 italic">Não lançada</span>
 @endif
 </td>
        <td class="whitespace-nowrap px-4 py-3 text-center">
        <div class="inline-flex items-center gap-4 text-xs font-medium">
        <label class="flex items-center gap-1.5 cursor-pointer text-emerald-800">
        <input type="radio" name="frequencias[{{ $aluno->id }}]" value="presente" {{ $statusSelecionado === 'presente' ? 'checked' : '' }}
 class="text-emerald-600 focus:ring-emerald-500">
        <span>Presente</span>
        </label>
        <label class="flex items-center gap-1.5 cursor-pointer text-red-800">
        <input type="radio" name="frequencias[{{ $aluno->id }}]" value="falta" {{ $statusSelecionado === 'falta' ? 'checked' : '' }}
 class="text-red-600 focus:ring-red-500">
        <span>Falta</span>
        </label>
        <label class="flex items-center gap-1.5 cursor-pointer text-amber-800">
        <input type="radio" name="frequencias[{{ $aluno->id }}]" value="justificada" {{ $statusSelecionado === 'justificada' ? 'checked' : '' }}
 class="text-amber-600 focus:ring-amber-500">
        <span>Justificada</span>
        </label>
        </div>
        </td>
        </tr>
 @empty
 <tr>
        <td colspan="4" class="px-4 py-6 text-center text-slate-500">
 Nenhum aluno matriculado nesta turma para chamada.
 </td>
        </tr>
 @endforelse
 </tbody>
        </table>
        </div>
        <div class="flex items-center gap-3 border-t border-slate-200 pt-5">
        <button type="submit"
 class="rounded-md bg-emerald-700 px-5 py-2 text-sm font-semibold text-white hover:bg-emerald-800 transition-colors shadow-xs">
 Salvar Chamada de Frequência
 </button>
        </div>
        </form>
 @endif
 </section>
@stop
