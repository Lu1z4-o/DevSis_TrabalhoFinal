<!DOCTYPE html>
        <html lang="pt-BR">
        <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>@yield('titulo', 'Início') - Escola de Idiomas Vision</title>
 @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
 @vite(['resources/css/app.css', 'resources/js/app.js'])
 @endif
</head>
        <body class="min-h-screen bg-slate-50 text-slate-900 antialiased flex flex-col">
        <!-- Header Principal -->
        <header class="border-b border-slate-200 bg-white sticky top-0 z-30 shadow-xs">
        <div class="mx-auto flex max-w-7xl items-center justify-between px-4 py-3 sm:px-6 lg:px-8">
        <div class="flex items-center gap-3">
        <a href="{{ route('home') }}" class="flex items-center gap-2 text-lg font-bold text-emerald-800 tracking-tight">
        <svg class="w-7 h-7 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 01-9 9m9-9a9 9 0 00-9-9m9 9H3m9 9a9 9 0 01-9-9m9 9c1.657 0 3-4.03 3-9s-1.343-9-3-9m0 18c-1.657 0-3-4.03-3-9s1.343-9 3-9m-9 9a9 9 0 019-9" />
        </svg>
        <span>Escola de Idiomas Vision</span>
        </a>
        </div>
        <div class="flex items-center gap-2 text-xs">
 @auth
 <a href="{{ route('portal.aluno') }}"
 class="rounded-md border border-emerald-300 bg-emerald-50 px-3 py-1.5 font-semibold text-emerald-800 hover:bg-emerald-100 transition-colors">
 Portal do Aluno
 </a>
        <a href="{{ route('relatorios.index') }}"
 class="rounded-md border border-amber-300 bg-amber-50 px-3 py-1.5 font-bold text-amber-900 hover:bg-amber-100 transition-colors">
 Painel Sócios
 </a>
        <span class="hidden sm:inline-block text-slate-500 pl-2 border-l border-slate-200">
 {{ auth()->user()->name }}
 </span>
        <form action="{{ route('logout') }}" method="post" class="inline">
 @csrf
 <button type="submit"
 class="rounded-md border border-red-200 bg-red-50 px-3 py-1.5 font-semibold text-red-700 hover:bg-red-100 transition-colors">
 Sair
 </button>
        </form>
 @else
 <a href="{{ route('login') }}"
 class="rounded-md bg-emerald-700 px-4 py-1.5 font-semibold text-white hover:bg-emerald-800 transition-colors shadow-xs">
 Entrar
 </a>
        <a href="{{ route('register') }}"
 class="rounded-md border border-slate-300 bg-white px-3 py-1.5 font-semibold text-slate-700 hover:bg-slate-50 transition-colors">
 Criar Conta
 </a>
 @endauth
 </div>
        </div>
        <!-- Sub-Barra de Navegação em Módulos Completos -->
        <div class="border-t border-slate-100 bg-slate-50/70 overflow-x-auto">
        <div class="mx-auto flex max-w-7xl items-center gap-1 px-4 py-1.5 sm:px-6 lg:px-8 text-xs font-medium">
        <a href="{{ route('home') }}"
 class="px-2.5 py-1.5 rounded transition-colors {{ request()->routeIs('home') ? 'bg-emerald-700 text-white font-semibold' : 'text-slate-600 hover:text-slate-900 hover:bg-slate-200/60' }}">
 Início
 </a>
        <span class="text-slate-300 mx-1">|</span>
        <a href="{{ route('professor.index') }}"
 class="px-2.5 py-1.5 rounded transition-colors {{ request()->routeIs('professor.*') ? 'bg-emerald-700 text-white font-semibold' : 'text-slate-600 hover:text-slate-900 hover:bg-slate-200/60' }}">
 Professores
 </a>
        <a href="{{ route('turma.index') }}"
 class="px-2.5 py-1.5 rounded transition-colors {{ request()->routeIs('turma.*') ? 'bg-emerald-700 text-white font-semibold' : 'text-slate-600 hover:text-slate-900 hover:bg-slate-200/60' }}">
 Turmas & Salas
 </a>
        <a href="{{ route('aluno.index') }}"
 class="px-2.5 py-1.5 rounded transition-colors {{ request()->routeIs('aluno.*') ? 'bg-emerald-700 text-white font-semibold' : 'text-slate-600 hover:text-slate-900 hover:bg-slate-200/60' }}">
 Alunos & Funcionários
 </a>
        <a href="{{ route('aula.index') }}"
 class="px-2.5 py-1.5 rounded transition-colors {{ request()->routeIs('aula.*') ? 'bg-emerald-700 text-white font-semibold' : 'text-slate-600 hover:text-slate-900 hover:bg-slate-200/60' }}">
 Calendário de Aulas
 </a>
        <a href="{{ route('avaliacao.index') }}"
 class="px-2.5 py-1.5 rounded transition-colors {{ request()->routeIs('avaliacao.*') || request()->routeIs('frequencia.*') ? 'bg-emerald-700 text-white font-semibold' : 'text-slate-600 hover:text-slate-900 hover:bg-slate-200/60' }}">
 Avaliações & Notas
 </a>
        <span class="text-slate-300 mx-1">|</span>
        <a href="{{ route('aviso.index') }}"
 class="px-2.5 py-1.5 rounded transition-colors {{ request()->routeIs('aviso.*') ? 'bg-emerald-700 text-white font-semibold' : 'text-slate-600 hover:text-slate-900 hover:bg-slate-200/60' }}">
 Mural de Avisos
 </a>
        <a href="{{ route('material.index') }}"
 class="px-2.5 py-1.5 rounded transition-colors {{ request()->routeIs('material.*') ? 'bg-emerald-700 text-white font-semibold' : 'text-slate-600 hover:text-slate-900 hover:bg-slate-200/60' }}">
 Recursos Digitais
 </a>
        <a href="{{ route('material-extra.index') }}"
 class="px-2.5 py-1.5 rounded transition-colors {{ request()->routeIs('material-extra.*') ? 'bg-emerald-700 text-white font-semibold' : 'text-slate-600 hover:text-slate-900 hover:bg-slate-200/60' }}">
 Materiais Extras
 </a>
        <a href="{{ route('evento.index') }}"
 class="px-2.5 py-1.5 rounded transition-colors {{ request()->routeIs('evento.*') ? 'bg-emerald-700 text-white font-semibold' : 'text-slate-600 hover:text-slate-900 hover:bg-slate-200/60' }}">
 Eventos Culturais
 </a>
        <span class="text-slate-300 mx-1">|</span>
        <a href="{{ route('mensalidade.index') }}"
 class="px-2.5 py-1.5 rounded transition-colors {{ request()->routeIs('mensalidade.*') ? 'bg-emerald-700 text-white font-semibold' : 'text-slate-600 hover:text-slate-900 hover:bg-slate-200/60' }}">
 Mensalidades (PIX/Boleto)
 </a>
        <a href="{{ route('relatorios.index') }}"
 class="px-2.5 py-1.5 rounded transition-colors {{ request()->routeIs('relatorios.*') || request()->routeIs('despesa.*') ? 'bg-emerald-700 text-white font-semibold' : 'text-slate-600 hover:text-slate-900 hover:bg-slate-200/60' }}">
 DRE & Balanço
 </a>
        </div>
        </div>
        </header>
        <main class="mx-auto w-full max-w-7xl px-4 py-8 sm:px-6 lg:px-8 flex-1">
 @if (session('success'))
 <div class="mb-6 rounded-md border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-900 flex items-center justify-between shadow-xs" role="alert">
        <div class="flex items-center gap-2">
        <svg class="h-5 w-5 text-emerald-600 shrink-0" fill="currentColor" viewBox="0 0 20 20" aria-hidden="true">
        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
        </svg>
        <span>{{ session('success') }}</span>
        </div>
        </div>
 @endif

 @if (session('error'))
 <div class="mb-6 rounded-md border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-900 flex items-center justify-between shadow-xs" role="alert">
        <div class="flex items-center gap-2">
        <svg class="h-5 w-5 text-red-600 shrink-0" fill="currentColor" viewBox="0 0 20 20" aria-hidden="true">
        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd" />
        </svg>
        <span>{{ session('error') }}</span>
        </div>
        </div>
 @endif

 @yield('conteudo')
 </main>
        <footer class="border-t border-slate-200 bg-white py-4 mt-auto">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 flex flex-col sm:flex-row items-center justify-between text-xs text-slate-500 gap-2">
        <span>&copy; {{ date('Y') }} Escola de Idiomas Vision &bull; Todos os Requisitos Funcionais e Não-Funcionais Integrados</span>
        <span>Sistema em Produção Local &bull; PHP 8.5 &bull; Laravel Framework</span>
        </div>
        </footer>
        </body>
        </html>
