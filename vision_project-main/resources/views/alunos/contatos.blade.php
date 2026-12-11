@extends('main')
@section('titulo', 'Relação de Contatos por Turma')
@section('conteudo')
 <section class="space-y-6">
        <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
        <div>
        <h1 class="text-2xl font-semibold text-slate-900">Relação de Contatos por Turma</h1>
        <p class="text-sm text-slate-500 mt-1">Listagem completa de contatos dos alunos e seus responsáveis, obrigatoriamente dividida por turma.</p>
        </div>
        <a href="{{ route('aluno.index') }}"
 class="inline-flex items-center rounded-md border border-slate-300 bg-white px-3 py-2 text-xs font-semibold text-slate-700 hover:bg-slate-50 shadow-xs">
 &larr; Voltar para Alunos
 </a>
        </div>
        <!-- Seletor de Turma Obrigatório -->
        <div class="flex items-center gap-3 overflow-x-auto pb-2 border-b border-slate-200">
 @foreach ($turmas as $turma)
 <a href="{{ route('aluno.contatos_por_turma', ['turma_id' => $turma->id]) }}"
 class="whitespace-nowrap rounded-lg px-4 py-2 text-xs font-semibold transition-all shadow-xs {{ ($turmaSelecionada?->id == $turma->id) ? 'bg-emerald-800 text-white ring-2 ring-emerald-600' : 'bg-white text-slate-700 border border-slate-200 hover:bg-slate-50' }}">
 {{ $turma->nome }}
 <span class="ml-1.5 rounded-full px-1.5 py-0.2 {{ ($turmaSelecionada?->id == $turma->id) ? 'bg-emerald-600 text-white' : 'bg-slate-100 text-slate-600' }}">
 {{ $turma->alunos->count() }}
 </span>
        </a>
 @endforeach
 </div>

 @if ($turmaSelecionada)
 <div class="rounded-xl border border-slate-200 bg-white p-6 shadow-xs space-y-4">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2 border-b border-slate-100 pb-3">
        <div>
        <h2 class="text-lg font-bold text-slate-900">{{ $turmaSelecionada->nome }}</h2>
        <span class="text-xs text-slate-500">Turno: {{ ucfirst($turmaSelecionada->turno ?? '-') }} &bull; Sala: {{ $turmaSelecionada->sala ?: 'Não definida' }}</span>
        </div>
        <span class="text-xs font-medium text-emerald-800 bg-emerald-50 px-2.5 py-1 rounded border border-emerald-200">
 {{ $turmaSelecionada->alunos->count() }} aluno(s) alocado(s)
 </span>
        </div>
        <div class="overflow-x-auto">
        <table class="min-w-full divide-y divide-slate-200 text-left text-sm">
        <thead class="bg-slate-50 text-xs font-semibold uppercase text-slate-600">
        <tr>
        <th scope="col" class="px-4 py-3">ID Aluno</th>
        <th scope="col" class="px-4 py-3">Aluno</th>
        <th scope="col" class="px-4 py-3">Telefone do Aluno</th>
        <th scope="col" class="px-4 py-3">Responsável Legal</th>
        <th scope="col" class="px-4 py-3">Telefone do Responsável</th>
        <th scope="col" class="px-4 py-3">E-mail do Responsável</th>
        <th scope="col" class="px-4 py-3">Status</th>
        </tr>
        </thead>
        <tbody class="divide-y divide-slate-100 text-slate-700">
 @forelse ($turmaSelecionada->alunos as $aluno)
 <tr class="hover:bg-slate-50/70">
        <td class="whitespace-nowrap px-4 py-3 font-mono text-xs">{{ $aluno->identificador_unico }}</td>
        <td class="whitespace-nowrap px-4 py-3 font-medium text-slate-900">{{ $aluno->nome }}</td>
        <td class="whitespace-nowrap px-4 py-3">
 @if ($aluno->telefone)
 <a href="tel:{{ $aluno->telefone }}" class="text-emerald-700 hover:underline">{{ $aluno->telefone }}</a>
 @else
 <span class="text-slate-400">-</span>
 @endif
 </td>
        <td class="whitespace-nowrap px-4 py-3">
 {{ $aluno->nome_responsavel ?: 'Não informado' }}
 @if ($aluno->parentesco_responsavel)
 <span class="text-xs text-slate-400">({{ $aluno->parentesco_responsavel }})</span>
 @endif
 </td>
        <td class="whitespace-nowrap px-4 py-3">
 @if ($aluno->telefone_responsavel)
 <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $aluno->telefone_responsavel) }}" target="_blank" class="inline-flex items-center gap-1 font-medium text-emerald-700 hover:underline">
        <span>{{ $aluno->telefone_responsavel }}</span>
        <svg class="w-3.5 h-3.5 text-emerald-600" fill="currentColor" viewBox="0 0 24 24"><path d="M12.031 6.172c-3.181 0-5.767 2.586-5.768 5.766-.001 1.298.38 2.27 1.019 3.287l-.582 2.128 2.182-.573c.978.58 1.911.928 3.145.929 3.178 0 5.767-2.587 5.768-5.766.001-3.187-2.575-5.77-5.764-5.771zm3.392 8.244c-.144.405-.837.774-1.17.824-.299.045-.677.063-1.092-.069-.252-.08-.575-.187-.988-.365-1.739-.751-2.874-2.502-2.961-2.617-.087-.116-.708-.94-.708-1.793s.448-1.273.607-1.446c.159-.173.346-.217.462-.217l.332.007c.106.005.249-.04.39.298.144.347.491 1.2.534 1.287.043.087.072.188.014.304-.058.116-.087.188-.173.289l-.26.304c-.087.086-.177.18-.076.354.101.174.449.741.964 1.201.662.591 1.221.774 1.394.86.174.086.275.073.376-.044.101-.116.433-.506.549-.68.116-.173.231-.145.39-.087s1.011.477 1.184.564.289.13.332.202c.043.073.043.419-.101.824z"/></svg>
        </a>
 @else
 <span class="text-slate-400">-</span>
 @endif
 </td>
        <td class="whitespace-nowrap px-4 py-3">
 {{ $aluno->email_responsavel ?: '-' }}
 </td>
        <td class="whitespace-nowrap px-4 py-3">
 @if ($aluno->status_matricula === 'ativa')
 <span class="inline-flex rounded-full px-2 py-0.5 text-[11px] font-semibold bg-emerald-100 text-emerald-800">
 Ativo
 </span>
 @else
 <span class="inline-flex rounded-full px-2 py-0.5 text-[11px] font-semibold bg-red-100 text-red-800">
 Cancelado
 </span>
 @endif
 </td>
        </tr>
 @empty
 <tr>
        <td colspan="7" class="px-4 py-6 text-center text-slate-500">
 Nenhum aluno matriculado nesta turma até o momento.
 </td>
        </tr>
 @endforelse
 </tbody>
        </table>
        </div>
        </div>
 @endif
 </section>
@stop
