@extends('main')
@section('titulo', $data->exists ? 'Editar Turma' : 'Nova Turma')
@section('conteudo')
 <section class="mx-auto max-w-2xl space-y-6">
        <div>
        <h1 class="text-2xl font-semibold text-slate-900">
 {{ $data->exists ? 'Editar turma' : 'Nova turma' }}
 </h1>
        <p class="text-sm text-slate-500 mt-1">Preencha os dados abaixo para {{ $data->exists ? 'atualizar a' : 'cadastrar uma nova' }} turma.</p>
        </div>
        <form action="{{ $data->exists ? route('turma.update', $data) : route('turma.store') }}"
 method="post" class="space-y-5 rounded-md border border-slate-200 bg-white p-6 shadow-xs">
 @csrf
 @if ($data->exists)
 @method('PUT')
 @endif

 <div class="space-y-4">
        <div>
        <label for="nome" class="block text-sm font-medium text-slate-700">Nome da Turma <span class="text-red-500">*</span></label>
        <input type="text" id="nome" name="nome"
 class="mt-1 block w-full rounded-md border border-slate-300 px-3 py-2 text-sm focus:border-emerald-600 focus:outline-none focus:ring-2 focus:ring-emerald-600/20"
 value="{{ old('nome', $data->nome ?? '') }}" placeholder="Ex: Inglês Intermediário (B1) - Noite" required maxlength="100">
 @error('nome')
 <div class="mt-1 text-sm text-red-700">{{ $message }}</div>
 @enderror
 </div>
        <div class="grid gap-4 sm:grid-cols-2">
        <div>
        <label for="ano_letivo" class="block text-sm font-medium text-slate-700">Ano Letivo (4 dígitos)</label>
        <input type="text" id="ano_letivo" name="ano_letivo"
 class="mt-1 block w-full rounded-md border border-slate-300 px-3 py-2 text-sm focus:border-emerald-600 focus:outline-none focus:ring-2 focus:ring-emerald-600/20"
 inputmode="numeric" pattern="[0-9]{4}" value="{{ old('ano_letivo', $data->ano_letivo ?? date('Y')) }}" placeholder="Ex: {{ date('Y') }}" maxlength="4">
 @error('ano_letivo')
 <div class="mt-1 text-sm text-red-700">{{ $message }}</div>
 @enderror
 </div>
        <div>
        <label for="turno" class="block text-sm font-medium text-slate-700">Turno <span class="text-red-500">*</span></label>
        <select id="turno" name="turno" required
 class="mt-1 block w-full rounded-md border border-slate-300 bg-white px-3 py-2 text-sm focus:border-emerald-600 focus:outline-none focus:ring-2 focus:ring-emerald-600/20">
        <option value="">Selecione o turno...</option>
        <option value="manha" {{ old('turno', $data->turno ?? '') === 'manha' ? 'selected' : '' }}>Manhã</option>
        <option value="tarde" {{ old('turno', $data->turno ?? '') === 'tarde' ? 'selected' : '' }}>Tarde</option>
        <option value="noite" {{ old('turno', $data->turno ?? '') === 'noite' ? 'selected' : '' }}>Noite</option>
        <option value="integral" {{ old('turno', $data->turno ?? '') === 'integral' ? 'selected' : '' }}>Integral</option>
        </select>
 @error('turno')
 <div class="mt-1 text-sm text-red-700">{{ $message }}</div>
 @enderror
 </div>
        </div>
        <div>
        <label for="sala" class="block text-sm font-medium text-slate-700">Sala / Espaço Físico</label>
        <input type="text" id="sala" name="sala"
 class="mt-1 block w-full rounded-md border border-slate-300 px-3 py-2 text-sm focus:border-emerald-600 focus:outline-none focus:ring-2 focus:ring-emerald-600/20"
 value="{{ old('sala', $data->sala ?? '') }}" placeholder="Ex: Sala London 104 - Bloco Idiomas" maxlength="50">
        <p class="mt-1 text-xs text-slate-500">Alocação de sala física conforme organização do calendário.</p>
 @error('sala')
 <div class="mt-1 text-sm text-red-700">{{ $message }}</div>
 @enderror
 </div>
        <div>
        <label for="material_id" class="block text-sm font-medium text-slate-700">Material Didático Específico da Turma</label>
        <select id="material_id" name="material_id"
 class="mt-1 block w-full rounded-md border border-slate-300 bg-white px-3 py-2 text-sm focus:border-emerald-600 focus:outline-none focus:ring-2 focus:ring-emerald-600/20">
        <option value="">Nenhum material exclusivo vinculado</option>
 @foreach ($materiaisDisponiveis as $mat)
 <option value="{{ $mat->id }}" {{ old('material_id', $data->material?->id ?? '') == $mat->id ? 'selected' : '' }}>
 {{ $mat->titulo }}{{ $mat->autor ? ' — '.$mat->autor : '' }}
 </option>
 @endforeach
 </select>
        <p class="mt-1 text-xs text-slate-500">Cada turma pode ter um único material didático específico vinculado.</p>
 @error('material_id')
 <div class="mt-1 text-sm text-red-700">{{ $message }}</div>
 @enderror
 </div>
        </div>
        <div class="flex flex-wrap items-center gap-3 border-t border-slate-200 pt-5">
        <button type="submit"
 class="rounded-md bg-emerald-700 px-4 py-2 text-sm font-medium text-white hover:bg-emerald-800 transition-colors shadow-xs">
 {{ $data->exists ? 'Salvar alterações' : 'Cadastrar turma' }}
 </button>
        <a href="{{ route('turma.index') }}"
 class="rounded-md border border-slate-300 px-4 py-2 text-sm font-medium text-slate-700 hover:bg-slate-50 transition-colors">
 Cancelar
 </a>
        </div>
        </form>
        </section>
@stop
