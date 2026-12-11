@extends('main')
@section('titulo', $data->exists ? 'Editar Avaliação' : 'Nova Avaliação ou Simulado')
@section('conteudo')
 <section class="mx-auto max-w-2xl space-y-6">
        <div>
        <h1 class="text-2xl font-semibold text-slate-900">
 {{ $data->exists ? 'Editar avaliação' : 'Nova avaliação ou simulado' }}
 </h1>
        <p class="text-sm text-slate-500 mt-1">Atualização do plano de ensino e banco de questões para simulados.</p>
        </div>
        <form action="{{ $data->exists ? route('avaliacao.update', $data) : route('avaliacao.store') }}"
 method="post" class="space-y-5 rounded-md border border-slate-200 bg-white p-6 shadow-xs">
 @csrf
 @if ($data->exists)
 @method('PUT')
 @endif

 <div class="space-y-4">
        <div>
        <label for="titulo" class="block text-sm font-medium text-slate-700">Título da Avaliação <span class="text-red-500">*</span></label>
        <input type="text" id="titulo" name="titulo"
 class="mt-1 block w-full rounded-md border border-slate-300 px-3 py-2 text-sm focus:border-emerald-600 focus:outline-none focus:ring-2 focus:ring-emerald-600/20"
 value="{{ old('titulo', $data->titulo ?? '') }}" placeholder="Ex: Prova Oral & Listening B1 / Simulado TOEFL" required maxlength="150">
 @error('titulo')
 <div class="mt-1 text-sm text-red-700">{{ $message }}</div>
 @enderror
 </div>
        <div class="grid gap-4 sm:grid-cols-3">
        <div>
        <label for="tipo" class="block text-sm font-medium text-slate-700">Tipo de Avaliação <span class="text-red-500">*</span></label>
        <select id="tipo" name="tipo" required onchange="toggleSimulado(this.value)"
 class="mt-1 block w-full rounded-md border border-slate-300 bg-white px-3 py-2 text-sm focus:border-emerald-600 focus:outline-none focus:ring-2 focus:ring-emerald-600/20">
        <option value="prova" {{ old('tipo', $data->tipo ?? 'prova') === 'prova' ? 'selected' : '' }}>Prova Presencial</option>
        <option value="trabalho" {{ old('tipo', $data->tipo ?? '') === 'trabalho' ? 'selected' : '' }}>Trabalho / Projeto</option>
        <option value="simulado" {{ old('tipo', $data->tipo ?? '') === 'simulado' ? 'selected' : '' }}>Simulado Avaliativo</option>
        </select>
 @error('tipo')
 <div class="mt-1 text-sm text-red-700">{{ $message }}</div>
 @enderror
 </div>
        <div>
        <label for="turma_id" class="block text-sm font-medium text-slate-700">Turma Destinatária <span class="text-red-500">*</span></label>
        <select id="turma_id" name="turma_id" required
 class="mt-1 block w-full rounded-md border border-slate-300 bg-white px-3 py-2 text-sm focus:border-emerald-600 focus:outline-none focus:ring-2 focus:ring-emerald-600/20">
        <option value="">Selecione a turma...</option>
 @foreach ($turmas as $turma)
 <option value="{{ $turma->id }}" {{ old('turma_id', $data->turma_id ?? '') == $turma->id ? 'selected' : '' }}>
 {{ $turma->nome }}
 </option>
 @endforeach
 </select>
 @error('turma_id')
 <div class="mt-1 text-sm text-red-700">{{ $message }}</div>
 @enderror
 </div>
        <div>
        <label for="peso" class="block text-sm font-medium text-slate-700">Peso no Módulo <span class="text-red-500">*</span></label>
        <input type="number" step="0.1" min="0.1" max="10" id="peso" name="peso"
 class="mt-1 block w-full rounded-md border border-slate-300 px-3 py-2 text-sm focus:border-emerald-600 focus:outline-none focus:ring-2 focus:ring-emerald-600/20"
 value="{{ old('peso', $data->peso ?? '1.0') }}" required>
 @error('peso')
 <div class="mt-1 text-sm text-red-700">{{ $message }}</div>
 @enderror
 </div>
        </div>
        <div class="grid gap-4 sm:grid-cols-2">
        <div>
        <label for="data_aplicacao" class="block text-sm font-medium text-slate-700">Data de Aplicação <span class="text-red-500">*</span></label>
        <input type="date" id="data_aplicacao" name="data_aplicacao"
 class="mt-1 block w-full rounded-md border border-slate-300 px-3 py-2 text-sm focus:border-emerald-600 focus:outline-none focus:ring-2 focus:ring-emerald-600/20"
 value="{{ old('data_aplicacao', $data->data_aplicacao ? $data->data_aplicacao->format('Y-m-d') : date('Y-m-d', strtotime('+3 days'))) }}" required>
 @error('data_aplicacao')
 <div class="mt-1 text-sm text-red-700">{{ $message }}</div>
 @enderror
 </div>
        <div>
        <label for="criterios_correcao" class="block text-sm font-medium text-slate-700">Critérios de Correção</label>
        <input type="text" id="criterios_correcao" name="criterios_correcao"
 class="mt-1 block w-full rounded-md border border-slate-300 px-3 py-2 text-sm focus:border-emerald-600 focus:outline-none focus:ring-2 focus:ring-emerald-600/20"
 value="{{ old('criterios_correcao', $data->criterios_correcao ?? '') }}" placeholder="Ex: Fluência oral, pronúncia, vocabulário e gramática (CEFR)" maxlength="255">
 @error('criterios_correcao')
 <div class="mt-1 text-sm text-red-700">{{ $message }}</div>
 @enderror
 </div>
        </div>
        <!-- Campos Específicos para Simulados -->
        <div id="simulado_fields" class="rounded-xl border border-amber-200 bg-amber-50/40 p-4 space-y-4 {{ old('tipo', $data->tipo ?? '') === 'simulado' ? '' : 'hidden' }}">
        <span class="text-xs font-bold text-amber-900 uppercase tracking-wide">Módulo de Simulado Avaliativo</span>
        <div>
        <label for="prazo_final" class="block text-xs font-semibold text-slate-700">Prazo Limite para Realização</label>
        <input type="datetime-local" id="prazo_final" name="prazo_final"
 class="mt-1 block w-full rounded-md border border-slate-300 bg-white px-3 py-2 text-xs focus:border-emerald-600 focus:outline-none"
 value="{{ old('prazo_final', $data->prazo_final ? $data->prazo_final->format('Y-m-d\TH:i') : '') }}">
        </div>
        <div>
        <label for="banco_questoes" class="block text-xs font-semibold text-slate-700">Banco de Questões / Enunciados</label>
        <textarea id="banco_questoes" name="banco_questoes" rows="3"
 class="mt-1 block w-full rounded-md border border-slate-300 bg-white px-3 py-2 text-xs font-mono focus:border-emerald-600 focus:outline-none"
 placeholder="Questão 1: ...&#10;Questão 2: ...">{{ old('banco_questoes', $data->banco_questoes ?? '') }}</textarea>
        </div>
        <div>
        <label for="gabarito" class="block text-xs font-semibold text-slate-700">Gabarito Oficial de Respostas</label>
        <input type="text" id="gabarito" name="gabarito"
 class="mt-1 block w-full rounded-md border border-slate-300 bg-white px-3 py-2 text-xs font-mono focus:border-emerald-600 focus:outline-none"
 value="{{ old('gabarito', $data->gabarito ?? '') }}" placeholder="Ex: 1-A, 2-C, 3-D, 4-B, 5-E">
        </div>
        </div>
        </div>
        <div class="flex flex-wrap items-center gap-3 border-t border-slate-200 pt-5">
        <button type="submit"
 class="rounded-md bg-emerald-700 px-4 py-2 text-sm font-medium text-white hover:bg-emerald-800 transition-colors shadow-xs">
 {{ $data->exists ? 'Salvar alterações' : 'Cadastrar avaliação' }}
 </button>
        <a href="{{ route('avaliacao.index') }}"
 class="rounded-md border border-slate-300 px-4 py-2 text-sm font-medium text-slate-700 hover:bg-slate-50 transition-colors">
 Cancelar
 </a>
        </div>
        </form>
        </section>
        <script>
 function toggleSimulado(val) {
 const container = document.getElementById('simulado_fields');
 if (val === 'simulado') {
 container.classList.remove('hidden');
 } else {
 container.classList.add('hidden');
 }
 }
 </script>
@stop
