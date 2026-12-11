@extends('main')
@section('titulo', 'Início')
@section('conteudo')
 <div class="space-y-12">
        <!-- Hero Section -->
        <section class="rounded-2xl bg-gradient-to-br from-emerald-800 to-emerald-950 px-6 py-12 text-white shadow-lg sm:px-12 sm:py-16">
        <div class="max-w-3xl space-y-4">
        <span class="inline-flex items-center rounded-full bg-emerald-500/20 px-3 py-1 text-xs font-semibold text-emerald-200 border border-emerald-400/30"> Portal Institucional
 </span>
        <h1 class="text-3xl font-extrabold tracking-tight sm:text-5xl">
 Escola de Idiomas Vision
 </h1>
        <p class="text-base text-emerald-100 sm:text-lg leading-relaxed">
 Conectando você ao mundo através de fluência real, imersão cultural, metodologia comunicativa e preparação para certificações internacionais de proficiência.
 </p>
        <div class="flex flex-wrap gap-4 pt-4">
        <a href="{{ route('professor.index') }}"
 class="inline-flex items-center justify-center rounded-lg bg-white px-5 py-2.5 text-sm font-semibold text-emerald-900 shadow-sm hover:bg-emerald-50 transition-colors">
 Acessar Corpo Docente
 </a>
        <a href="{{ route('turma.index') }}"
 class="inline-flex items-center justify-center rounded-lg bg-emerald-700/80 border border-emerald-500 px-5 py-2.5 text-sm font-semibold text-white hover:bg-emerald-600 transition-colors">
 Gerenciar Turmas de Idiomas
 </a>
        </div>
        </div>
        </section>
        <!-- Informações Institucionais (Histórico e Missão) -->
        <section class="grid gap-8 lg:grid-cols-2">
        <div class="rounded-xl border border-slate-200 bg-white p-6 shadow-xs sm:p-8 space-y-4">
        <div class="flex items-center gap-3 text-emerald-800">
        <div class="p-2 bg-emerald-50 rounded-lg">
        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 01-9 9m9-9a9 9 0 00-9-9m9 9H3m9 9a9 9 0 01-9-9m9 9c1.657 0 3-4.03 3-9s-1.343-9-3-9m0 18c-1.657 0-3-4.03-3-9s1.343-9 3-9m-9 9a9 9 0 019-9" />
        </svg>
        </div>
        <h2 class="text-xl font-bold text-slate-900">Histórico da Escola de Idiomas</h2>
        </div>
        <p class="text-sm text-slate-600 leading-relaxed">
 Fundada em 2005, a Escola de Idiomas Vision nasceu com o propósito de transformar o aprendizado de línguas estrangeiras em uma experiência viva, prática e comunicativa. Ao longo de mais de duas décadas, consolidou-se como referência no ensino de idiomas e na preparação de estudantes e profissionais para certificações internacionais (Cambridge, TOEFL, IELTS, DELE e DELF).
 </p>
        <div class="grid grid-cols-2 gap-4 pt-2 border-t border-slate-100 text-xs">
        <div>
        <span class="block font-semibold text-slate-900">Missão:</span>
        <span class="text-slate-500">Desenvolver a fluência comunicativa e a autonomia cultural dos estudantes em diferentes idiomas.</span>
        </div>
        <div>
        <span class="block font-semibold text-slate-900">Valores:</span>
        <span class="text-slate-500">Imersão cultural, excelência pedagógica, acolhimento, inovação e respeito à diversidade.</span>
        </div>
        </div>
        </div>
        <!-- Horários de Funcionamento -->
        <div class="rounded-xl border border-slate-200 bg-white p-6 shadow-xs sm:p-8 space-y-4">
        <div class="flex items-center gap-3 text-emerald-800">
        <div class="p-2 bg-emerald-50 rounded-lg">
        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
        </svg>
        </div>
        <h2 class="text-xl font-bold text-slate-900">Horários de Funcionamento</h2>
        </div>
        <ul class="space-y-3 text-sm text-slate-600">
        <li class="flex items-center justify-between pb-2 border-b border-slate-100">
        <span class="font-medium text-slate-800">Atendimento da Secretaria:</span>
        <span class="text-slate-600">Seg a Sex, 08h00 às 20h00 Sáb, 08h00 às 13h00</span>
        </li>
        <li class="flex items-center justify-between pb-2 border-b border-slate-100">
        <span class="font-medium text-slate-800">Turmas Matutinas:</span>
        <span class="text-slate-600">08h00 às 12h00</span>
        </li>
        <li class="flex items-center justify-between pb-2 border-b border-slate-100">
        <span class="font-medium text-slate-800">Turmas Vespertinas (Kids & Teens):</span>
        <span class="text-slate-600">13h30 às 18h00</span>
        </li>
        <li class="flex items-center justify-between">
        <span class="font-medium text-slate-800">Turmas Noturnas & Business:</span>
        <span class="text-slate-600">18h30 às 22h00</span>
        </li>
        </ul>
        </div>
        </section>
        <!-- Cursos de Idiomas Ofertados -->
        <section class="space-y-6">
        <div class="border-b border-slate-200 pb-3">
        <h2 class="text-2xl font-bold text-slate-900">Idiomas e Programas Ofertados</h2>
        <p class="text-sm text-slate-500 mt-1">Grade estruturada conforme o Quadro Comum Europeu de Referência para Línguas (CEFR: A1 a C2).</p>
        </div>
        <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-4">
        <div class="rounded-lg border border-slate-200 bg-white p-5 shadow-xs hover:border-emerald-500 transition-all">
        <span class="inline-block px-2 py-1 text-xs font-semibold rounded bg-emerald-100 text-emerald-800 mb-2">CEFR A1 – C2</span>
        <h3 class="font-bold text-slate-900">Inglês Completo</h3>
        <p class="mt-2 text-xs text-slate-600 leading-relaxed">
 Turmas Kids, Teens e Adultos do nível iniciante ao avançado com foco em conversação, listening, leitura e escrita desde o primeiro dia.
 </p>
        </div>
        <div class="rounded-lg border border-slate-200 bg-white p-5 shadow-xs hover:border-emerald-500 transition-all">
        <span class="inline-block px-2 py-1 text-xs font-semibold rounded bg-emerald-100 text-emerald-800 mb-2">Certificações</span>
        <h3 class="font-bold text-slate-900">TOEFL, IELTS & Cambridge</h3>
        <p class="mt-2 text-xs text-slate-600 leading-relaxed">
 Preparatório intensivo com simulados oficiais, treinos de speaking e estratégias focadas em alta pontuação internacional.
 </p>
        </div>
        <div class="rounded-lg border border-slate-200 bg-white p-5 shadow-xs hover:border-emerald-500 transition-all">
        <span class="inline-block px-2 py-1 text-xs font-semibold rounded bg-emerald-100 text-emerald-800 mb-2">Multilíngue</span>
        <h3 class="font-bold text-slate-900">Espanhol, Francês e Alemão</h3>
        <p class="mt-2 text-xs text-slate-600 leading-relaxed">
 Cursos regulares e intensivos voltados para intercâmbio, viagens, cultura internacional e exames DELE, DELF e Goethe.
 </p>
        </div>
        <div class="rounded-lg border border-slate-200 bg-white p-5 shadow-xs hover:border-emerald-500 transition-all">
        <span class="inline-block px-2 py-1 text-xs font-semibold rounded bg-emerald-100 text-emerald-800 mb-2">Corporativo</span>
        <h3 class="font-bold text-slate-900">Business & Conversação</h3>
        <p class="mt-2 text-xs text-slate-600 leading-relaxed">
 Aulas práticas voltadas para reuniões, apresentações executivas, entrevistas internacionais e clubes semanais de conversação.
 </p>
        </div>
        </div>
        </section>
        <!-- Endereço e Contato Completo -->
        <section class="rounded-xl border border-slate-200 bg-white p-6 shadow-xs sm:p-8">
        <h2 class="text-xl font-bold text-slate-900 mb-6">Localização e Canais de Contato</h2>
        <div class="grid gap-6 md:grid-cols-3">
        <div class="space-y-2">
        <h3 class="text-sm font-semibold text-slate-800 uppercase tracking-wide">Endereço Completo</h3>
        <p class="text-sm text-slate-600">
 Av. das Nações, nº 1500<br>
 Bairro Bela Vista &bull; São Paulo - SP<br>
 CEP: 01311-000
 </p>
        </div>
        <div class="space-y-2">
        <h3 class="text-sm font-semibold text-slate-800 uppercase tracking-wide">Telefones e WhatsApp</h3>
        <p class="text-sm text-slate-600">
 Central de Atendimento: (11) 3456-7890<br>
 WhatsApp da Secretaria: (11) 98765-4321<br>
 Teste de Nivelamento: (11) 98888-1122
 </p>
        </div>
        <div class="space-y-2">
        <h3 class="text-sm font-semibold text-slate-800 uppercase tracking-wide">E-mails Oficiais</h3>
        <p class="text-sm text-slate-600">
 Secretaria Geral: secretaria@visionidiomas.com.br<br>
 Coordenação Pedagógica: coordenacao@visionidiomas.com.br<br>
 Ouvidoria: ouvidoria@visionidiomas.com.br
 </p>
        </div>
        </div>
        </section>
        </div>
@stop
