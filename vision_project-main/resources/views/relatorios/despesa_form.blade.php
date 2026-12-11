@extends('main')
@section('titulo', $data->exists ? 'Editar Despesa / Compra' : 'Registrar Despesa / Compra')
@section('conteudo')
 <section class="mx-auto max-w-2xl space-y-6">
        <div>
        <h1 class="text-2xl font-semibold text-slate-900">
 {{ $data->exists ? 'Editar Despesa da Escola' : 'Registrar Despesa da Escola' }}
 </h1>
        <p class="text-sm text-slate-500 mt-1">Registro e atualização de compras de insumos ou manutenção de infraestrutura.</p>
        </div>
        <form action="{{ $data->exists ? route('despesa.update', $data) : route('despesa.store') }}" method="post"
 class="space-y-5 rounded-md border border-slate-200 bg-white p-6 shadow-xs">
 @csrf
 @if ($data->exists)
 @method('PUT')
 @endif

 <div class="space-y-4">
        <div>
        <label for="tipo" class="block text-sm font-medium text-slate-700">Tipo de Saída Financeira <span class="text-red-500">*</span></label>
        <select id="tipo" name="tipo" required
 class="mt-1 block w-full rounded-md border border-slate-300 bg-white px-3 py-2 text-sm focus:border-emerald-600 focus:outline-none focus:ring-2 focus:ring-emerald-600/20">
        <option value="insumo" {{ old('tipo', $data->tipo ?? '') === 'insumo' ? 'selected' : '' }}>Compra de Insumo Didático / Operacional</option>
        <option value="manutencao" {{ old('tipo', $data->tipo ?? '') === 'manutencao' ? 'selected' : '' }}>Manutenção da Infraestrutura</option>
        </select>
 @error('tipo')
 <div class="mt-1 text-sm text-red-700">{{ $message }}</div>
 @enderror
 </div>
        <div>
        <label for="descricao" class="block text-sm font-medium text-slate-700">Descrição do Item / Serviço <span class="text-red-500">*</span></label>
        <input type="text" id="descricao" name="descricao"
 class="mt-1 block w-full rounded-md border border-slate-300 px-3 py-2 text-sm focus:border-emerald-600 focus:outline-none focus:ring-2 focus:ring-emerald-600/20"
 value="{{ old('descricao', $data->descricao ?? '') }}" placeholder="Ex: Headsets para laboratório de idiomas / Manutenção ar-condicionado salas" required maxlength="150">
 @error('descricao')
 <div class="mt-1 text-sm text-red-700">{{ $message }}</div>
 @enderror
 </div>
        <div class="grid gap-4 sm:grid-cols-2">
        <div>
        <label for="quantidade" class="block text-sm font-medium text-slate-700">Quantidade <span class="text-red-500">*</span></label>
        <input type="number" min="1" id="quantidade" name="quantidade"
 class="mt-1 block w-full rounded-md border border-slate-300 px-3 py-2 text-sm focus:border-emerald-600 focus:outline-none focus:ring-2 focus:ring-emerald-600/20"
 value="{{ old('quantidade', $data->quantidade ?? 1) }}" required>
 @error('quantidade')
 <div class="mt-1 text-sm text-red-700">{{ $message }}</div>
 @enderror
 </div>
        <div>
        <label for="valor" class="block text-sm font-medium text-slate-700">Valor Total Pago (R$) <span class="text-red-500">*</span></label>
        <input type="number" step="0.01" min="0.01" id="valor" name="valor"
 class="mt-1 block w-full rounded-md border border-slate-300 px-3 py-2 text-sm focus:border-emerald-600 focus:outline-none focus:ring-2 focus:ring-emerald-600/20"
 value="{{ old('valor', $data->valor ?? '') }}" placeholder="0.00" required>
 @error('valor')
 <div class="mt-1 text-sm text-red-700">{{ $message }}</div>
 @enderror
 </div>
        </div>
        <div class="grid gap-4 sm:grid-cols-2">
        <div>
        <label for="fornecedor" class="block text-sm font-medium text-slate-700">Fornecedor / Prestador de Serviço</label>
        <input type="text" id="fornecedor" name="fornecedor"
 class="mt-1 block w-full rounded-md border border-slate-300 px-3 py-2 text-sm focus:border-emerald-600 focus:outline-none focus:ring-2 focus:ring-emerald-600/20"
 value="{{ old('fornecedor', $data->fornecedor ?? '') }}" placeholder="Ex: Papelaria Modelo / Refrigeração Silva" maxlength="100">
 @error('fornecedor')
 <div class="mt-1 text-sm text-red-700">{{ $message }}</div>
 @enderror
 </div>
        <div>
        <label for="data_registro" class="block text-sm font-medium text-slate-700">Data da Despesa / Compra <span class="text-red-500">*</span></label>
        <input type="date" id="data_registro" name="data_registro"
 class="mt-1 block w-full rounded-md border border-slate-300 px-3 py-2 text-sm focus:border-emerald-600 focus:outline-none focus:ring-2 focus:ring-emerald-600/20"
 value="{{ old('data_registro', $data->data_registro ? $data->data_registro->format('Y-m-d') : date('Y-m-d')) }}" required>
 @error('data_registro')
 <div class="mt-1 text-sm text-red-700">{{ $message }}</div>
 @enderror
 </div>
        </div>
        <div>
        <label for="observacoes" class="block text-sm font-medium text-slate-700">Observações Adicionais</label>
        <textarea id="observacoes" name="observacoes" rows="2"
 class="mt-1 block w-full rounded-md border border-slate-300 px-3 py-2 text-sm focus:border-emerald-600 focus:outline-none focus:ring-2 focus:ring-emerald-600/20"
 placeholder="Número da nota fiscal, garantia ou detalhes adicionais...">{{ old('observacoes', $data->observacoes ?? '') }}</textarea>
        </div>
        </div>
        <div class="flex flex-wrap items-center gap-3 border-t border-slate-200 pt-5">
        <button type="submit"
 class="rounded-md bg-emerald-700 px-4 py-2 text-sm font-medium text-white hover:bg-emerald-800 transition-colors shadow-xs">
 {{ $data->exists ? 'Atualizar Despesa' : 'Salvar no Balanço Financeiro' }}
 </button>
        <a href="{{ route('relatorios.index') }}"
 class="rounded-md border border-slate-300 px-4 py-2 text-sm font-medium text-slate-700 hover:bg-slate-50 transition-colors">
 Cancelar
 </a>
        </div>
        </form>
        </section>
@stop
