@extends('main')
@section('titulo', 'Criar Conta')
@section('conteudo')
 <section class="mx-auto max-w-md py-6">
        <div class="rounded-2xl border border-slate-200 bg-white p-8 shadow-sm space-y-6">
        <div class="text-center space-y-2">
        <h1 class="text-2xl font-bold text-slate-900">Criar Conta</h1>
        <p class="text-xs text-slate-500">Cadastre um novo acesso para a Escola de Idiomas Vision.</p>
        </div>
        <form action="{{ route('register.post') }}" method="post" class="space-y-4">
 @csrf

 <div>
        <label for="name" class="block text-sm font-medium text-slate-700">Nome Completo</label>
        <input type="text" id="name" name="name" value="{{ old('name') }}" required autofocus
 placeholder="Ex: Ana Paula Costa"
 class="mt-1 block w-full rounded-md border border-slate-300 px-3 py-2 text-sm focus:border-emerald-600 focus:outline-none focus:ring-2 focus:ring-emerald-600/20">
 @error('name')
 <div class="mt-1 text-xs text-red-700">{{ $message }}</div>
 @enderror
 </div>
        <div>
        <label for="email" class="block text-sm font-medium text-slate-700">E-mail</label>
        <input type="email" id="email" name="email" value="{{ old('email') }}" required
 placeholder="usuario@visionidiomas.com.br"
 class="mt-1 block w-full rounded-md border border-slate-300 px-3 py-2 text-sm focus:border-emerald-600 focus:outline-none focus:ring-2 focus:ring-emerald-600/20">
 @error('email')
 <div class="mt-1 text-xs text-red-700">{{ $message }}</div>
 @enderror
 </div>
        <div>
        <label for="password" class="block text-sm font-medium text-slate-700">Senha (mínimo 6 caracteres)</label>
        <input type="password" id="password" name="password" required minlength="6"
 class="mt-1 block w-full rounded-md border border-slate-300 px-3 py-2 text-sm focus:border-emerald-600 focus:outline-none focus:ring-2 focus:ring-emerald-600/20">
 @error('password')
 <div class="mt-1 text-xs text-red-700">{{ $message }}</div>
 @enderror
 </div>
        <div>
        <label for="password_confirmation" class="block text-sm font-medium text-slate-700">Confirmar Senha</label>
        <input type="password" id="password_confirmation" name="password_confirmation" required minlength="6"
 class="mt-1 block w-full rounded-md border border-slate-300 px-3 py-2 text-sm focus:border-emerald-600 focus:outline-none focus:ring-2 focus:ring-emerald-600/20">
        </div>
        <button type="submit"
 class="w-full rounded-lg bg-emerald-700 px-4 py-2.5 text-sm font-semibold text-white hover:bg-emerald-800 transition-colors shadow-xs">
 Cadastrar e Entrar
 </button>
        </form>
        <p class="text-center text-xs text-slate-500">
 Já possui conta? <a href="{{ route('login') }}" class="font-semibold text-emerald-700 hover:underline">Entrar</a>
        </p>
        </div>
        </section>
@stop

