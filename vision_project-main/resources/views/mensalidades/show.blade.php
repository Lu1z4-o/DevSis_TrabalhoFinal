@extends('main')
@section('titulo', 'Detalhes da Mensalidade - ' . $mensalidade->mes_referencia)
@section('conteudo')
 <section class="mx-auto max-w-4xl space-y-8">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
        <a href="{{ route('mensalidade.index') }}" class="text-xs font-semibold text-emerald-800 hover:underline inline-flex items-center gap-1 mb-1">
 &larr; Voltar para Histórico Financeiro
 </a>
        <h1 class="text-2xl font-bold text-slate-900">Cobrança de Mensalidade #{{ $mensalidade->id }}</h1>
        <p class="text-xs text-slate-500">Mês de Referência: {{ $mensalidade->mes_referencia }} &bull; Aluno: {{ $mensalidade->aluno_nome }}</p>
        </div>

 @if ($mensalidade->status === 'pago')
 <div class="inline-flex items-center gap-2 rounded-full bg-emerald-100 px-4 py-1.5 text-sm font-bold text-emerald-800">
        <svg class="w-5 h-5 text-emerald-600" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" /></svg>
        <span>MENSALIDADE PAGA</span>
        </div>
 @else
 <div class="inline-flex items-center gap-2 rounded-full bg-amber-100 px-4 py-1.5 text-sm font-bold text-amber-900">
        <span class="size-2 rounded-full bg-amber-500 animate-pulse"></span>
        <span>AGUARDANDO PAGAMENTO</span>
        </div>
 @endif
 </div>
        <!-- Resumo da Cobrança -->
        <div class="grid gap-6 md:grid-cols-3">
        <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-xs">
        <span class="text-xs font-semibold text-slate-500 uppercase">Aluno & Documento</span>
        <div class="mt-2 text-base font-bold text-slate-900">{{ $mensalidade->aluno_nome }}</div>
        <div class="text-xs text-slate-600">CPF: {{ $mensalidade->aluno_cpf }}</div>
        </div>
        <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-xs">
        <span class="text-xs font-semibold text-slate-500 uppercase">Datas e Prazos</span>
        <div class="mt-2 text-sm text-slate-800">Vencimento: <strong class="text-slate-900">{{ $mensalidade->data_vencimento ? $mensalidade->data_vencimento->format('d/m/Y') : '-' }}</strong></div>
 @if ($mensalidade->data_pagamento)
 <div class="text-xs text-emerald-700 font-medium mt-1">Pago em: {{ $mensalidade->data_pagamento->format('d/m/Y H:i') }} (via {{ strtoupper($mensalidade->forma_pagamento) }})</div>
 @endif
 </div>
        <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-xs">
        <span class="text-xs font-semibold text-slate-500 uppercase">Total a Pagar</span>
        <div class="mt-2 text-2xl font-black text-slate-900">R$ {{ number_format($mensalidade->valor_final, 2, ',', '.') }}</div>
 @if ($mensalidade->desconto > 0)
 <div class="text-xs text-emerald-700 font-medium">Economia de R$ {{ number_format($mensalidade->desconto, 2, ',', '.') }} ({{ $mensalidade->desconto_motivo ?: 'Desconto' }})</div>
 @endif
 </div>
        </div>

 @if ($mensalidade->status === 'pago')
 <!-- Recibo de Pagamento Confirmado -->
        <div class="rounded-2xl border border-emerald-200 bg-emerald-50/70 p-8 shadow-xs text-center space-y-4">
        <div class="mx-auto flex size-16 items-center justify-center rounded-full bg-emerald-600 text-white">
        <svg class="size-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7" /></svg>
        </div>
        <h2 class="text-2xl font-black text-emerald-950">Comprovante de Pagamento Confirmado</h2>
        <p class="text-sm text-emerald-800 max-w-md mx-auto">
 O pagamento referente à mensalidade de <strong>{{ $mensalidade->mes_referencia }}</strong> foi devidamente processado e o histórico financeiro do aluno encontra-se atualizado.
 </p>
        <div class="pt-2 text-xs text-emerald-700 font-mono">
 Protocolo de Liquidação: {{ strtoupper(hash('sha256', $mensalidade->id . $mensalidade->data_pagamento)) }}
 </div>
        <button onclick="window.print()" class="inline-flex items-center gap-1.5 rounded-lg border border-emerald-300 bg-white px-4 py-2 text-xs font-semibold text-emerald-900 shadow-xs hover:bg-emerald-50">
        <svg class="size-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z" /></svg>
 Imprimir Comprovante
 </button>
        </div>
 @else
 <!-- Formas de Pagamento: PIX e Boleto -->
        <div class="grid gap-8 lg:grid-cols-2">
        <!-- Módulo PIX -->
        <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-xs flex flex-col justify-between space-y-5">
        <div class="space-y-4">
        <div class="flex items-center gap-3">
        <div class="size-10 rounded-lg bg-emerald-50 border border-emerald-200 flex items-center justify-center text-emerald-700 font-black">
 PIX
 </div>
        <div>
        <h2 class="text-lg font-bold text-slate-900">Pagamento via PIX</h2>
        <p class="text-xs text-slate-500">Aprovação imediata e conciliação em segundos.</p>
        </div>
        </div>
        <!-- QR Code visual simulado -->
        <div class="flex flex-col items-center justify-center rounded-xl border border-slate-200 bg-slate-50 p-6">
        <div class="p-3 bg-white rounded-lg shadow-xs border border-slate-200">
        <svg class="size-44" viewBox="0 0 100 100" fill="none">
        <rect width="100" height="100" fill="white"/>
        <rect x="10" y="10" width="25" height="25" fill="#064e3b" />
        <rect x="15" y="15" width="15" height="15" fill="white" />
        <rect x="18" y="18" width="9" height="9" fill="#064e3b" />
        <rect x="65" y="10" width="25" height="25" fill="#064e3b" />
        <rect x="70" y="15" width="15" height="15" fill="white" />
        <rect x="73" y="18" width="9" height="9" fill="#064e3b" />
        <rect x="10" y="65" width="25" height="25" fill="#064e3b" />
        <rect x="15" y="70" width="15" height="15" fill="white" />
        <rect x="18" y="73" width="9" height="9" fill="#064e3b" />
        <rect x="42" y="15" width="6" height="15" fill="#047857" />
        <rect x="52" y="25" width="8" height="8" fill="#047857" />
        <rect x="42" y="42" width="16" height="16" fill="#064e3b" />
        <rect x="65" y="45" width="12" height="6" fill="#047857" />
        <rect x="80" y="55" width="10" height="10" fill="#047857" />
        <rect x="45" y="65" width="15" height="8" fill="#047857" />
        <rect x="65" y="75" width="20" height="15" fill="#064e3b" />
        </svg>
        </div>
        <span class="mt-3 text-[11px] text-slate-500 font-medium">Abra o app do seu banco e aponte a câmera para o QR Code</span>
        </div>
        <!-- Copia e Cola -->
        <div>
        <label class="block text-xs font-semibold text-slate-700 uppercase">PIX Copia e Cola</label>
        <div class="mt-1 flex rounded-md shadow-xs">
        <input type="text" readonly id="pix_code" value="{{ $mensalidade->pix_copia_cola }}"
 class="block w-full rounded-l-md border border-slate-300 bg-slate-50 px-3 py-2 text-xs font-mono text-slate-600 focus:outline-none">
        <button type="button" onclick="navigator.clipboard.writeText(document.getElementById('pix_code').value); alert('Código PIX copiado com sucesso!');"
 class="rounded-r-md border border-l-0 border-slate-300 bg-white px-3 py-2 text-xs font-semibold text-slate-700 hover:bg-slate-50">
 Copiar
 </button>
        </div>
        </div>
        </div>
        <!-- Botão de Confirmação Instantânea PIX -->
        <form action="{{ route('mensalidade.confirmar_pagamento', $mensalidade) }}" method="post" class="pt-4 border-t border-slate-100">
 @csrf
 <input type="hidden" name="forma_pagamento" value="pix">
        <button type="submit"
 class="w-full inline-flex items-center justify-center rounded-lg bg-emerald-700 px-4 py-2.5 text-sm font-semibold text-white hover:bg-emerald-800 transition-colors shadow-xs">
        <svg class="size-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
 Confirmar Pagamento PIX
 </button>
        </form>
        </div>
        <!-- Módulo Boleto Bancário -->
        <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-xs flex flex-col justify-between space-y-5">
        <div class="space-y-4">
        <div class="flex items-center gap-3">
        <div class="size-10 rounded-lg bg-blue-50 border border-blue-200 flex items-center justify-center text-blue-700 font-bold text-xs">
 Boleto
 </div>
        <div>
        <h2 class="text-lg font-bold text-slate-900">Boleto Bancário</h2>
        <p class="text-xs text-slate-500">Registro na instituição financeira cadastrada com código de barras.</p>
        </div>
        </div>
        <!-- Ficha do Boleto -->
        <div class="rounded-xl border border-slate-200 bg-slate-50/50 p-4 space-y-3 text-xs">
        <div class="flex justify-between border-b border-slate-200 pb-2">
        <span class="font-bold text-slate-900">Banco Cooperativo Vision | 341-7</span>
        <span class="font-mono text-slate-600">Espécie: R$</span>
        </div>
        <div class="grid grid-cols-2 gap-2">
        <div>
        <span class="text-[10px] text-slate-400 uppercase">Beneficiário</span>
        <div class="font-semibold text-slate-800">Escola de Idiomas Vision Ltda</div>
        </div>
        <div>
        <span class="text-[10px] text-slate-400 uppercase">Agência / Código Cedente</span>
        <div class="font-mono text-slate-800">1234-5 / 987654-0</div>
        </div>
        </div>
        <div class="pt-2 border-t border-slate-200">
        <span class="text-[10px] text-slate-400 uppercase">Linha Digitável / Código de Barras</span>
        <div class="mt-1 flex rounded-md shadow-xs">
        <input type="text" readonly id="boleto_code" value="{{ $mensalidade->codigo_barras }}"
 class="block w-full rounded-l-md border border-slate-300 bg-white px-2 py-1.5 text-xs font-mono text-slate-700 focus:outline-none">
        <button type="button" onclick="navigator.clipboard.writeText(document.getElementById('boleto_code').value); alert('Linha digitável copiada com sucesso!');"
 class="rounded-r-md border border-l-0 border-slate-300 bg-slate-100 px-3 py-1.5 text-xs font-semibold text-slate-700 hover:bg-slate-200">
 Copiar
 </button>
        </div>
        </div>
        <!-- Simulação de Código de Barras Físico -->
        <div class="pt-3 flex justify-center">
        <div class="h-10 flex gap-[2px] items-end bg-white p-2 rounded border border-slate-200 w-full justify-center">
 @for ($i = 0; $i < 48; $i++)
 <div class="bg-black h-full" style="width: {{ ($i % 3 === 0) ? '3px' : (($i % 2 === 0) ? '2px' : '1px') }};"></div>
 @endfor
 </div>
        </div>
        </div>
        </div>
        <!-- Botão de Baixa / Pagamento Boleto -->
        <form action="{{ route('mensalidade.confirmar_pagamento', $mensalidade) }}" method="post" class="pt-4 border-t border-slate-100">
 @csrf
 <input type="hidden" name="forma_pagamento" value="boleto">
        <button type="submit"
 class="w-full inline-flex items-center justify-center rounded-lg bg-blue-700 px-4 py-2.5 text-sm font-semibold text-white hover:bg-blue-800 transition-colors shadow-xs">
        <svg class="size-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z" /></svg>
 Registrar Quitação de Boleto Bancário
 </button>
        </form>
        </div>
        </div>
 @endif
 </section>
@stop
