@extends('main')
@section('titulo', 'Nova Mensalidade / Cobrança')
@section('conteudo')
 <section class="mx-auto max-w-2xl space-y-6">
        <div>
        <h1 class="text-2xl font-semibold text-slate-900">Gerar Nova Mensalidade / Cobrança</h1>
        <p class="text-sm text-slate-500 mt-1">Lançamento de mensalidade com aplicação de descontos e fidelidade.</p>
        </div>
        <form action="{{ route('mensalidade.store') }}" method="post"
 class="space-y-5 rounded-md border border-slate-200 bg-white p-6 shadow-xs">
 @csrf

 <!-- Seleção rápida de Aluno cadastrado se houver -->
 @if ($alunos->isNotEmpty())
 <div>
        <label for="select_aluno" class="block text-sm font-medium text-slate-700">Preenchimento Rápido com Aluno Cadastrado</label>
        <select id="select_aluno"
 onchange="if(this.value){ const [nome, cpf] = this.value.split('|'); document.getElementById('aluno_nome').value = nome; document.getElementById('aluno_cpf').value = cpf; }"
 class="mt-1 block w-full rounded-md border border-slate-300 bg-white px-3 py-2 text-sm focus:border-emerald-600 focus:outline-none focus:ring-2 focus:ring-emerald-600/20">
        <option value="">Selecione um aluno para preencher...</option>
 @foreach ($alunos as $aluno)
 <option value="{{ $aluno->nome }}|{{ $aluno->cpf }}">
 {{ $aluno->nome }} (CPF: {{ $aluno->cpf }}) - {{ $aluno->turma?->nome ?? 'Sem turma' }}
 </option>
 @endforeach
 </select>
        </div>
 @endif

 <div class="grid gap-4 sm:grid-cols-2">
        <div>
        <label for="aluno_nome" class="block text-sm font-medium text-slate-700">Nome do Aluno <span class="text-red-500">*</span></label>
        <input type="text" id="aluno_nome" name="aluno_nome"
 class="mt-1 block w-full rounded-md border border-slate-300 px-3 py-2 text-sm focus:border-emerald-600 focus:outline-none focus:ring-2 focus:ring-emerald-600/20"
 value="{{ old('aluno_nome') }}" placeholder="Nome do aluno" required maxlength="150">
 @error('aluno_nome')
 <div class="mt-1 text-sm text-red-700">{{ $message }}</div>
 @enderror
 </div>
        <div>
        <label for="aluno_cpf" class="block text-sm font-medium text-slate-700">CPF do Aluno / Responsável <span class="text-red-500">*</span></label>
        <input type="text" id="aluno_cpf" name="aluno_cpf"
 class="mt-1 block w-full rounded-md border border-slate-300 px-3 py-2 text-sm focus:border-emerald-600 focus:outline-none focus:ring-2 focus:ring-emerald-600/20"
 value="{{ old('aluno_cpf') }}" placeholder="000.000.000-00" required maxlength="16">
 @error('aluno_cpf')
 <div class="mt-1 text-sm text-red-700">{{ $message }}</div>
 @enderror
 </div>
        <div>
        <label for="mes_referencia" class="block text-sm font-medium text-slate-700">Mês de Referência <span class="text-red-500">*</span></label>
        <input type="text" id="mes_referencia" name="mes_referencia"
 class="mt-1 block w-full rounded-md border border-slate-300 px-3 py-2 text-sm focus:border-emerald-600 focus:outline-none focus:ring-2 focus:ring-emerald-600/20"
 value="{{ old('mes_referencia', date('m/Y')) }}" placeholder="MM/AAAA (ex: 11/2026)" required maxlength="10">
 @error('mes_referencia')
 <div class="mt-1 text-sm text-red-700">{{ $message }}</div>
 @enderror
 </div>
        <div>
        <label for="data_vencimento" class="block text-sm font-medium text-slate-700">Data de Vencimento <span class="text-red-500">*</span></label>
        <input type="date" id="data_vencimento" name="data_vencimento"
 class="mt-1 block w-full rounded-md border border-slate-300 px-3 py-2 text-sm focus:border-emerald-600 focus:outline-none focus:ring-2 focus:ring-emerald-600/20"
 value="{{ old('data_vencimento', date('Y-m-10', strtotime('+1 month'))) }}" required>
 @error('data_vencimento')
 <div class="mt-1 text-sm text-red-700">{{ $message }}</div>
 @enderror
 </div>
        </div>
        <!-- Valores e Regras de Desconto -->
        <div class="rounded-xl border border-emerald-100 bg-emerald-50/40 p-4 space-y-4">
        <span class="text-xs font-bold text-emerald-800 uppercase tracking-wide">Composição de Valores e Descontos</span>
        <div class="grid gap-4 sm:grid-cols-2">
        <div>
        <label for="valor_original" class="block text-sm font-medium text-slate-700">Valor Integral da Mensalidade (R$) <span class="text-red-500">*</span></label>
        <input type="number" step="0.01" min="0" id="valor_original" name="valor_original"
 class="mt-1 block w-full rounded-md border border-slate-300 px-3 py-2 text-sm focus:border-emerald-600 focus:outline-none focus:ring-2 focus:ring-emerald-600/20"
 value="{{ old('valor_original', '450.00') }}" required>
 @error('valor_original')
 <div class="mt-1 text-sm text-red-700">{{ $message }}</div>
 @enderror
 </div>
        <div>
        <label for="desconto" class="block text-sm font-medium text-slate-700">Desconto Aplicado (R$)</label>
        <input type="number" step="0.01" min="0" id="desconto" name="desconto"
 class="mt-1 block w-full rounded-md border border-slate-300 px-3 py-2 text-sm focus:border-emerald-600 focus:outline-none focus:ring-2 focus:ring-emerald-600/20"
 value="{{ old('desconto', '0.00') }}">
 @error('desconto')
 <div class="mt-1 text-sm text-red-700">{{ $message }}</div>
 @enderror
 </div>
        </div>
        <div>
        <label for="desconto_motivo" class="block text-sm font-medium text-slate-700">Motivo do Desconto / Regra de Fidelidade</label>
        <input type="text" id="desconto_motivo" name="desconto_motivo"
 class="mt-1 block w-full rounded-md border border-slate-300 px-3 py-2 text-sm focus:border-emerald-600 focus:outline-none focus:ring-2 focus:ring-emerald-600/20"
 value="{{ old('desconto_motivo') }}" placeholder="Ex: Desconto 2º Idioma (15%), Plano Semestral ou Pontualidade" maxlength="150">
 @error('desconto_motivo')
 <div class="mt-1 text-sm text-red-700">{{ $message }}</div>
 @enderror
 </div>
        </div>
        <div class="flex flex-wrap items-center gap-3 border-t border-slate-200 pt-5">
        <button type="submit"
 class="rounded-md bg-emerald-700 px-4 py-2 text-sm font-medium text-white hover:bg-emerald-800 transition-colors shadow-xs">
 Gerar Mensalidade e Emitir Cobranças
 </button>
        <a href="{{ route('mensalidade.index') }}"
 class="rounded-md border border-slate-300 px-4 py-2 text-sm font-medium text-slate-700 hover:bg-slate-50 transition-colors">
 Cancelar
 </a>
        </div>
        </form>
        </section>
@stop
