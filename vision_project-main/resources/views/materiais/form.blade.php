@extends('main')
@section('titulo', $data->exists ? 'Editar Material Didático' : 'Novo Material Didático')
@section('conteudo')
 <section class="mx-auto max-w-2xl space-y-6">
        <div>
        <h1 class="text-2xl font-semibold text-slate-900">
 {{ $data->exists ? 'Editar material didático' : 'Novo material didático' }}
 </h1>
        <p class="text-sm text-slate-500 mt-1">Cadastro de materiais didáticos com upload de arquivo ou link digital.</p>
        </div>
        <form action="{{ $data->exists ? route('material.update', $data) : route('material.store') }}"
 method="post" enctype="multipart/form-data" class="space-y-5 rounded-md border border-slate-200 bg-white p-6 shadow-xs">
 @csrf
 @if ($data->exists)
 @method('PUT')
 @endif

 <div class="space-y-4">
        <div>
        <label for="titulo" class="block text-sm font-medium text-slate-700">Título do Material / Livro <span class="text-red-500">*</span></label>
        <input type="text" id="titulo" name="titulo"
 class="mt-1 block w-full rounded-md border border-slate-300 px-3 py-2 text-sm focus:border-emerald-600 focus:outline-none focus:ring-2 focus:ring-emerald-600/20"
 value="{{ old('titulo', $data->titulo ?? '') }}" placeholder="Ex: English File Intermediate B1 - Student's Book & Audio" required maxlength="150">
 @error('titulo')
 <div class="mt-1 text-sm text-red-700">{{ $message }}</div>
 @enderror
 </div>
        <div class="grid gap-4 sm:grid-cols-2">
        <div>
        <label for="autor" class="block text-sm font-medium text-slate-700">Autor / Organizador <span class="text-red-500">*</span></label>
        <input type="text" id="autor" name="autor"
 class="mt-1 block w-full rounded-md border border-slate-300 px-3 py-2 text-sm focus:border-emerald-600 focus:outline-none focus:ring-2 focus:ring-emerald-600/20"
 value="{{ old('autor', $data->autor ?? '') }}" placeholder="Ex: Oxford University Press / Equipe Vision" required maxlength="120">
 @error('autor')
 <div class="mt-1 text-sm text-red-700">{{ $message }}</div>
 @enderror
 </div>
        <div>
        <label for="edicao" class="block text-sm font-medium text-slate-700">Edição</label>
        <input type="text" id="edicao" name="edicao"
 class="mt-1 block w-full rounded-md border border-slate-300 px-3 py-2 text-sm focus:border-emerald-600 focus:outline-none focus:ring-2 focus:ring-emerald-600/20"
 value="{{ old('edicao', $data->edicao ?? '') }}" placeholder="Ex: 10ª Edição Revisada" maxlength="50">
 @error('edicao')
 <div class="mt-1 text-sm text-red-700">{{ $message }}</div>
 @enderror
 </div>
        </div>
        <div>
        <label for="turma_id" class="block text-sm font-medium text-slate-700">Turma Exclusiva</label>
        <select id="turma_id" name="turma_id"
 class="mt-1 block w-full rounded-md border border-slate-300 bg-white px-3 py-2 text-sm focus:border-emerald-600 focus:outline-none focus:ring-2 focus:ring-emerald-600/20">
        <option value="">Acesso aberto (Sem turma exclusiva)</option>
 @foreach ($turmas as $turma)
 @php
 $ocupada = $turma->material && $turma->material->id !== $data->id;
 @endphp
 <option value="{{ $turma->id }}"
 {{ old('turma_id', $data->turma_id ?? '') == $turma->id ? 'selected' : '' }}
 {{ $ocupada ? 'disabled' : '' }}>
 {{ $turma->nome }} ({{ ucfirst($turma->turno ?? '') }}){{ $ocupada ? ' — já possui material: '.$turma->material->titulo : '' }}
 </option>
 @endforeach
 </select>
        <p class="mt-1 text-xs text-slate-500">Cada turma possui um único material didático específico.</p>
 @error('turma_id')
 <div class="mt-1 text-sm text-red-700">{{ $message }}</div>
 @enderror
 </div>
        <div>
        <label for="descricao" class="block text-sm font-medium text-slate-700">Descrição / Ementa do Material</label>
        <textarea id="descricao" name="descricao" rows="2"
 class="mt-1 block w-full rounded-md border border-slate-300 px-3 py-2 text-sm focus:border-emerald-600 focus:outline-none focus:ring-2 focus:ring-emerald-600/20"
 placeholder="Conteúdo programático e orientações de leitura...">{{ old('descricao', $data->descricao ?? '') }}</textarea>
 @error('descricao')
 <div class="mt-1 text-sm text-red-700">{{ $message }}</div>
 @enderror
 </div>
        <div class="grid gap-4 sm:grid-cols-2 pt-2 border-t border-slate-100">
        <div>
        <label for="arquivo" class="block text-sm font-medium text-slate-700">Upload de Arquivo (PDF, DOCX, ZIP)</label>
 @if ($data->arquivo_path)
 <div class="mt-1 mb-2 text-xs text-emerald-800 bg-emerald-50 p-2 rounded border border-emerald-200">
 Arquivo atual: <strong>{{ basename($data->arquivo_path) }}</strong>
        </div>
 @endif
 <input type="file" id="arquivo" name="arquivo"
 class="mt-1 block w-full text-xs text-slate-600 file:mr-2 file:rounded file:border-0 file:bg-slate-100 file:px-3 file:py-2 file:text-xs file:font-medium file:text-slate-700 hover:file:bg-slate-200 cursor-pointer">
 @error('arquivo')
 <div class="mt-1 text-sm text-red-700">{{ $message }}</div>
 @enderror
 </div>
        <div>
        <label for="link_digital" class="block text-sm font-medium text-slate-700">Ou Link Digital Externo</label>
        <input type="url" id="link_digital" name="link_digital"
 class="mt-1 block w-full rounded-md border border-slate-300 px-3 py-2 text-sm focus:border-emerald-600 focus:outline-none focus:ring-2 focus:ring-emerald-600/20"
 value="{{ old('link_digital', $data->link_digital ?? '') }}" placeholder="https://drive.google.com/..." maxlength="255">
 @error('link_digital')
 <div class="mt-1 text-sm text-red-700">{{ $message }}</div>
 @enderror
 </div>
        </div>
        </div>
        <div class="flex flex-wrap items-center gap-3 border-t border-slate-200 pt-5">
        <button type="submit"
 class="rounded-md bg-emerald-700 px-4 py-2 text-sm font-medium text-white hover:bg-emerald-800 transition-colors shadow-xs">
 {{ $data->exists ? 'Salvar alterações' : 'Cadastrar material' }}
 </button>
        <a href="{{ route('material.index') }}"
 class="rounded-md border border-slate-300 px-4 py-2 text-sm font-medium text-slate-700 hover:bg-slate-50 transition-colors">
 Cancelar
 </a>
        </div>
        </form>
        </section>
@stop
