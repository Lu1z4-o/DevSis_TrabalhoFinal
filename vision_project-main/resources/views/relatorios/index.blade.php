@extends('main')
@section('titulo', 'Painel Executivo dos Sócios & Relatórios Gerenciais')
@section('conteudo')
 <section class="space-y-8">
        <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
        <div>
        <span class="inline-flex items-center rounded-full bg-amber-100 px-2.5 py-0.5 text-xs font-bold text-amber-900 border border-amber-300"> Controle Administrativo Unificado dos Sócios
 </span>
        <h1 class="text-3xl font-black text-slate-900 mt-1">Relatórios Gerenciais & Balanço Consolidado</h1>
        <p class="text-sm text-slate-500">Métricas consolidadas de faturamento, inadimplência, evasão de alunos e balanço geral.</p>
        </div>
        <div class="flex flex-wrap items-center gap-2">
        <a href="{{ route('relatorios.pdf.alunos') }}" target="_blank"
 class="inline-flex items-center rounded-md border border-slate-300 bg-white px-3 py-2 text-xs font-semibold text-slate-700 hover:bg-slate-50 transition-colors shadow-xs">
 PDF Alunos
 </a>
        <a href="{{ route('relatorios.pdf.mensalidades') }}" target="_blank"
 class="inline-flex items-center rounded-md border border-slate-300 bg-white px-3 py-2 text-xs font-semibold text-slate-700 hover:bg-slate-50 transition-colors shadow-xs">
 PDF Mensalidades
 </a>
        <a href="{{ route('relatorios.pdf.boletim') }}" target="_blank"
 class="inline-flex items-center rounded-md border border-slate-300 bg-white px-3 py-2 text-xs font-semibold text-slate-700 hover:bg-slate-50 transition-colors shadow-xs">
 PDF Boletim
 </a>
        <a href="{{ route('relatorios.pdf.calendario_aulas') }}" target="_blank"
 class="inline-flex items-center rounded-md border border-slate-300 bg-white px-3 py-2 text-xs font-semibold text-slate-700 hover:bg-slate-50 transition-colors shadow-xs">
 PDF Calendário de Aulas
 </a>
        <a href="{{ route('despesa.create') }}"
 class="inline-flex items-center rounded-md bg-emerald-700 px-4 py-2 text-sm font-semibold text-white hover:bg-emerald-800 transition-colors shadow-xs">
        <svg class="size-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" /></svg>
 Lançar Despesa / Compra
 </a>
        </div>
        </div>
        <!-- Cards dos 4 Pilares do Balanço Gerencial -->
        <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-4">
        <!-- Faturamento -->
        <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-xs">
        <span class="text-xs font-bold uppercase tracking-wider text-slate-400">Faturamento Líquido</span>
        <div class="mt-2 text-2xl font-black text-emerald-700">R$ {{ number_format($totalFaturamento, 2, ',', '.') }}</div>
        <div class="mt-2 text-xs text-slate-500 font-medium">Receita já quitada por alunos via PIX e Boletos.</div>
        </div>
        <!-- Inadimplência -->
        <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-xs">
        <span class="text-xs font-bold uppercase tracking-wider text-slate-400">Inadimplência</span>
        <div class="mt-2 flex items-baseline gap-2">
        <span class="text-2xl font-black text-red-700">R$ {{ number_format($totalInadimplencia, 2, ',', '.') }}</span>
        <span class="text-xs font-bold text-red-600">({{ $taxaInadimplencia }}%)</span>
        </div>
        <div class="mt-2 text-xs text-slate-500 font-medium">Cobranças vencidas e não pagas.</div>
        </div>
        <!-- Evasão Escolar -->
        <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-xs">
        <span class="text-xs font-bold uppercase tracking-wider text-slate-400">Índice de Evasão</span>
        <div class="mt-2 flex items-baseline gap-2">
        <span class="text-2xl font-black text-amber-700">{{ $taxaEvasao }}%</span>
        <span class="text-xs font-bold text-slate-500">({{ $totalAlunosCancelados }} cancelados)</span>
        </div>
        <div class="mt-2 text-xs text-slate-500 font-medium">{{ $totalAlunosAtivos }} estudantes ativos matriculados.</div>
        </div>
        <!-- Saldo Operacional -->
        <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-xs">
        <span class="text-xs font-bold uppercase tracking-wider text-slate-400">Balanço Geral da Empresa</span>
        <div class="mt-2 text-2xl font-black {{ $saldoGeral >= 0 ? 'text-emerald-700' : 'text-red-700' }}">
 R$ {{ number_format($saldoGeral, 2, ',', '.') }}
 </div>
        <div class="mt-2 text-xs text-slate-500 font-medium">Despesas totais: R$ {{ number_format($totalDespesas, 2, ',', '.') }}</div>
        </div>
        </div>
        <!-- Gráficos Dinâmicos com Dados do Banco (Barras, Rosca e Pizza Percentual) -->
        <div class="grid gap-8 lg:grid-cols-3">
        <!-- Gráfico 1: Barras (Alunos por Turma de Idioma) -->
        <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-xs space-y-4">
        <div class="border-b border-slate-100 pb-3 flex items-center justify-between">
        <div>
        <h2 class="text-base font-bold text-slate-900">Alunos por Turma de Idioma</h2>
        <p class="text-xs text-slate-500">Gráfico de Barras alimentado pelas tabelas turmas e alunos.</p>
        </div>
        <span class="rounded bg-emerald-50 px-2 py-0.5 text-[11px] font-semibold text-emerald-800">Barras</span>
        </div>
        <div class="relative h-64">
 {!! $chartTurmas->container() !!}
        </div>
        </div>
        <!-- Gráfico 2: Rosca / Doughnut (Mensalidades por Status em R$) -->
        <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-xs space-y-4">
        <div class="border-b border-slate-100 pb-3 flex items-center justify-between">
        <div>
        <h2 class="text-base font-bold text-slate-900">Mensalidades por Status (R$)</h2>
        <p class="text-xs text-slate-500">Gráfico de Rosca gerado a partir da tabela mensalidades.</p>
        </div>
        <span class="rounded bg-indigo-50 px-2 py-0.5 text-[11px] font-semibold text-indigo-800">Rosca</span>
        </div>
        <div class="relative h-64 flex items-center justify-center">
 {!! $chartMensalidades->container() !!}
        </div>
        </div>
        <!-- Gráfico 3: Pizza (Percentual de Mensalidades: Pago, Pendente e Atrasado) -->
        <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-xs space-y-4">
        <div class="border-b border-slate-100 pb-3 flex items-center justify-between">
        <div>
        <h2 class="text-base font-bold text-slate-900">Percentual das Mensalidades (%)</h2>
        <p class="text-xs text-slate-500">Pago ({{ $percentuaisMensalidades['pago'] }}%), Pendente ({{ $percentuaisMensalidades['pendente'] }}%), Atrasado ({{ $percentuaisMensalidades['atrasado'] }}%).</p>
        </div>
        <span class="rounded bg-amber-50 px-2 py-0.5 text-[11px] font-semibold text-amber-800">Pizza (%)</span>
        </div>
        <div class="relative h-64 flex items-center justify-center">
 {!! $chartMensalidadesPercentual->container() !!}
        </div>
        </div>
        </div>
        <!-- Gráficos e Detalhamento de Faturamento x Despesas -->
        <div class="grid gap-8 lg:grid-cols-2">
        <!-- Balanço de Receitas x Despesas -->
        <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-xs space-y-4">
        <div class="border-b border-slate-100 pb-3 flex items-center justify-between">
        <h2 class="text-base font-bold text-slate-900">Demonstrativo de Resultado do Exercício (DRE)</h2>
        <span class="text-xs text-slate-400 font-mono">Balanço Consolidado</span>
        </div>
        <div class="space-y-3 text-sm">
        <div class="flex justify-between py-2 border-b border-slate-50">
        <span class="font-medium text-slate-700">(+) Receitas de Mensalidades Recebidas</span>
        <span class="font-bold text-emerald-700">R$ {{ number_format($totalFaturamento, 2, ',', '.') }}</span>
        </div>
        <div class="flex justify-between py-2 border-b border-slate-50 text-slate-600">
        <span>(-) Compras de Insumos Didáticos e Operacionais</span>
        <span class="font-semibold text-red-600">R$ {{ number_format($totalInsumos, 2, ',', '.') }}</span>
        </div>
        <div class="flex justify-between py-2 border-b border-slate-50 text-slate-600">
        <span>(-) Manutenções de Infraestrutura</span>
        <span class="font-semibold text-red-600">R$ {{ number_format($totalManutencoes, 2, ',', '.') }}</span>
        </div>
        <div class="flex justify-between py-3 border-t-2 border-slate-200 text-base font-black">
        <span class="text-slate-900">(=) Resultado Líquido Operacional</span>
        <span class="{{ $saldoGeral >= 0 ? 'text-emerald-700' : 'text-red-700' }}">R$ {{ number_format($saldoGeral, 2, ',', '.') }}</span>
        </div>
        </div>
        <!-- Barra Visual de Balanço -->
        <div class="pt-2">
        <span class="text-xs font-semibold text-slate-500 uppercase tracking-wide">Composição Visual Financeira</span>
 @php
 $somaAbs = max(1, $totalFaturamento + $totalDespesas);
 $percRec = round(($totalFaturamento / $somaAbs) * 100);
 $percDesp = 100 - $percRec;
 @endphp
 <div class="mt-2 h-4 w-full rounded-full bg-slate-100 overflow-hidden flex">
        <div class="bg-emerald-600 h-full" style="width: {{ $percRec }}%" title="Receitas: {{ $percRec }}%"></div>
        <div class="bg-red-500 h-full" style="width: {{ $percDesp }}%" title="Despesas: {{ $percDesp }}%"></div>
        </div>
        <div class="mt-2 flex justify-between text-[11px] text-slate-500">
        <span class="text-emerald-700 font-semibold">&bull; Receitas: {{ $percRec }}%</span>
        <span class="text-red-700 font-semibold">&bull; Despesas Operacionais: {{ $percDesp }}%</span>
        </div>
        </div>
        </div>
        <!-- Auditoria LGPD e Evasão Escolar -->
        <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-xs space-y-4">
        <div class="border-b border-slate-100 pb-3 flex items-center justify-between">
        <h2 class="text-base font-bold text-slate-900">Auditoria LGPD & Retenção de Estudantes</h2>
        <span class="text-xs font-semibold text-emerald-800 bg-emerald-50 px-2 py-0.5 rounded"> Conforme</span>
        </div>
        <div class="space-y-4">
        <div class="rounded-xl border border-slate-200 bg-slate-50 p-4 space-y-2">
        <span class="text-xs font-bold uppercase text-slate-700">Relatório de Auditoria de Dados Pessoais (LGPD)</span>
        <p class="text-xs text-slate-600 leading-relaxed">
 O sistema aplica a regra de negócio para anonimizar todos os dados pessoais (PII) de usuários e ex-alunos inativos há mais de 365 dias, preservando apenas dados numéricos e agregados para fins fiscais e balanço.
 </p>
        <div class="pt-1 flex items-center justify-between text-xs font-semibold">
        <span class="text-slate-700">Cadastros anonimizados pela rotina:</span>
        <span class="text-emerald-800 font-mono">{{ $totalAnonimizados }} registros</span>
        </div>
        </div>
        <div class="rounded-xl border border-slate-200 bg-slate-50 p-4 space-y-2">
        <span class="text-xs font-bold uppercase text-slate-700">Diagnóstico de Evasão de Alunos</span>
        <p class="text-xs text-slate-600 leading-relaxed">
 Acompanhamento de matrículas ativas versus canceladas com interrupção programada de cobranças para evitar cobranças indevidas.
 </p>
        <div class="pt-1 flex items-center justify-between text-xs font-semibold">
        <span class="text-slate-700">Taxa de Evasão Atual:</span>
        <span class="text-amber-800 font-mono">{{ $taxaEvasao }}%</span>
        </div>
        </div>
        </div>
        </div>
        </div>
        <!-- Tabela de Despesas: Compras de Insumos e Manutenções -->
        <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-xs space-y-4">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2 border-b border-slate-100 pb-3">
        <div>
        <h2 class="text-lg font-bold text-slate-900">Registro de Compras, Insumos e Manutenções da Infraestrutura</h2>
        <p class="text-xs text-slate-500">Controle das saídas financeiras da escola para fins de balanço patrimonial.</p>
        </div>
        <a href="{{ route('despesa.create') }}" class="text-xs font-semibold text-emerald-800 hover:underline">
 + Adicionar nova despesa
 </a>
        </div>
        <form action="{{ route('despesa.search') }}" method="post"
 class="grid gap-3 rounded-md border border-slate-200 bg-slate-50/70 p-4 md:grid-cols-[1fr_2fr_auto_auto] md:items-end">
 @csrf
 <div>
        <label for="busca_tipo" class="block text-xs font-semibold uppercase text-slate-600">Buscar por</label>
        <select id="busca_tipo" name="tipo"
 class="mt-1 block w-full rounded-md border border-slate-300 bg-white px-3 py-2 text-xs focus:border-emerald-600 focus:outline-none">
        <option value="descricao" {{ ($buscaTipo ?? 'descricao') === 'descricao' ? 'selected' : '' }}>Descrição</option>
        <option value="fornecedor" {{ ($buscaTipo ?? '') === 'fornecedor' ? 'selected' : '' }}>Fornecedor / Prestador</option>
        <option value="tipo" {{ ($buscaTipo ?? '') === 'tipo' ? 'selected' : '' }}>Tipo (Insumo / Manutenção)</option>
        </select>
        </div>
        <div>
        <label for="busca_valor" class="block text-xs font-semibold uppercase text-slate-600">Pesquisar no Balanço</label>
        <input type="text" id="busca_valor" name="valor" value="{{ $buscaValor ?? '' }}" placeholder="Ex: Headsets, AudioTech, manutenção..."
 class="mt-1 block w-full rounded-md border border-slate-300 bg-white px-3 py-2 text-xs focus:border-emerald-600 focus:outline-none">
        </div>
        <button type="submit"
 class="rounded-md border border-slate-300 bg-white px-4 py-2 text-xs font-semibold text-slate-700 hover:bg-slate-100 transition-colors">
 Buscar
 </button>
        <a href="{{ route('relatorios.index') }}"
 class="rounded-md px-3 py-2 text-xs font-medium text-slate-600 hover:text-slate-900 text-center">
 Limpar
 </a>
        </form>
        <div class="overflow-x-auto">
        <table class="min-w-full divide-y divide-slate-200 text-left text-sm">
        <thead class="bg-slate-50 text-xs font-semibold uppercase text-slate-600">
        <tr>
        <th scope="col" class="px-4 py-3">Data</th>
        <th scope="col" class="px-4 py-3">Tipo de Despesa</th>
        <th scope="col" class="px-4 py-3">Descrição do Item / Serviço</th>
        <th scope="col" class="px-4 py-3">Qtd</th>
        <th scope="col" class="px-4 py-3">Fornecedor / Prestador</th>
        <th scope="col" class="px-4 py-3">Valor Pago</th>
        <th scope="col" class="px-4 py-3 text-right">Ações</th>
        </tr>
        </thead>
        <tbody class="divide-y divide-slate-100 text-slate-700">
 @forelse ($despesas as $desp)
 <tr class="hover:bg-slate-50/70">
        <td class="whitespace-nowrap px-4 py-3 text-xs">{{ $desp->data_registro ? $desp->data_registro->format('d/m/Y') : '-' }}</td>
        <td class="whitespace-nowrap px-4 py-3">
 @if ($desp->tipo === 'insumo')
 <span class="inline-flex rounded-full bg-blue-100 px-2 py-0.5 text-xs font-semibold text-blue-800">
 Insumo Didático
 </span>
 @else
 <span class="inline-flex rounded-full bg-orange-100 px-2 py-0.5 text-xs font-semibold text-orange-800">
 Manutenção
 </span>
 @endif
 </td>
        <td class="px-4 py-3 font-medium text-slate-900">
        <div>{{ $desp->descricao }}</div>
 @if ($desp->observacoes)
 <div class="text-xs text-slate-500 truncate max-w-xs">{{ $desp->observacoes }}</div>
 @endif
 </td>
        <td class="whitespace-nowrap px-4 py-3 text-xs font-mono">{{ $desp->quantidade }}</td>
        <td class="whitespace-nowrap px-4 py-3 text-xs">{{ $desp->fornecedor ?: 'Não informado' }}</td>
        <td class="whitespace-nowrap px-4 py-3 font-bold text-slate-900">
 R$ {{ number_format($desp->valor, 2, ',', '.') }}
 </td>
        <td class="whitespace-nowrap px-4 py-3 text-right">
        <div class="inline-flex items-center gap-2">
        <a href="{{ route('despesa.edit', $desp) }}"
 class="rounded-md border border-amber-300 px-3 py-1.5 text-xs font-medium text-amber-900 hover:bg-amber-50 transition-colors">
 Editar
 </a>
        <form action="{{ route('despesa.destroy', $desp) }}" method="post" class="inline">
 @csrf
 @method('DELETE')
 <button type="submit" class="rounded-md border border-red-300 px-3 py-1.5 text-xs font-medium text-red-800 hover:bg-red-50 transition-colors" onclick="return confirm('Deseja excluir esta despesa?')">
 Excluir
 </button>
        </form>
        </div>
        </td>
        </tr>
 @empty
 <tr>
        <td colspan="7" class="px-4 py-8 text-center text-slate-500">
 Nenhuma despesa ou compra de insumos registrada.
 </td>
        </tr>
 @endforelse
 </tbody>
        </table>
        </div>
        </div>
        </section>
        <script src="{{ $chartTurmas->cdn() }}"></script>
 {!! $chartTurmas->script() !!}
 {!! $chartMensalidades->script() !!}
 {!! $chartMensalidadesPercentual->script() !!}
@stop
