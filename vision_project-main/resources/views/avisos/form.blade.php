@extends('main')
@section('titulo', $data->exists ? 'Editar Aviso' : 'Novo Aviso no Mural')
@section('conteudo')
 <section class="mx-auto max-w-2xl space-y-6">
        <div>
        <h1 class="text-2xl font-semibold text-slate-900">
 {{ $data->exists ? 'Editar aviso' : 'Publicar novo aviso no mural' }}
 </h1>
        <p class="text-sm text-slate-500 mt-1">Envio de comunicados institucionais, avisos urgentes ou alterações de aula.</p>
        </div>
        <form action="{{ $data->exists ? route('aviso.update', $data) : route('aviso.store') }}"
 method="post" class="space-y-5 rounded-md border border-slate-200 bg-white p-6 shadow-xs">
 @csrf
 @if ($data->exists)
 @method('PUT')
 @endif

 <div class="space-y-4">
        <div>
        <label for="titulo" class="block text-sm font-medium text-slate-700">Título do Comunicado <span class="text-red-500">*</span></label>
        <input type="text" id="titulo" name="titulo"
 class="mt-1 block w-full rounded-md border border-slate-300 px-3 py-2 text-sm focus:border-emerald-600 focus:outline-none focus:ring-2 focus:ring-emerald-600/20"
 value="{{ old('titulo', $data->titulo ?? '') }}" placeholder="Ex: Alteração na data do Simulado TOEFL / Clube de Conversação" required maxlength="150">
 @error('titulo')
 <div class="mt-1 text-sm text-red-700">{{ $message }}</div>
 @enderror
 </div>
        <div class="grid gap-4 sm:grid-cols-2">
        <div>
        <label for="tipo" class="block text-sm font-medium text-slate-700">Categoria do Aviso <span class="text-red-500">*</span></label>
        <select id="tipo" name="tipo" required
 class="mt-1 block w-full rounded-md border border-slate-300 bg-white px-3 py-2 text-sm focus:border-emerald-600 focus:outline-none focus:ring-2 focus:ring-emerald-600/20">
        <option value="institucional" {{ old('tipo', $data->tipo ?? 'institucional') === 'institucional' ? 'selected' : '' }}>Institucional</option>
        <option value="urgente" {{ old('tipo', $data->tipo ?? '') === 'urgente' ? 'selected' : '' }}> Alerta Urgente</option>
        <option value="aula_alterada" {{ old('tipo', $data->tipo ?? '') === 'aula_alterada' ? 'selected' : '' }}> Alteração de Aula / Conteúdo</option>
        <option value="coordenacao" {{ old('tipo', $data->tipo ?? '') === 'coordenacao' ? 'selected' : '' }}>Coordenação Pedagógica</option>
        </select>
 @error('tipo')
 <div class="mt-1 text-sm text-red-700">{{ $message }}</div>
 @enderror
 </div>
        <div>
        <label for="autor" class="block text-sm font-medium text-slate-700">Remetente / Autor <span class="text-red-500">*</span></label>
        <input type="text" id="autor" name="autor"
 class="mt-1 block w-full rounded-md border border-slate-300 px-3 py-2 text-sm focus:border-emerald-600 focus:outline-none focus:ring-2 focus:ring-emerald-600/20"
 value="{{ old('autor', $data->autor ?? 'Coordenação') }}" placeholder="Ex: Teacher Roberto Alencar" required maxlength="100">
 @error('autor')
 <div class="mt-1 text-sm text-red-700">{{ $message }}</div>
 @enderror
 </div>
        </div>
        <div>
        <label for="turma_id" class="block text-sm font-medium text-slate-700">Turma Destinatária</label>
        <select id="turma_id" name="turma_id"
 class="mt-1 block w-full rounded-md border border-slate-300 bg-white px-3 py-2 text-sm focus:border-emerald-600 focus:outline-none focus:ring-2 focus:ring-emerald-600/20">
        <option value="">Aviso Geral (Todas as turmas e alunos)</option>
 @foreach ($turmas as $turma)
 <option value="{{ $turma->id }}" {{ old('turma_id', $data->turma_id ?? '') == $turma->id ? 'selected' : '' }}>
 {{ $turma->nome }} ({{ ucfirst($turma->turno ?? '') }})
 </option>
 @endforeach
 </select>
 @error('turma_id')
 <div class="mt-1 text-sm text-red-700">{{ $message }}</div>
 @enderror
 </div>
        <div>
        <label for="conteudo" class="block text-sm font-medium text-slate-700">Mensagem / Conteúdo do Comunicado <span class="text-red-500">*</span></label>
        <textarea id="conteudo" name="conteudo" rows="4" required
 class="mt-1 block w-full rounded-md border border-slate-300 px-3 py-2 text-sm focus:border-emerald-600 focus:outline-none focus:ring-2 focus:ring-emerald-600/20"
 placeholder="Escreva a mensagem detalhada para os alunos e famílias...">{{ old('conteudo', $data->conteudo ?? '') }}</textarea>
 @error('conteudo')
 <div class="mt-1 text-sm text-red-700">{{ $message }}</div>
 @enderror
 </div>
        </div>
        <div class="flex flex-wrap items-center gap-3 border-t border-slate-200 pt-5">
        <button type="submit"
 class="rounded-md bg-emerald-700 px-4 py-2 text-sm font-medium text-white hover:bg-emerald-800 transition-colors shadow-xs">
 {{ $data->exists ? 'Salvar alterações' : 'Publicar aviso' }}
 </button>
        <a href="{{ route('aviso.index') }}"
 class="rounded-md border border-slate-300 px-4 py-2 text-sm font-medium text-slate-700 hover:bg-slate-50 transition-colors">
 Cancelar
 </a>
        </div>
        </form>
        </section>
@stop
