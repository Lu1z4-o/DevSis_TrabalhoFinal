@extends('main')
@section('titulo', $data->exists ? 'Editar Evento Cultural' : 'Novo Evento Cultural')
@section('conteudo')
 <section class="mx-auto max-w-2xl space-y-6">
        <div>
        <h1 class="text-2xl font-semibold text-slate-900">
 {{ $data->exists ? 'Editar evento cultural' : 'Novo evento cultural' }}
 </h1>
        <p class="text-sm text-slate-500 mt-1">Cadastro de eventos com limite de participantes e local.</p>
        </div>
        <form action="{{ $data->exists ? route('evento.update', $data) : route('evento.store') }}"
 method="post" enctype="multipart/form-data" class="space-y-5 rounded-md border border-slate-200 bg-white p-6 shadow-xs">
 @csrf
 @if ($data->exists)
 @method('PUT')
 @endif

 <div class="space-y-4">
        <div>
        <label for="titulo" class="block text-sm font-medium text-slate-700">Nome do Evento <span class="text-red-500">*</span></label>
        <input type="text" id="titulo" name="titulo"
 class="mt-1 block w-full rounded-md border border-slate-300 px-3 py-2 text-sm focus:border-emerald-600 focus:outline-none focus:ring-2 focus:ring-emerald-600/20"
 value="{{ old('titulo', $data->titulo ?? '') }}" placeholder="Ex: International Cultural Night & Conversation Club 2026" required maxlength="150">
 @error('titulo')
 <div class="mt-1 text-sm text-red-700">{{ $message }}</div>
 @enderror
 </div>
        <div>
        <label for="descricao" class="block text-sm font-medium text-slate-700">Descrição / Programação</label>
        <textarea id="descricao" name="descricao" rows="3"
 class="mt-1 block w-full rounded-md border border-slate-300 px-3 py-2 text-sm focus:border-emerald-600 focus:outline-none focus:ring-2 focus:ring-emerald-600/20"
 placeholder="Detalhes da atividade, público-alvo e cronograma...">{{ old('descricao', $data->descricao ?? '') }}</textarea>
 @error('descricao')
 <div class="mt-1 text-sm text-red-700">{{ $message }}</div>
 @enderror
 </div>
        <div class="grid gap-4 sm:grid-cols-2">
        <div>
        <label for="inicio_em" class="block text-sm font-medium text-slate-700">Data e Horário de Início <span class="text-red-500">*</span></label>
        <input type="datetime-local" id="inicio_em" name="inicio_em"
 class="mt-1 block w-full rounded-md border border-slate-300 px-3 py-2 text-sm focus:border-emerald-600 focus:outline-none focus:ring-2 focus:ring-emerald-600/20"
 value="{{ old('inicio_em', $data->inicio_em ? $data->inicio_em->format('Y-m-d\TH:i') : '') }}" required>
 @error('inicio_em')
 <div class="mt-1 text-sm text-red-700">{{ $message }}</div>
 @enderror
 </div>
        <div>
        <label for="fim_em" class="block text-sm font-medium text-slate-700">Data e Horário de Término</label>
        <input type="datetime-local" id="fim_em" name="fim_em"
 class="mt-1 block w-full rounded-md border border-slate-300 px-3 py-2 text-sm focus:border-emerald-600 focus:outline-none focus:ring-2 focus:ring-emerald-600/20"
 value="{{ old('fim_em', $data->fim_em ? $data->fim_em->format('Y-m-d\TH:i') : '') }}">
 @error('fim_em')
 <div class="mt-1 text-sm text-red-700">{{ $message }}</div>
 @enderror
 </div>
        </div>
        <div class="grid gap-4 sm:grid-cols-2">
        <div>
        <label for="local" class="block text-sm font-medium text-slate-700">Local / Espaço Físico <span class="text-red-500">*</span></label>
        <input type="text" id="local" name="local"
 class="mt-1 block w-full rounded-md border border-slate-300 px-3 py-2 text-sm focus:border-emerald-600 focus:outline-none focus:ring-2 focus:ring-emerald-600/20"
 value="{{ old('local', $data->local ?? '') }}" placeholder="Ex: Lounge de Imersão / Auditório Cambridge" required maxlength="100">
 @error('local')
 <div class="mt-1 text-sm text-red-700">{{ $message }}</div>
 @enderror
 </div>
        <div>
        <label for="limite_participantes" class="block text-sm font-medium text-slate-700">Limite de Participantes (Vagas) <span class="text-red-500">*</span></label>
        <input type="number" id="limite_participantes" name="limite_participantes" min="1" max="1000"
 class="mt-1 block w-full rounded-md border border-slate-300 px-3 py-2 text-sm focus:border-emerald-600 focus:outline-none focus:ring-2 focus:ring-emerald-600/20"
 value="{{ old('limite_participantes', $data->limite_participantes ?? 50) }}" required>
 @error('limite_participantes')
 <div class="mt-1 text-sm text-red-700">{{ $message }}</div>
 @enderror
 </div>
        </div>
        <div>
        <label for="imagem" class="block text-sm font-medium text-slate-700">Imagem / Banner do Evento</label>
 @if ($data->imagem)
 <div class="flex items-center gap-3 my-2">
        <img src="{{ \Illuminate\Support\Facades\Storage::url($data->imagem) }}"
 class="h-16 w-28 rounded-md object-cover border border-slate-200"
 alt="Banner atual de {{ $data->titulo }}">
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
 {{ $data->exists ? 'Salvar alterações' : 'Cadastrar evento' }}
 </button>
        <a href="{{ route('evento.index') }}"
 class="rounded-md border border-slate-300 px-4 py-2 text-sm font-medium text-slate-700 hover:bg-slate-50 transition-colors">
 Cancelar
 </a>
        </div>
        </form>
        </section>
@stop
