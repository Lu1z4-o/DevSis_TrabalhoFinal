<?php

use App\Http\Controllers\AlunosController;
use App\Http\Controllers\AulasController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AvaliacoesController;
use App\Http\Controllers\AvisosController;
use App\Http\Controllers\EventosController;
use App\Http\Controllers\MateriaisDidaticosController;
use App\Http\Controllers\MateriaisExtrasController;
use App\Http\Controllers\MensalidadesController;
use App\Http\Controllers\ProfessorController;
use App\Http\Controllers\RelatoriosController;
use App\Http\Controllers\TurmasController;
use Illuminate\Support\Facades\Route;

// : Página Inicial Institucional de Acesso Público
Route::get('/', function () {
    return view('welcome');
})->name('home');

// Autenticação por Sessão (Login / Registro / Logout)
Route::middleware('guest')->group(function () {
    Route::get('login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('login', [AuthController::class, 'login'])->name('login.post');
    Route::get('register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('register', [AuthController::class, 'register'])->name('register.post');
});

Route::post('logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

// Módulos protegidos por Sessão (Auth)
Route::middleware('auth')->group(function () {
    // CRUD de professores e funcionários
    Route::post('professor/search', [ProfessorController::class, 'search'])->name('professor.search');
    Route::resource('professor', ProfessorController::class)->except(['show']);

    // CRUD de turmas 
    Route::post('turma/search', [TurmasController::class, 'search'])->name('turma.search');
    Route::resource('turma', TurmasController::class)->except(['show']);

    // CRUD de eventos culturais 
    Route::post('evento/search', [EventosController::class, 'search'])->name('evento.search');
    Route::get('evento/{evento}/inscrever', [EventosController::class, 'inscricao'])->name('evento.inscrever');
    Route::post('evento/{evento}/inscrever', [EventosController::class, 'salvarInscricao'])->name('evento.salvar_inscricao');
    Route::resource('evento', EventosController::class)->except(['show']);

    // CRUD de materiais didáticos 
    Route::post('material/search', [MateriaisDidaticosController::class, 'search'])->name('material.search');
    Route::get('material/{material}/download', [MateriaisDidaticosController::class, 'download'])->name('material.download');
    Route::resource('material', MateriaisDidaticosController::class)->except(['show']);

    // CRUD de Materiais Extras
    Route::post('material-extra/search', [MateriaisExtrasController::class, 'search'])->name('material-extra.search');
    Route::resource('material-extra', MateriaisExtrasController::class)
        ->parameters(['material-extra' => 'materialExtra'])
        ->except(['show']);

    // CRUD de mural de avisos
    Route::post('aviso/search', [AvisosController::class, 'search'])->name('aviso.search');
    Route::resource('aviso', AvisosController::class)->except(['show']);

    // CRUD de alunos, contatos por turma e cancelar matrícula
    Route::get('aluno/grade-funcionarios', [AlunosController::class, 'gradeFuncionarios'])->name('aluno.grade_funcionarios');
    Route::post('aluno/{aluno}/atualizar-escala', [AlunosController::class, 'atualizarEscala'])->name('aluno.atualizar_escala');
    Route::get('aluno/contatos-por-turma', [AlunosController::class, 'contatosPorTurma'])->name('aluno.contatos_por_turma');
    Route::post('aluno/anonimizar', [AlunosController::class, 'anonimizarInativos'])->name('aluno.anonimizar');
    Route::post('aluno/{aluno}/cancelar-matricula', [AlunosController::class, 'cancelarMatricula'])->name('aluno.cancelar_matricula');
    Route::post('aluno/search', [AlunosController::class, 'search'])->name('aluno.search');
    Route::resource('aluno', AlunosController::class)->except(['show']);

    // CRUD do financeiro
    Route::post('mensalidade/search', [MensalidadesController::class, 'search'])->name('mensalidade.search');
    Route::post('mensalidade/{mensalidade}/confirmar-pagamento', [MensalidadesController::class, 'confirmarPagamento'])->name('mensalidade.confirmar_pagamento');
    Route::resource('mensalidade', MensalidadesController::class);

    // CRUD de avaliações, notas, frequência
    Route::get('portal-do-aluno', [AvaliacoesController::class, 'portalAluno'])->name('portal.aluno');
    Route::get('frequencia', [AvaliacoesController::class, 'frequencia'])->name('frequencia.index');
    Route::post('frequencia', [AvaliacoesController::class, 'salvarFrequencia'])->name('frequencia.salvar');
    Route::get('avaliacao/{avaliacao}/lancar-notas', [AvaliacoesController::class, 'lancarNotas'])->name('avaliacao.lancar_notas');
    Route::post('avaliacao/{avaliacao}/salvar-notas', [AvaliacoesController::class, 'salvarNotas'])->name('avaliacao.salvar_notas');
    Route::resource('avaliacao', AvaliacoesController::class)->except(['show']);

    // CRUD de calendário de aulas
    Route::post('aula/{aula}/substituir', [AulasController::class, 'substituirProfessor'])->name('aula.substituir_professor');
    Route::resource('aula', AulasController::class)->except(['show']);

    // Painel dos Sócios, Relatórios Gerenciais, Gráficos, PDFs e Despesas
    Route::get('relatorios-gerenciais', [RelatoriosController::class, 'index'])->name('relatorios.index');
    Route::get('relatorios-gerenciais/pdf/alunos', [RelatoriosController::class, 'pdfAlunos'])->name('relatorios.pdf.alunos');
    Route::get('relatorios-gerenciais/pdf/mensalidades', [RelatoriosController::class, 'pdfMensalidades'])->name('relatorios.pdf.mensalidades');
    Route::get('relatorios-gerenciais/pdf/boletim', [RelatoriosController::class, 'pdfBoletim'])->name('relatorios.pdf.boletim');
    Route::get('relatorios-gerenciais/pdf/calendario-aulas', [RelatoriosController::class, 'pdfCalendarioAulas'])->name('relatorios.pdf.calendario_aulas');
    Route::post('despesa/search', [RelatoriosController::class, 'searchDespesa'])->name('despesa.search');
    Route::get('despesa/criar', [RelatoriosController::class, 'createDespesa'])->name('despesa.create');
    Route::post('despesa', [RelatoriosController::class, 'storeDespesa'])->name('despesa.store');
    Route::get('despesa/{despesa}/editar', [RelatoriosController::class, 'editDespesa'])->name('despesa.edit');
    Route::put('despesa/{despesa}', [RelatoriosController::class, 'updateDespesa'])->name('despesa.update');
    Route::delete('despesa/{despesa}', [RelatoriosController::class, 'destroyDespesa'])->name('despesa.destroy');
});
