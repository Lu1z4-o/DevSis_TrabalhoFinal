<?php

namespace App\Http\Controllers;

use App\Models\Aluno;
use App\Models\Professor;
use App\Models\Turmas;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class AlunosController extends Controller
{
    /**
     * Listagem geral de alunos e funcionários cadastrados.
     */
    public function index(Request $request): View
    {
        $categoriaFiltro = $request->query('categoria');
        $query = Aluno::with('turma');

        if ($categoriaFiltro) {
            $query->where('categoria', $categoriaFiltro);
        }

        $dados = $query->orderBy('nome')->get();
        $turmas = Turmas::orderBy('nome')->get();

        return view('alunos.list', compact('dados', 'turmas', 'categoriaFiltro'));
    }

    /**
     * Formulário de cadastro de aluno ou funcionário.
     */
    public function create(): View
    {
        $data = new Aluno;
        $turmas = Turmas::orderBy('nome')->get();

        return view('alunos.form', compact('data', 'turmas'));
    }

    /**
     * Salva novo aluno/funcionário com identificador único automático e validações.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'nome' => ['required', 'string', 'max:150'],
            'cpf' => ['required', 'string', 'max:16', 'unique:alunos,cpf'],
            'data_nascimento' => ['required', 'date', 'before:today'],
            'telefone' => ['nullable', 'string', 'max:25'],
            'endereco' => ['nullable', 'string', 'max:255'],
            'categoria' => ['required', Rule::in(['aluno', 'professor', 'administrador', 'socio'])],
            'turma_id' => ['nullable', 'integer', 'exists:turmas,id'],
            'nome_responsavel' => ['nullable', 'string', 'max:150'],
            'telefone_responsavel' => ['nullable', 'string', 'max:25'],
            'email_responsavel' => ['nullable', 'email', 'max:255'],
            'parentesco_responsavel' => ['nullable', 'string', 'max:50'],
        ]);

        $prefixo = match ($validated['categoria']) {
            'professor' => 'PROF',
            'administrador' => 'ADM',
            'socio' => 'SOC',
            default => 'ALU',
        };
        $count = Aluno::where('categoria', $validated['categoria'])->count() + 1;
        $validated['identificador_unico'] = sprintf('%s-%s-%04d', $prefixo, date('Y'), $count);
        $validated['status_matricula'] = 'ativa';
        $validated['ultimo_acesso_em'] = now();

        $aluno = Aluno::create($validated);

        if ($aluno->categoria === 'professor') {
            Professor::updateOrCreate(
                ['cpf' => $aluno->cpf],
                [
                    'name' => $aluno->nome,
                    'telefone' => $aluno->telefone,
                    'turma_id' => $aluno->turma_id,
                ]
            );
        }

        return redirect()->route('aluno.index')->with('success', 'Cadastro realizado com sucesso! Identificador Único: '.$validated['identificador_unico']);
    }

    /**
     * Formulário de edição.
     */
    public function edit(Aluno $aluno): View
    {
        $data = $aluno;
        $turmas = Turmas::orderBy('nome')->get();

        return view('alunos.form', compact('data', 'turmas'));
    }

    /**
     * Atualização de dados cadastrais.
     */
    public function update(Request $request, Aluno $aluno): RedirectResponse
    {
        $validated = $request->validate([
            'nome' => ['required', 'string', 'max:150'],
            'cpf' => ['required', 'string', 'max:16', Rule::unique('alunos', 'cpf')->ignore($aluno->id)],
            'data_nascimento' => ['required', 'date', 'before:today'],
            'telefone' => ['nullable', 'string', 'max:25'],
            'endereco' => ['nullable', 'string', 'max:255'],
            'categoria' => ['required', Rule::in(['aluno', 'professor', 'administrador', 'socio'])],
            'turma_id' => ['nullable', 'integer', 'exists:turmas,id'],
            'nome_responsavel' => ['nullable', 'string', 'max:150'],
            'telefone_responsavel' => ['nullable', 'string', 'max:25'],
            'email_responsavel' => ['nullable', 'email', 'max:255'],
            'parentesco_responsavel' => ['nullable', 'string', 'max:50'],
        ]);

        $cpfAnterior = $aluno->cpf;
        $eraProfessor = $aluno->categoria === 'professor';

        $aluno->update($validated);

        if ($aluno->categoria === 'professor') {
            Professor::updateOrCreate(
                ['cpf' => $cpfAnterior],
                [
                    'name' => $aluno->nome,
                    'cpf' => $aluno->cpf,
                    'telefone' => $aluno->telefone,
                    'turma_id' => $aluno->turma_id,
                ]
            );
        } elseif ($eraProfessor) {
            Professor::where('cpf', $cpfAnterior)->delete();
        }

        return redirect()->route('aluno.index')->with('success', 'Cadastro atualizado com sucesso.');
    }

    /**
     * Exclusão física do cadastro.
     */
    public function destroy(Aluno $aluno): RedirectResponse
    {
        if ($aluno->categoria === 'professor') {
            Professor::where('cpf', $aluno->cpf)->delete();
        }

        $aluno->delete();

        return redirect()->route('aluno.index')->with('success', 'Registro removido com sucesso.');
    }

    /**
     * Gerenciamento da Grade e Escala de Trabalho de Funcionários.
     */
    public function gradeFuncionarios(): View
    {
        $funcionarios = Aluno::whereIn('categoria', ['professor', 'administrador', 'socio'])
            ->orderBy('nome')
            ->get();

        return view('alunos.grade_funcionarios', compact('funcionarios'));
    }

    /**
     * Atualização da escala, horários e funções de um funcionário.
     */
    public function atualizarEscala(Request $request, Aluno $aluno): RedirectResponse
    {
        $validated = $request->validate([
            'cargo_funcao' => ['required', 'string', 'max:100'],
            'escala_trabalho' => ['required', 'string', 'max:100'],
            'horario_entrada' => ['required'],
            'horario_saida' => ['required'],
        ]);

        $aluno->update($validated);

        return redirect()->route('aluno.grade_funcionarios')
            ->with('success', 'Escala e função do colaborador '.$aluno->nome.' atualizadas com sucesso!');
    }

    /**
     * Relação de contatos de alunos e responsáveis dividida e filtrada por turma.
     */
    public function contatosPorTurma(Request $request): View
    {
        $turmaId = $request->query('turma_id');
        $turmas = Turmas::with(['alunos' => function ($q) {
            $q->orderBy('nome');
        }])->orderBy('nome')->get();

        $turmaSelecionada = $turmaId ? $turmas->firstWhere('id', $turmaId) : $turmas->first();

        return view('alunos.contatos', compact('turmas', 'turmaSelecionada'));
    }

    /**
     * Cancelamento de Matrícula registrando data e interrompendo cobranças futuras.
     */
    public function cancelarMatricula(Request $request, Aluno $aluno): RedirectResponse
    {
        $validated = $request->validate([
            'motivo_cancelamento' => ['required', 'string', 'max:255'],
        ]);

        $aluno->update([
            'status_matricula' => 'cancelada',
            'data_cancelamento' => now()->toDateString(),
            'motivo_cancelamento' => $validated['motivo_cancelamento'],
        ]);

        return redirect()->back()->with('success', 'Matrícula do aluno '.$aluno->nome.' cancelada com sucesso. Cobranças futuras suspensas.');
    }

    /**
     * Rotina de anonimização de dados inativos há mais de 365 dias.
     */
    public function anonimizarInativos(): RedirectResponse
    {
        $limite = now()->subDays(365);
        $inativos = Aluno::where('ultimo_acesso_em', '<', $limite)
            ->where('anonimizado', false)
            ->get();

        $total = 0;
        foreach ($inativos as $inativo) {
            $inativo->update([
                'nome' => 'Usuário Anonimizado #'.$inativo->id,
                'cpf' => sprintf('000.%03d.000-00', $inativo->id),
                'telefone' => null,
                'endereco' => null,
                'nome_responsavel' => null,
                'telefone_responsavel' => null,
                'email_responsavel' => null,
                'anonimizado' => true,
            ]);
            $total++;
        }

        return redirect()->back()->with;
    }

    /**
     * Busca rápida de alunos.
     */
    public function search(Request $request): View
    {
        $validated = $request->validate([
            'tipo' => ['required', Rule::in(['nome', 'cpf', 'identificador_unico'])],
            'valor' => ['nullable', 'string', 'max:255'],
        ]);

        $valor = trim($validated['valor'] ?? '');
        $query = Aluno::with('turma');

        if ($valor !== '') {
            $query->where($validated['tipo'], 'like', "%{$valor}%");
        }

        $dados = $query->orderBy('nome')->get();
        $turmas = Turmas::orderBy('nome')->get();
        $categoriaFiltro = null;

        return view('alunos.list', compact('dados', 'turmas', 'categoriaFiltro'));
    }
}
