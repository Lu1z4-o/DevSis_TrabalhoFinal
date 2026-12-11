@extends('main')
@section('titulo', 'Inscrição em Evento - ' . $evento->titulo)
@section('conteudo')
 <section class="mx-auto max-w-2xl space-y-6">
        <div class="rounded-xl border border-emerald-200 bg-emerald-50/60 p-6 space-y-2">
        <span class="text-xs font-semibold text-emerald-800 uppercase tracking-wide"> &bull; Inscrição em Evento Cultural</span>
        <h1 class="text-2xl font-bold text-slate-900">{{ $evento->titulo }}</h1>
        <p class="text-sm text-slate-600">{{ $evento->descricao }}</p>
        <div class="flex flex-wrap gap-4 pt-2 text-xs text-slate-700">
        <span><strong>Data/Hora:</strong> {{ $evento->inicio_em ? $evento->inicio_em->format('d/m/Y H:i') : '-' }}</span>
        <span><strong>Local:</strong> {{ $evento->local }}</span>
        <span><strong>Vagas disponíveis:</strong>
        <span class="font-bold text-emerald-800">{{ $evento->vagas_restantes }} de {{ $evento->limite_participantes }}</span></span>
        </div>
        </div>
        <form action="{{ route('evento.salvar_inscricao', $evento) }}" method="post"
 class="space-y-5 rounded-md border border-slate-200 bg-white p-6 shadow-xs">
 @csrf

 <div class="space-y-4">
        <div>
        <label for="nome_aluno" class="block text-sm font-medium text-slate-700">Nome do Aluno <span class="text-red-500">*</span></label>
        <input type="text" id="nome_aluno" name="nome_aluno"
 class="mt-1 block w-full rounded-md border border-slate-300 px-3 py-2 text-sm focus:border-emerald-600 focus:outline-none focus:ring-2 focus:ring-emerald-600/20"
 value="{{ old('nome_aluno') }}" placeholder="Nome completo do estudante" required maxlength="150">
 @error('nome_aluno')
 <div class="mt-1 text-sm text-red-700">{{ $message }}</div>
 @enderror
 </div>
        <div>
        <label for="email_aluno" class="block text-sm font-medium text-slate-700">E-mail para Confirmação <span class="text-red-500">*</span></label>
        <input type="email" id="email_aluno" name="email_aluno"
 class="mt-1 block w-full rounded-md border border-slate-300 px-3 py-2 text-sm focus:border-emerald-600 focus:outline-none focus:ring-2 focus:ring-emerald-600/20"
 value="{{ old('email_aluno') }}" placeholder="aluno@exemplo.com" required maxlength="255">
 @error('email_aluno')
 <div class="mt-1 text-sm text-red-700">{{ $message }}</div>
 @enderror
 </div>
        <div class="grid gap-4 sm:grid-cols-2">
        <div>
        <label for="convidados_extras" class="block text-sm font-medium text-slate-700">Convidados Extras (familiares) <span class="text-red-500">*</span></label>
        <select id="convidados_extras" name="convidados_extras" required
 class="mt-1 block w-full rounded-md border border-slate-300 bg-white px-3 py-2 text-sm focus:border-emerald-600 focus:outline-none focus:ring-2 focus:ring-emerald-600/20">
        <option value="0" {{ old('convidados_extras') == '0' ? 'selected' : '' }}>Nenhum (Apenas eu)</option>
        <option value="1" {{ old('convidados_extras') == '1' ? 'selected' : '' }}>+1 Convidado</option>
        <option value="2" {{ old('convidados_extras') == '2' ? 'selected' : '' }}>+2 Convidados</option>
        <option value="3" {{ old('convidados_extras') == '3' ? 'selected' : '' }}>+3 Convidados</option>
        </select>
 @error('convidados_extras')
 <div class="mt-1 text-sm text-red-700">{{ $message }}</div>
 @enderror
 </div>
        <div>
        <label for="restricoes_alimentares" class="block text-sm font-medium text-slate-700">Restrições Alimentares</label>
        <input type="text" id="restricoes_alimentares" name="restricoes_alimentares"
 class="mt-1 block w-full rounded-md border border-slate-300 px-3 py-2 text-sm focus:border-emerald-600 focus:outline-none focus:ring-2 focus:ring-emerald-600/20"
 value="{{ old('restricoes_alimentares') }}" placeholder="Ex: Vegetariano, celíaco, lactose, sem restrições" maxlength="255">
 @error('restricoes_alimentares')
 <div class="mt-1 text-sm text-red-700">{{ $message }}</div>
 @enderror
 </div>
        </div>
        </div>
        <div class="flex flex-wrap items-center gap-3 border-t border-slate-200 pt-5">
        <button type="submit"
 class="rounded-md bg-emerald-700 px-4 py-2 text-sm font-medium text-white hover:bg-emerald-800 transition-colors shadow-xs">
 Confirmar Inscrição
 </button>
        <a href="{{ route('evento.index') }}"
 class="rounded-md border border-slate-300 px-4 py-2 text-sm font-medium text-slate-700 hover:bg-slate-50 transition-colors">
 Voltar aos Eventos
 </a>
        </div>
        </form>

 @if ($evento->inscricoes->isNotEmpty())
 <div class="rounded-xl border border-slate-200 bg-white p-6 shadow-xs space-y-3">
        <h2 class="text-sm font-bold text-slate-900 uppercase tracking-wide">Participantes Já Inscritos ({{ $evento->inscricoes->count() }})</h2>
        <ul class="divide-y divide-slate-100 text-xs text-slate-600">
 @foreach ($evento->inscricoes as $inscricao)
 <li class="py-2 flex items-center justify-between">
        <div>
        <span class="font-medium text-slate-900">{{ $inscricao->nome_aluno }}</span>
 @if ($inscricao->convidados_extras > 0)
 <span class="text-slate-500">(+{{ $inscricao->convidados_extras }} acompanhante(s))</span>
 @endif
 @if ($inscricao->restricoes_alimentares)
 <span class="block text-amber-700 font-mono text-[11px]">Restrição: {{ $inscricao->restricoes_alimentares }}</span>
 @endif
 </div>
        <span class="inline-flex items-center px-2 py-0.5 rounded text-[11px] font-semibold bg-emerald-100 text-emerald-800">
 Confirmado
 </span>
        </li>
 @endforeach
 </ul>
        </div>
 @endif
 </section>
@stop
