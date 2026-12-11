@extends('main')
@section('titulo', $data->exists ? 'Editar Material Extra' : 'Novo Material Extra')
@section('conteudo')
 <section class="mx-auto max-w-2xl space-y-6">
        <div>
        <h1 class="text-2xl font-semibold text-slate-900">
 {{ $data->exists ? 'Editar material extra' : 'Novo material extra' }}
 </h1>
        <p class="text-sm text-slate-500 mt-1">Materiais extras úteis para uma ou mais turmas (ex: todo um idioma), com upload de imagem.</p>
        </div>
        <form action="{{ $data->exists ? route('material-extra.update', $data) : route('material-extra.store') }}"
 method="post" enctype="multipart/form-data" class="space-y-5 rounded-md border border-slate-200 bg-white p-6 shadow-xs">
 @csrf
 @if ($data->exists)
 @method('PUT')
 @endif

 <div class="space-y-4">
        <div>
        <label for="titulo" class="block text-sm font-medium text-slate-700">Título do Material Extra <span class="text-red-500">*</span></label>
        <input type="text" id="titulo" name="titulo"
 class="mt-1 block w-full rounded-md border border-slate-300 px-3 py-2 text-sm focus:border-emerald-600 focus:outline-none focus:ring-2 focus:ring-emerald-600/20"
 value="{{ old('titulo', $data->titulo ?? '') }}" placeholder="Ex: Guia de Phrasal Verbs e Podcasts de Imersão em Inglês" required maxlength="150">
 @error('titulo')
 <div class="mt-1 text-sm text-red-700">{{ $message }}</div>
 @enderror
 </div>
        <div class="grid gap-4 sm:grid-cols-2">
        <div>
        <label for="autor" class="block text-sm font-medium text-slate-700">Professor / Administrador Responsável <span class="text-red-500">*</span></label>
        <input type="text" id="autor" name="autor"
 class="mt-1 block w-full rounded-md border border-slate-300 px-3 py-2 text-sm focus:border-emerald-600 focus:outline-none focus:ring-2 focus:ring-emerald-600/20"
 value="{{ old('autor', $data->autor ?? auth()->user()?->name ?? '') }}" placeholder="Ex: Prof. Mariana Vasconcelos" required maxlength="120">
 @error('autor')
 <div class="mt-1 text-sm text-red-700">{{ $message }}</div>
 @enderror
 </div>
        <div>
        <label for="idioma" class="block text-sm font-medium text-slate-700">Idioma / Área</label>
        <input type="text" id="idioma" name="idioma"
 class="mt-1 block w-full rounded-md border border-slate-300 px-3 py-2 text-sm focus:border-emerald-600 focus:outline-none focus:ring-2 focus:ring-emerald-600/20"
 value="{{ old('idioma', $data->idioma ?? '') }}" placeholder="Ex: Inglês, Espanhol, Francês, Geral" maxlength="60">
 @error('idioma')
 <div class="mt-1 text-sm text-red-700">{{ $message }}</div>
 @enderror
 </div>
        </div>
        <div>
        <div class="flex items-center justify-between">
        <label class="block text-sm font-medium text-slate-700">Turmas Selecionadas</label>
        <div class="flex items-center gap-2 text-xs">
        <button type="button" onclick="document.querySelectorAll('.turma-checkbox').forEach(cb => cb.checked = true)"
 class="text-emerald-700 hover:underline font-medium">Selecionar todas</button>
        <span class="text-slate-300">|</span>
        <button type="button" onclick="document.querySelectorAll('.turma-checkbox').forEach(cb => cb.checked = false)"
 class="text-slate-500 hover:underline">Limpar</button>
        </div>
        </div>
        @php
        $turmasSelecionadas = collect(old('turma_ids', $data->exists ? $data->turmas->pluck('id')->all() : []))->map(fn ($id) => (int) $id)->all();
        @endphp
        <div class="mt-2 grid gap-2 sm:grid-cols-2 max-h-56 overflow-y-auto rounded-md border border-slate-200 bg-slate-50/70 p-3">
 @forelse ($turmas as $turma)
 <label class="flex items-center gap-2 rounded border border-slate-200 bg-white px-3 py-2 text-xs text-slate-800 cursor-pointer hover:border-emerald-400">
        <input type="checkbox" name="turma_ids[]" value="{{ $turma->id }}"
 class="turma-checkbox rounded border-slate-300 text-emerald-700 focus:ring-emerald-600"
 {{ in_array($turma->id, $turmasSelecionadas, true) ? 'checked' : '' }}>
        <span class="font-medium">{{ $turma->nome }}</span>
        @if ($turma->turno)
        <span class="ml-auto text-[11px] text-slate-400">({{ ucfirst($turma->turno) }})</span>
        @endif
 </label>
 @empty
 <p class="text-xs text-slate-500 col-span-2">Nenhuma turma cadastrada.</p>
 @endforelse
 </div>
        <p class="mt-1 text-xs text-slate-500">Selecione uma ou mais turmas que receberão este material extra (por exemplo, todas as turmas de um mesmo idioma).</p>
 @error('turma_ids')
 <div class="mt-1 text-sm text-red-700">{{ $message }}</div>
 @enderror
 @error('turma_ids.*')
 <div class="mt-1 text-sm text-red-700">{{ $message }}</div>
 @enderror
 </div>
        <div>
        <label for="descricao" class="block text-sm font-medium text-slate-700">Descrição / Recomendações de Uso</label>
        <textarea id="descricao" name="descricao" rows="3"
 class="mt-1 block w-full rounded-md border border-slate-300 px-3 py-2 text-sm focus:border-emerald-600 focus:outline-none focus:ring-2 focus:ring-emerald-600/20"
 placeholder="Explique como este material ajuda os alunos da turma ou idioma...">{{ old('descricao', $data->descricao ?? '') }}</textarea>
 @error('descricao')
 <div class="mt-1 text-sm text-red-700">{{ $message }}</div>
 @enderror
 </div>
        <div>
        <label for="link_digital" class="block text-sm font-medium text-slate-700">Link de Acesso Externo (Opcional)</label>
        <input type="url" id="link_digital" name="link_digital"
 class="mt-1 block w-full rounded-md border border-slate-300 px-3 py-2 text-sm focus:border-emerald-600 focus:outline-none focus:ring-2 focus:ring-emerald-600/20"
 value="{{ old('link_digital', $data->link_digital ?? '') }}" placeholder="https://..." maxlength="255">
 @error('link_digital')
 <div class="mt-1 text-sm text-red-700">{{ $message }}</div>
 @enderror
 </div>
        <div>
        <label for="imagem" class="block text-sm font-medium text-slate-700">Imagem / Capa do Material Extra</label>
 @if ($data->imagem)
 <div class="flex items-center gap-3 my-2">
        <img src="{{ \Illuminate\Support\Facades\Storage::url($data->imagem) }}"
 class="h-16 w-28 rounded-md object-cover border border-slate-200"
 alt="Imagem atual de {{ $data->titulo }}">
        <span class="text-xs text-slate-500">Imagem atual cadastrada</span>
        </div>
 @endif
 <input type="file" id="imagem" name="imagem"
 class="mt-1 block w-full text-sm text-slate-700 file:mr-3 file:rounded-md file:border-0 file:bg-slate-100 file:px-3 file:py-2 file:font-medium file:text-slate-700 hover:file:bg-slate-200 cursor-pointer"
 accept="image/jpeg,image/png,image/webp">
        <p class="mt-1 text-xs text-slate-500">Formatos aceitos: JPG, PNG ou WEBP (máx. 2MB).</p>
 @error('imagem')
 <div class="mt-1 text-sm text-red-700">{{ $message }}</div>
 @enderror
 </div>
        </div>
        <div class="flex flex-wrap items-center gap-3 border-t border-slate-200 pt-5">
        <button type="submit"
 class="rounded-md bg-emerald-700 px-4 py-2 text-sm font-medium text-white hover:bg-emerald-800 transition-colors shadow-xs">
 {{ $data->exists ? 'Salvar alterações' : 'Cadastrar material extra' }}
 </button>
        <a href="{{ route('material-extra.index') }}"
 class="rounded-md border border-slate-300 px-4 py-2 text-sm font-medium text-slate-700 hover:bg-slate-50 transition-colors">
 Cancelar
 </a>
        </div>
        </form>
        </section>
@stop
