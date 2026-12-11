@extends('main')
@section('titulo', 'Entrar no Sistema')
@section('conteudo')
 <section class="mx-auto max-w-md py-6">
        <div class="rounded-2xl border border-slate-200 bg-white p-8 shadow-sm space-y-6">
        <div class="text-center space-y-2">
        <div class="mx-auto flex size-12 items-center justify-center rounded-xl bg-emerald-50 text-emerald-700 border border-emerald-200">
        <svg class="size-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
        </svg>
        </div>
        <h1 class="text-2xl font-bold text-slate-900">Acesso ao Sistema</h1>
        <p class="text-xs text-slate-500">Entre com sua conta da Escola de Idiomas Vision para gerenciar os módulos.</p>
        </div>
        <form action="{{ route('login.post') }}" method="post" class="space-y-4">
 @csrf

 <div>
        <label for="email" class="block text-sm font-medium text-slate-700">E-mail</label>
        <input type="email" id="email" name="email" value="{{ old('email') }}" required autofocus
 placeholder="admin@visionidiomas.com.br"
 class="mt-1 block w-full rounded-md border border-slate-300 px-3 py-2 text-sm focus:border-emerald-600 focus:outline-none focus:ring-2 focus:ring-emerald-600/20">
 @error('email')
 <div class="mt-1 text-xs text-red-700">{{ $message }}</div>
 @enderror
 </div>
        <div>
        <label for="password" class="block text-sm font-medium text-slate-700">Senha</label>
        <input type="password" id="password" name="password" required placeholder=" "
 class="mt-1 block w-full rounded-md border border-slate-300 px-3 py-2 text-sm focus:border-emerald-600 focus:outline-none focus:ring-2 focus:ring-emerald-600/20">
 @error('password')
 <div class="mt-1 text-xs text-red-700">{{ $message }}</div>
 @enderror
 </div>
        <div class="flex items-center justify-between text-xs">
        <label class="inline-flex items-center gap-2 text-slate-600 cursor-pointer">
        <input type="checkbox" name="remember" class="rounded border-slate-300 text-emerald-700 focus:ring-emerald-600">
        <span>Manter sessão conectada</span>
        </label>
        <a href="{{ route('register') }}" class="font-semibold text-emerald-700 hover:underline">Criar conta</a>
        </div>
        <button type="submit"
 class="w-full rounded-lg bg-emerald-700 px-4 py-2.5 text-sm font-semibold text-white hover:bg-emerald-800 transition-colors shadow-xs">
 Entrar
 </button>
        </form>
        <div class="rounded-lg border border-emerald-200 bg-emerald-50/60 p-3 text-xs text-emerald-900 space-y-1">
        <div class="font-bold">Acesso de Demonstração (Seeder):</div>
        <div>E-mail: <code class="font-mono font-semibold">admin@visionidiomas.com.br</code></div>
        <div>Senha: <code class="font-mono font-semibold">12345678</code></div>
        </div>
        </div>
        </section>
@stop

