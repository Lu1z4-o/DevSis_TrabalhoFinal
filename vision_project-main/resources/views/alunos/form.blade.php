@extends('main')
@section('titulo', $data->exists ? 'Editar Cadastro' : 'Novo Cadastro')
@section('conteudo')
 <section class="mx-auto max-w-3xl space-y-6">
        <div>
        <h1 class="text-2xl font-semibold text-slate-900">
 {{ $data->exists ? 'Editar cadastro' : 'Novo aluno ou funcionário' }}
 </h1>
        <p class="text-sm text-slate-500 mt-1">Cadastro com informações completas e identificador único.</p>
        </div>
        <form action="{{ $data->exists ? route('aluno.update', $data) : route('aluno.store') }}"
 method="post" class="space-y-6 rounded-md border border-slate-200 bg-white p-6 shadow-xs">
 @csrf
 @if ($data->exists)
 @method('PUT')
 @endif

 <!-- Dados Pessoais -->
        <div class="space-y-4">
        <h2 class="text-sm font-bold text-slate-900 uppercase tracking-wide border-b border-slate-100 pb-2">1. Dados Pessoais</h2>
        <div class="grid gap-4 sm:grid-cols-2">
        <div>
        <label for="nome" class="block text-sm font-medium text-slate-700">Nome Completo <span class="text-red-500">*</span></label>
        <input type="text" id="nome" name="nome"
 class="mt-1 block w-full rounded-md border border-slate-300 px-3 py-2 text-sm focus:border-emerald-600 focus:outline-none focus:ring-2 focus:ring-emerald-600/20"
 value="{{ old('nome', $data->nome ?? '') }}" placeholder="Nome do cadastrado" required maxlength="150">
 @error('nome')
 <div class="mt-1 text-sm text-red-700">{{ $message }}</div>
 @enderror
 </div>
        <div>
        <label for="cpf" class="block text-sm font-medium text-slate-700">CPF <span class="text-red-500">*</span></label>
        <input type="text" id="cpf" name="cpf"
 class="mt-1 block w-full rounded-md border border-slate-300 px-3 py-2 text-sm focus:border-emerald-600 focus:outline-none focus:ring-2 focus:ring-emerald-600/20"
 value="{{ old('cpf', $data->cpf ?? '') }}" placeholder="000.000.000-00" required maxlength="16">
 @error('cpf')
 <div class="mt-1 text-sm text-red-700">{{ $message }}</div>
 @enderror
 </div>
        <div>
        <label for="data_nascimento" class="block text-sm font-medium text-slate-700">Data de Nascimento <span class="text-red-500">*</span></label>
        <input type="date" id="data_nascimento" name="data_nascimento"
 class="mt-1 block w-full rounded-md border border-slate-300 px-3 py-2 text-sm focus:border-emerald-600 focus:outline-none focus:ring-2 focus:ring-emerald-600/20"
 value="{{ old('data_nascimento', $data->data_nascimento ? $data->data_nascimento->format('Y-m-d') : '') }}" required>
 @error('data_nascimento')
 <div class="mt-1 text-sm text-red-700">{{ $message }}</div>
 @enderror
 </div>
        <div>
        <label for="telefone" class="block text-sm font-medium text-slate-700">Telefone / WhatsApp</label>
        <input type="text" id="telefone" name="telefone"
 class="mt-1 block w-full rounded-md border border-slate-300 px-3 py-2 text-sm focus:border-emerald-600 focus:outline-none focus:ring-2 focus:ring-emerald-600/20"
 value="{{ old('telefone', $data->telefone ?? '') }}" placeholder="(00) 00000-0000" maxlength="25">
 @error('telefone')
 <div class="mt-1 text-sm text-red-700">{{ $message }}</div>
 @enderror
 </div>
        <div class="sm:col-span-2">
        <label for="endereco" class="block text-sm font-medium text-slate-700">Endereço Residencial Completo</label>
        <input type="text" id="endereco" name="endereco"
 class="mt-1 block w-full rounded-md border border-slate-300 px-3 py-2 text-sm focus:border-emerald-600 focus:outline-none focus:ring-2 focus:ring-emerald-600/20"
 value="{{ old('endereco', $data->endereco ?? '') }}" placeholder="Rua, número, complemento, bairro, cidade - UF, CEP" maxlength="255">
 @error('endereco')
 <div class="mt-1 text-sm text-red-700">{{ $message }}</div>
 @enderror
 </div>
        </div>
        </div>
        <!-- Categoria e Turma -->
        <div class="space-y-4">
        <h2 class="text-sm font-bold text-slate-900 uppercase tracking-wide border-b border-slate-100 pb-2">2. Categoria e Vínculo Institucional</h2>
        <div class="grid gap-4 sm:grid-cols-2">
        <div>
        <label for="categoria" class="block text-sm font-medium text-slate-700">Categoria de Perfil <span class="text-red-500">*</span></label>
        <select id="categoria" name="categoria" required
 class="mt-1 block w-full rounded-md border border-slate-300 bg-white px-3 py-2 text-sm focus:border-emerald-600 focus:outline-none focus:ring-2 focus:ring-emerald-600/20">
        <option value="aluno" {{ old('categoria', $data->categoria ?? 'aluno') === 'aluno' ? 'selected' : '' }}>Aluno</option>
        <option value="professor" {{ old('categoria', $data->categoria ?? '') === 'professor' ? 'selected' : '' }}>Professor</option>
        <option value="administrador" {{ old('categoria', $data->categoria ?? '') === 'administrador' ? 'selected' : '' }}>Administrador</option>
        <option value="socio" {{ old('categoria', $data->categoria ?? '') === 'socio' ? 'selected' : '' }}>Sócio (Acesso Integral)</option>
        </select>
 @error('categoria')
 <div class="mt-1 text-sm text-red-700">{{ $message }}</div>
 @enderror
 </div>
        <div>
        <label for="turma_id" class="block text-sm font-medium text-slate-700">Turma (Para Alunos)</label>
        <select id="turma_id" name="turma_id"
 class="mt-1 block w-full rounded-md border border-slate-300 bg-white px-3 py-2 text-sm focus:border-emerald-600 focus:outline-none focus:ring-2 focus:ring-emerald-600/20">
        <option value="">Sem turma vinculada</option>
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
        </div>
        </div>
        <!-- Dados do Responsável -->
        <div class="space-y-4">
        <h2 class="text-sm font-bold text-slate-900 uppercase tracking-wide border-b border-slate-100 pb-2">3. Contato de Responsáveis</h2>
        <div class="grid gap-4 sm:grid-cols-2">
        <div>
        <label for="nome_responsavel" class="block text-sm font-medium text-slate-700">Nome do Responsável Legal</label>
        <input type="text" id="nome_responsavel" name="nome_responsavel"
 class="mt-1 block w-full rounded-md border border-slate-300 px-3 py-2 text-sm focus:border-emerald-600 focus:outline-none focus:ring-2 focus:ring-emerald-600/20"
 value="{{ old('nome_responsavel', $data->nome_responsavel ?? '') }}" placeholder="Nome do pai, mãe ou tutor" maxlength="150">
 @error('nome_responsavel')
 <div class="mt-1 text-sm text-red-700">{{ $message }}</div>
 @enderror
 </div>
        <div>
        <label for="parentesco_responsavel" class="block text-sm font-medium text-slate-700">Parentesco</label>
        <input type="text" id="parentesco_responsavel" name="parentesco_responsavel"
 class="mt-1 block w-full rounded-md border border-slate-300 px-3 py-2 text-sm focus:border-emerald-600 focus:outline-none focus:ring-2 focus:ring-emerald-600/20"
 value="{{ old('parentesco_responsavel', $data->parentesco_responsavel ?? '') }}" placeholder="Ex: Mãe, Pai, Avô(ó), Tutor" maxlength="50">
 @error('parentesco_responsavel')
 <div class="mt-1 text-sm text-red-700">{{ $message }}</div>
 @enderror
 </div>
        <div>
        <label for="telefone_responsavel" class="block text-sm font-medium text-slate-700">Telefone do Responsável</label>
        <input type="text" id="telefone_responsavel" name="telefone_responsavel"
 class="mt-1 block w-full rounded-md border border-slate-300 px-3 py-2 text-sm focus:border-emerald-600 focus:outline-none focus:ring-2 focus:ring-emerald-600/20"
 value="{{ old('telefone_responsavel', $data->telefone_responsavel ?? '') }}" placeholder="(00) 00000-0000" maxlength="25">
 @error('telefone_responsavel')
 <div class="mt-1 text-sm text-red-700">{{ $message }}</div>
 @enderror
 </div>
        <div>
        <label for="email_responsavel" class="block text-sm font-medium text-slate-700">E-mail do Responsável</label>
        <input type="email" id="email_responsavel" name="email_responsavel"
 class="mt-1 block w-full rounded-md border border-slate-300 px-3 py-2 text-sm focus:border-emerald-600 focus:outline-none focus:ring-2 focus:ring-emerald-600/20"
 value="{{ old('email_responsavel', $data->email_responsavel ?? '') }}" placeholder="responsavel@exemplo.com" maxlength="255">
 @error('email_responsavel')
 <div class="mt-1 text-sm text-red-700">{{ $message }}</div>
 @enderror
 </div>
        </div>
        </div>
        <div class="flex flex-wrap items-center gap-3 border-t border-slate-200 pt-5">
        <button type="submit"
 class="rounded-md bg-emerald-700 px-4 py-2 text-sm font-medium text-white hover:bg-emerald-800 transition-colors shadow-xs">
 {{ $data->exists ? 'Salvar alterações' : 'Finalizar cadastro' }}
 </button>
        <a href="{{ route('aluno.index') }}"
 class="rounded-md border border-slate-300 px-4 py-2 text-sm font-medium text-slate-700 hover:bg-slate-50 transition-colors">
 Cancelar
 </a>
        </div>
        </form>
        </section>
@stop
