@extends('main')
@section('titulo', 'Histórico Financeiro & Mensalidades')
@section('conteudo')
 <section class="space-y-6">
        <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
        <div>
        <h1 class="text-2xl font-semibold text-slate-900">Histórico Financeiro & Mensalidades</h1>
        <p class="text-sm text-slate-500 mt-1">Controle de pagamentos, cobranças por PIX, boletos e descontos de fidelidade.</p>
        </div>
        <div class="flex flex-wrap items-center gap-2">
        <a href="{{ route('relatorios.pdf.mensalidades') }}" target="_blank"
 class="inline-flex items-center justify-center rounded-md border border-slate-300 bg-white px-3 py-2 text-xs font-semibold text-slate-700 hover:bg-slate-50 transition-colors shadow-xs">
 Relatório PDF
 </a>
        <a href="{{ route('mensalidade.create') }}"
 class="inline-flex items-center justify-center rounded-md bg-emerald-700 px-4 py-2 text-sm font-medium text-white hover:bg-emerald-800 transition-colors shadow-xs">
        <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
        </svg>
 Nova mensalidade / cobrança
 </a>
        </div>
        </div>
        <!-- Cards de Resumo Financeiro Geral -->
        <div class="grid gap-4 sm:grid-cols-3">
        <div class="rounded-xl border border-emerald-200 bg-emerald-50/60 p-5 shadow-xs">
        <span class="text-xs font-semibold text-emerald-800 uppercase tracking-wide">Total Recebido (Pago)</span>
        <div class="mt-2 text-2xl font-extrabold text-emerald-950">R$ {{ number_format($totais['recebido'], 2, ',', '.') }}</div>
        </div>
        <div class="rounded-xl border border-amber-200 bg-amber-50/60 p-5 shadow-xs">
        <span class="text-xs font-semibold text-amber-800 uppercase tracking-wide">Total Pendente</span>
        <div class="mt-2 text-2xl font-extrabold text-amber-950">R$ {{ number_format($totais['pendente'], 2, ',', '.') }}</div>
        </div>
        <div class="rounded-xl border border-red-200 bg-red-50/60 p-5 shadow-xs">
        <span class="text-xs font-semibold text-red-800 uppercase tracking-wide">Total em Atraso (Inadimplência)</span>
        <div class="mt-2 text-2xl font-extrabold text-red-950">R$ {{ number_format($totais['atrasado'], 2, ',', '.') }}</div>
        </div>
        </div>
        <!-- Gráfico Larapex: Percentual de Mensalidades (Pago, Pendente e Atrasado) -->
        <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-xs space-y-4">
        <div class="border-b border-slate-100 pb-3 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2">
        <div>
        <h2 class="text-base font-bold text-slate-900">Distribuição Percentual das Mensalidades (%)</h2>
        <p class="text-xs text-slate-500">Percentual de cobranças pagas, pendentes e em atraso (total de {{ $percentuaisMensalidades['total'] }} registro(s)).</p>
        </div>
        <div class="flex flex-wrap items-center gap-2 text-xs font-semibold">
        <span class="rounded-full bg-emerald-100 px-2.5 py-0.5 text-emerald-800">Pago: {{ $percentuaisMensalidades['pago'] }}%</span>
        <span class="rounded-full bg-amber-100 px-2.5 py-0.5 text-amber-900">Pendente: {{ $percentuaisMensalidades['pendente'] }}%</span>
        <span class="rounded-full bg-red-100 px-2.5 py-0.5 text-red-800">Atrasado: {{ $percentuaisMensalidades['atrasado'] }}%</span>
        </div>
        </div>
        <div class="relative h-64 flex items-center justify-center">
 {!! $chartMensalidadesPercentual->container() !!}
        </div>
        </div>
        <!-- Filtros Rápidos de Status e Pesquisa -->
        <div class="flex flex-wrap items-center justify-between gap-4 rounded-md border border-slate-200 bg-white p-4 shadow-xs">
        <div class="flex flex-wrap items-center gap-2">
        <span class="text-xs font-semibold text-slate-500 uppercase tracking-wide mr-1">Status:</span>
        <a href="{{ route('mensalidade.index') }}"
 class="rounded-full px-3 py-1 text-xs font-medium transition-colors {{ empty($statusFiltro) ? 'bg-slate-900 text-white' : 'bg-slate-100 text-slate-700 hover:bg-slate-200' }}">
 Todos
 </a>
        <a href="{{ route('mensalidade.index', ['status' => 'pago']) }}"
 class="rounded-full px-3 py-1 text-xs font-medium transition-colors {{ $statusFiltro === 'pago' ? 'bg-emerald-700 text-white' : 'bg-emerald-100 text-emerald-800 hover:bg-emerald-200' }}">
 Pago
 </a>
        <a href="{{ route('mensalidade.index', ['status' => 'pendente']) }}"
 class="rounded-full px-3 py-1 text-xs font-medium transition-colors {{ $statusFiltro === 'pendente' ? 'bg-amber-700 text-white' : 'bg-amber-100 text-amber-900 hover:bg-amber-200' }}">
 Pendente
 </a>
        <a href="{{ route('mensalidade.index', ['status' => 'atrasado']) }}"
 class="rounded-full px-3 py-1 text-xs font-medium transition-colors {{ $statusFiltro === 'atrasado' ? 'bg-red-700 text-white' : 'bg-red-100 text-red-800 hover:bg-red-200' }}">
 Atrasado
 </a>
        </div>
        <form action="{{ route('mensalidade.search') }}" method="post" class="flex items-center gap-2">
 @csrf
 <select name="tipo" class="rounded-md border border-slate-300 bg-white px-2 py-1.5 text-xs">
        <option value="aluno_nome">Aluno</option>
        <option value="aluno_cpf">CPF</option>
        <option value="mes_referencia">Mês Ref.</option>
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
        <th scope="col" class="px-4 py-3">#</th>
        <th scope="col" class="px-4 py-3">Aluno</th>
        <th scope="col" class="px-4 py-3">Mês Ref.</th>
        <th scope="col" class="px-4 py-3">Vencimento</th>
        <th scope="col" class="px-4 py-3">Valor Original</th>
        <th scope="col" class="px-4 py-3">Desconto</th>
        <th scope="col" class="px-4 py-3">Valor Final</th>
        <th scope="col" class="px-4 py-3">Status</th>
        <th scope="col" class="px-4 py-3 text-right">Ações</th>
        </tr>
        </thead>
        <tbody class="divide-y divide-slate-100 text-slate-700">
 @forelse ($dados as $item)
 <tr class="hover:bg-slate-50/70 transition-colors">
        <th scope="row" class="whitespace-nowrap px-4 py-3 font-medium text-slate-900">{{ $item->id }}</th>
        <td class="whitespace-nowrap px-4 py-3 font-medium text-slate-900">
        <div>{{ $item->aluno_nome }}</div>
        <div class="text-[11px] text-slate-400">CPF: {{ $item->aluno_cpf }}</div>
        </td>
        <td class="whitespace-nowrap px-4 py-3 font-mono text-xs">{{ $item->mes_referencia }}</td>
        <td class="whitespace-nowrap px-4 py-3">{{ $item->data_vencimento ? $item->data_vencimento->format('d/m/Y') : '-' }}</td>
        <td class="whitespace-nowrap px-4 py-3 text-slate-500">R$ {{ number_format($item->valor_original, 2, ',', '.') }}</td>
        <td class="whitespace-nowrap px-4 py-3">
 @if ($item->desconto > 0)
 <span class="text-xs text-emerald-700 font-semibold">- R$ {{ number_format($item->desconto, 2, ',', '.') }}</span>
 @if ($item->desconto_motivo)
 <div class="text-[10px] text-slate-400 truncate max-w-[120px]">{{ $item->desconto_motivo }}</div>
 @endif
 @else
 <span class="text-slate-400 text-xs">-</span>
 @endif
 </td>
        <td class="whitespace-nowrap px-4 py-3 font-bold text-slate-900">
 R$ {{ number_format($item->valor_final, 2, ',', '.') }}
 </td>
        <td class="whitespace-nowrap px-4 py-3">
 @php
 $badges = [
 'pago' => 'bg-emerald-100 text-emerald-800',
 'pendente' => 'bg-amber-100 text-amber-900',
 'atrasado' => 'bg-red-100 text-red-800',
 ];
 $rotulos = [
 'pago' => 'Pago',
 'pendente' => 'Pendente',
 'atrasado' => 'Atrasado',
 ];
 @endphp
 <span class="inline-flex rounded-full px-2.5 py-0.5 text-xs font-semibold {{ $badges[$item->status] ?? 'bg-slate-100 text-slate-700' }}">
 {{ $rotulos[$item->status] ?? ucfirst($item->status) }}
 </span>
        </td>
        <td class="whitespace-nowrap px-4 py-3 text-right">
        <div class="inline-flex items-center gap-2">
        <a class="rounded-md bg-emerald-700 px-3 py-1.5 text-xs font-semibold text-white hover:bg-emerald-800 shadow-xs"
 href="{{ route('mensalidade.show', $item) }}">
 {{ $item->status === 'pago' ? 'Comprovante' : 'Pagar PIX / Boleto' }}
 </a>
        <form action="{{ route('mensalidade.destroy', $item) }}" method="post" class="inline">
 @csrf
 @method('DELETE')
 <button type="submit"
 class="rounded-md border border-red-300 px-2 py-1.5 text-xs font-medium text-red-800 hover:bg-red-50"
 onclick="return confirm('Deseja remover esta cobrança?')">Excluir</button>
        </form>
        </div>
        </td>
        </tr>
 @empty
 <tr>
        <td colspan="9" class="px-4 py-8 text-center text-slate-500">
 Nenhuma mensalidade encontrada.
 </td>
        </tr>
 @endforelse
 </tbody>
        </table>
        </div>
        </section>
        <script src="{{ $chartMensalidadesPercentual->cdn() }}"></script>
 {!! $chartMensalidadesPercentual->script() !!}
@stop
