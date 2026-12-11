@extends('main')
@section('titulo', $data->exists ? 'Editar Professor' : 'Novo Professor')
@section('conteudo')
 <section class="mx-auto max-w-3xl space-y-6">
        <div>
        <h1 class="text-2xl font-semibold text-slate-900">
 {{ $data->exists ? 'Editar professor' : 'Novo professor' }}
 </h1>
        <p class="text-sm text-slate-500 mt-1">Preencha os dados cadastrais do professor e selecione a turma correspondente.</p>
        </div>
        <form action="{{ $data->exists ? route('professor.update', $data) : route('professor.store') }}"
 method="post" enctype="multipart/form-data" class="space-y-5 rounded-md border border-slate-200 bg-white p-6 shadow-xs">
 @csrf
 @if ($data->exists)
 @method('PUT')
 @endif

 <div class="grid gap-5 sm:grid-cols-2">
        <div>
        <label for="name" class="block text-sm font-medium text-slate-700">Nome Completo <span class="text-red-500">*</span></label>
        <input type="text" id="name" name="name"
 class="mt-1 block w-full rounded-md border border-slate-300 px-3 py-2 text-sm focus:border-emerald-600 focus:outline-none focus:ring-2 focus:ring-emerald-600/20"
 value="{{ old('name', $data->name ?? '') }}" placeholder="Ex: Maria dos Santos" required maxlength="150">
 @error('name')
 <div class="mt-1 text-sm text-red-700">{{ $message }}</div>
 @enderror
 </div>
        <div>
        <label for="cpf" class="block text-sm font-medium text-slate-700">CPF <span class="text-red-500">*</span></label>
        <input type="text" id="cpf" name="cpf"
 class="mt-1 block w-full rounded-md border border-slate-300 px-3 py-2 text-sm focus:border-emerald-600 focus:outline-none focus:ring-2 focus:ring-emerald-600/20"
 inputmode="numeric" value="{{ old('cpf', $data->cpf ?? '') }}" placeholder="000.000.000-00" required maxlength="16">
 @error('cpf')
 <div class="mt-1 text-sm text-red-700">{{ $message }}</div>
 @enderror
 </div>
        <div>
        <label for="telefone" class="block text-sm font-medium text-slate-700">Telefone / WhatsApp</label>
        <input type="text" id="telefone" name="telefone"
 class="mt-1 block w-full rounded-md border border-slate-300 px-3 py-2 text-sm focus:border-emerald-600 focus:outline-none focus:ring-2 focus:ring-emerald-600/20"
 value="{{ old('telefone', $data->telefone ?? '') }}" placeholder="(00) 00000-0000" maxlength="20">
 @error('telefone')
 <div class="mt-1 text-sm text-red-700">{{ $message }}</div>
 @enderror
 </div>
        <div>
        <label for="email" class="block text-sm font-medium text-slate-700">E-mail Institucional</label>
        <input type="email" id="email" name="email"
 class="mt-1 block w-full rounded-md border border-slate-300 px-3 py-2 text-sm focus:border-emerald-600 focus:outline-none focus:ring-2 focus:ring-emerald-600/20"
 value="{{ old('email', $data->email ?? '') }}" placeholder="professor@visionidiomas.com.br" maxlength="255">
 @error('email')
 <div class="mt-1 text-sm text-red-700">{{ $message }}</div>
 @enderror
 </div>
        <div>
        <label for="turma_ids" class="block text-sm font-medium text-slate-700">Turmas Alocadas</label>
        <select id="turma_ids" name="turma_ids[]"
 multiple size="6"
 class="mt-1 block w-full rounded-md border border-slate-300 bg-white px-3 py-2 text-sm focus:border-emerald-600 focus:outline-none focus:ring-2 focus:ring-emerald-600/20">
 @foreach ($turmas as $turma)
 <option value="{{ $turma->id }}"
 {{ in_array($turma->id, old('turma_ids', $data->exists ? ($data->turmas->isNotEmpty() ? $data->turmas->pluck('id')->all() : ($data->turma_id ? [$data->turma_id] : [])) : [])) ? 'selected' : '' }}>
 {{ $turma->nome }} {{ $turma->turno ? "({$turma->turno})" : '' }}
 </option>
 @endforeach
 </select>
        <p class="mt-1 text-xs text-slate-500">Selecione uma ou mais turmas. Use Ctrl ou Cmd para selecionar várias.</p>
 @error('turma_ids')
 <div class="mt-1 text-sm text-red-700">{{ $message }}</div>
 @enderror
 </div>
        <div>
        <label for="foto" class="block text-sm font-medium text-slate-700">Foto de Perfil</label>
 @if ($data->foto)
 <div class="flex items-center gap-3 my-2">
        <img src="{{ \Illuminate\Support\Facades\Storage::url($data->foto) }}"
 class="size-16 rounded-full object-cover border border-slate-200" width="64" height="64"
 alt="Foto atual de {{ $data->name }}">
        <span class="text-xs text-slate-500">Foto atual cadastrada</span>
        </div>
 @endif
 <input type="file" id="foto" name="foto"
 class="mt-1 block w-full text-sm text-slate-700 file:mr-3 file:rounded-md file:border-0 file:bg-slate-100 file:px-3 file:py-2 file:font-medium file:text-slate-700 hover:file:bg-slate-200 cursor-pointer"
 accept="image/jpeg,image/png">
 @error('foto')
 <div class="mt-1 text-sm text-red-700">{{ $message }}</div>
 @enderror
 </div>
        </div>
        <div class="flex flex-wrap items-center gap-3 border-t border-slate-200 pt-5">
        <button type="submit"
 class="rounded-md bg-emerald-700 px-4 py-2 text-sm font-medium text-white hover:bg-emerald-800 transition-colors shadow-xs">
 {{ $data->exists ? 'Salvar alterações' : 'Cadastrar professor' }}
 </button>
        <a href="{{ route('professor.index') }}"
 class="rounded-md border border-slate-300 px-4 py-2 text-sm font-medium text-slate-700 hover:bg-slate-50 transition-colors">
 Cancelar
 </a>
        </div>
        </form>
        </section>
@stop
