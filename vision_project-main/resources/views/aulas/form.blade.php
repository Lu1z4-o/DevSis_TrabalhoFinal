@extends('main')
@section('titulo', $data->exists ? 'Editar Aula' : 'Alocar Nova Aula')
@section('conteudo')
 <section class="mx-auto max-w-2xl space-y-6">
        <div>
        <h1 class="text-2xl font-semibold text-slate-900">
 {{ $data->exists ? 'Editar aula e substituição' : 'Alocar aula no calendário' }}
 </h1>
        <p class="text-sm text-slate-500 mt-1">Organização de calendário, salas e substituição de docentes.</p>
        </div>
        <form action="{{ $data->exists ? route('aula.update', $data) : route('aula.store') }}"
 method="post" class="space-y-5 rounded-md border border-slate-200 bg-white p-6 shadow-xs">
 @csrf
 @if ($data->exists)
 @method('PUT')
 @endif

 @if ($errors->any())
 <div class="rounded-md border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-900 shadow-xs" role="alert">
        <div class="flex items-start gap-2.5">
        <svg class="h-5 w-5 text-red-600 shrink-0 mt-0.5" fill="currentColor" viewBox="0 0 20 20" aria-hidden="true">
        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd" />
        </svg>
        <div class="space-y-1">
        <p class="font-semibold">Não foi possível salvar a aula. Corrija os erros abaixo:</p>
        <ul class="list-disc pl-5 space-y-0.5">
 @foreach ($errors->all() as $error)
 <li>{{ $error }}</li>
 @endforeach
 </ul>
        </div>
        </div>
        </div>
 @endif

 <div class="space-y-4">
        <div>
        <label for="titulo" class="block text-sm font-medium text-slate-700">Idioma / Tema da Aula <span class="text-red-500">*</span></label>
        <input type="text" id="titulo" name="titulo"
 class="mt-1 block w-full rounded-md border border-slate-300 px-3 py-2 text-sm focus:border-emerald-600 focus:outline-none focus:ring-2 focus:ring-emerald-600/20"
 value="{{ old('titulo', $data->titulo ?? '') }}" placeholder="Ex: Inglês B1 - Conversation & Phrasal Verbs" required maxlength="150">
 @error('titulo')
 <div class="mt-1 text-sm text-red-700">{{ $message }}</div>
 @enderror
 </div>
        <div class="grid gap-4 sm:grid-cols-2">
        <div>
        <label for="turma_id" class="block text-sm font-medium text-slate-700">Turma Alocada <span class="text-red-500">*</span></label>
        <select id="turma_id" name="turma_id" required
 class="mt-1 block w-full rounded-md border border-slate-300 bg-white px-3 py-2 text-sm focus:border-emerald-600 focus:outline-none focus:ring-2 focus:ring-emerald-600/20">
        <option value="">Selecione a turma...</option>
 @foreach ($turmas as $turma)
 <option value="{{ $turma->id }}"
 data-turno="{{ strtolower(trim($turma->turno ?? '')) }}"
 data-turma-nome="{{ $turma->nome }}"
 {{ old('turma_id', $data->turma_id ?? '') == $turma->id ? 'selected' : '' }}>
 {{ $turma->nome }} ({{ ucfirst($turma->turno ?? '') }})
 </option>
 @endforeach
 </select>
        <p id="turma-periodo-hint" class="mt-1 text-xs text-slate-500 hidden"></p>
 @error('turma_id')
 <div class="mt-1 text-sm text-red-700">{{ $message }}</div>
 @enderror
 </div>
        <div>
        <label for="professor_id" class="block text-sm font-medium text-slate-700">Professor Titular <span class="text-red-500">*</span></label>
        <select id="professor_id" name="professor_id" required
 class="mt-1 block w-full rounded-md border border-slate-300 bg-white px-3 py-2 text-sm focus:border-emerald-600 focus:outline-none focus:ring-2 focus:ring-emerald-600/20">
        <option value="">Selecione o professor titular...</option>
 @foreach ($professores as $prof)
 <option value="{{ $prof->id }}" {{ old('professor_id', $data->professor_id ?? '') == $prof->id ? 'selected' : '' }}>
 {{ $prof->name }}
 </option>
 @endforeach
 </select>
 @error('professor_id')
 <div class="mt-1 text-sm text-red-700">{{ $message }}</div>
 @enderror
 </div>
        </div>
        <div class="grid gap-4 sm:grid-cols-3">
        <div>
        <label for="sala" class="block text-sm font-medium text-slate-700">Sala Física <span class="text-red-500">*</span></label>
        <input type="text" id="sala" name="sala"
 class="mt-1 block w-full rounded-md border border-slate-300 px-3 py-2 text-sm focus:border-emerald-600 focus:outline-none focus:ring-2 focus:ring-emerald-600/20"
 value="{{ old('sala', $data->sala ?? '') }}" placeholder="Ex: Sala London 102" required maxlength="50">
 @error('sala')
 <div class="mt-1 text-sm text-red-700">{{ $message }}</div>
 @enderror
 </div>
        <div>
        <label for="data_hora" class="block text-sm font-medium text-slate-700">Data da Aula <span class="text-red-500">*</span></label>
        <input type="date" id="data_hora" name="data_hora"
 class="mt-1 block w-full rounded-md border border-slate-300 px-3 py-2 text-sm focus:border-emerald-600 focus:outline-none focus:ring-2 focus:ring-emerald-600/20"
 value="{{ old('data_hora', $data->data_hora ? $data->data_hora->format('Y-m-d') : date('Y-m-d')) }}" required>
 @error('data_hora')
 <div class="mt-1 text-sm text-red-700">{{ $message }}</div>
 @enderror
 </div>
        <div class="grid grid-cols-2 gap-2">
        <div>
        <label for="horario_inicio" class="block text-xs font-medium text-slate-700">Início <span class="text-red-500">*</span></label>
        <input type="time" id="horario_inicio" name="horario_inicio"
 class="mt-1 block w-full rounded-md border px-2 py-2 text-xs focus:border-emerald-600 focus:outline-none {{ $errors->has('horario_inicio') ? 'border-red-400 bg-red-50/40' : 'border-slate-300' }}"
 value="{{ old('horario_inicio', $data->horario_inicio ? substr($data->horario_inicio, 0, 5) : '07:30') }}" required>
        </div>
        <div>
        <label for="horario_fim" class="block text-xs font-medium text-slate-700">Fim <span class="text-red-500">*</span></label>
        <input type="time" id="horario_fim" name="horario_fim"
 class="mt-1 block w-full rounded-md border px-2 py-2 text-xs focus:border-emerald-600 focus:outline-none {{ $errors->has('horario_fim') ? 'border-red-400 bg-red-50/40' : 'border-slate-300' }}"
 value="{{ old('horario_fim', $data->horario_fim ? substr($data->horario_fim, 0, 5) : '09:10') }}" required>
        </div>
        </div>
        </div>
 @if ($errors->has('horario_inicio') || $errors->has('horario_fim'))
 <div class="space-y-1">
 @error('horario_inicio')
 <div class="text-sm text-red-700">{{ $message }}</div>
 @enderror
 @error('horario_fim')
 <div class="text-sm text-red-700">{{ $message }}</div>
 @enderror
 </div>
 @endif
        <div id="alerta-periodo-live" class="hidden rounded-md border border-amber-300 bg-amber-50 px-4 py-3 text-sm text-amber-900" role="alert">
        <div class="flex items-start gap-2">
        <svg class="h-5 w-5 text-amber-600 shrink-0 mt-0.5" fill="currentColor" viewBox="0 0 20 20" aria-hidden="true">
        <path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd" />
        </svg>
        <div class="space-y-1">
        <p class="font-semibold">Atenção: inconsistência de período detectada</p>
        <ul id="alerta-periodo-live-lista" class="list-disc pl-5 space-y-0.5"></ul>
        </div>
        </div>
        </div>
        <!-- Módulo de Substituição e Alterações -->
 @if ($data->exists)
 <div class="rounded-xl border border-amber-200 bg-amber-50/50 p-4 space-y-4">
        <span class="text-xs font-bold text-amber-900 uppercase tracking-wide">Módulo de Cobertura e Substituição</span>
        <div>
        <label for="professor_substituto_id" class="block text-xs font-semibold text-slate-700">Professor Substituto (Cobertura de Falta / Licença)</label>
        <select id="professor_substituto_id" name="professor_substituto_id"
 class="mt-1 block w-full rounded-md border border-slate-300 bg-white px-3 py-2 text-xs focus:border-emerald-600 focus:outline-none">
        <option value="">Nenhum substituto (Professor titular presente)</option>
 @foreach ($professores as $prof)
 @if ($prof->id != $data->professor_id)
 <option value="{{ $prof->id }}" {{ old('professor_substituto_id', $data->professor_substituto_id) == $prof->id ? 'selected' : '' }}>
 {{ $prof->name }}
 </option>
 @endif
 @endforeach
 </select>
        </div>
        <div>
        <label for="alteracao_conteudo" class="block text-xs font-semibold text-slate-700">Alteração de Conteúdo / Aviso de Imprevisto</label>
        <textarea id="alteracao_conteudo" name="alteracao_conteudo" rows="2"
 class="mt-1 block w-full rounded-md border border-slate-300 bg-white px-3 py-2 text-xs focus:border-emerald-600 focus:outline-none"
 placeholder="Informe o que foi alterado na aula. Será gerada uma notificação no mural do aluno automaticamente.">{{ old('alteracao_conteudo', $data->alteracao_conteudo ?? '') }}</textarea>
        </div>
        </div>
 @endif
 </div>
        <div class="flex flex-wrap items-center gap-3 border-t border-slate-200 pt-5">
        <button type="submit"
 class="rounded-md bg-emerald-700 px-4 py-2 text-sm font-medium text-white hover:bg-emerald-800 transition-colors shadow-xs">
 {{ $data->exists ? 'Salvar alterações' : 'Alocar aula no calendário' }}
 </button>
        <a href="{{ route('aula.index') }}"
 class="rounded-md border border-slate-300 px-4 py-2 text-sm font-medium text-slate-700 hover:bg-slate-50 transition-colors">
 Cancelar
 </a>
        </div>
        </form>
        </section>

        <script>
            document.addEventListener('DOMContentLoaded', function () {
                const faixasTurno = {
                    manha: { label: 'Manhã', inicio: '06:00', fim: '12:00' },
                    tarde: { label: 'Tarde', inicio: '12:00', fim: '18:00' },
                    noite: { label: 'Noite', inicio: '18:00', fim: '23:00' },
                    integral: { label: 'Integral', inicio: '06:00', fim: '23:00' },
                };

                const turmaSelect = document.getElementById('turma_id');
                const inicioInput = document.getElementById('horario_inicio');
                const fimInput = document.getElementById('horario_fim');
                const hintEl = document.getElementById('turma-periodo-hint');
                const alertaBox = document.getElementById('alerta-periodo-live');
                const alertaLista = document.getElementById('alerta-periodo-live-lista');

                if (!turmaSelect || !inicioInput || !fimInput || !alertaBox || !alertaLista) {
                    return;
                }

                function atualizarHintTurma() {
                    const option = turmaSelect.options[turmaSelect.selectedIndex];
                    const turno = option ? (option.dataset.turno || '') : '';
                    const faixa = faixasTurno[turno];

                    if (faixa && hintEl) {
                        hintEl.textContent = `Período permitido para esta turma (${faixa.label}): ${faixa.inicio} às ${faixa.fim}.`;
                        hintEl.classList.remove('hidden');
                    } else if (hintEl) {
                        hintEl.textContent = '';
                        hintEl.classList.add('hidden');
                    }
                }

                function validarPeriodoLive() {
                    atualizarHintTurma();

                    const mensagens = [];
                    const inicio = inicioInput.value;
                    const fim = fimInput.value;
                    const option = turmaSelect.options[turmaSelect.selectedIndex];
                    const turno = option ? (option.dataset.turno || '') : '';
                    const turmaNome = option ? (option.dataset.turmaNome || '') : '';
                    const faixa = faixasTurno[turno];

                    if (inicio && fim && fim <= inicio) {
                        mensagens.push(`O horário de término (${fim}) deve ser posterior ao horário de início (${inicio}).`);
                    }

                    if (faixa && inicio && fim) {
                        const inicioFora = inicio < faixa.inicio || inicio > faixa.fim;
                        const fimFora = fim < faixa.inicio || fim > faixa.fim;

                        if (inicioFora || fimFora) {
                            mensagens.push(
                                `A turma "${turmaNome}" é do turno ${faixa.label} (${faixa.inicio} às ${faixa.fim}), mas o horário informado (${inicio} às ${fim}) está fora desse período.`
                            );
                        }
                    }

                    alertaLista.innerHTML = '';

                    if (mensagens.length > 0) {
                        mensagens.forEach(function (msg) {
                            const li = document.createElement('li');
                            li.textContent = msg;
                            alertaLista.appendChild(li);
                        });
                        alertaBox.classList.remove('hidden');
                    } else {
                        alertaBox.classList.add('hidden');
                    }
                }

                atualizarHintTurma();
                turmaSelect.addEventListener('change', validarPeriodoLive);
                inicioInput.addEventListener('input', validarPeriodoLive);
                inicioInput.addEventListener('change', validarPeriodoLive);
                fimInput.addEventListener('input', validarPeriodoLive);
                fimInput.addEventListener('change', validarPeriodoLive);
            });
        </script>
@stop
