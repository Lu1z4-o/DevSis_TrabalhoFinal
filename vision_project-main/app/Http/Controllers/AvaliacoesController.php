<?php

namespace App\Http\Controllers;

use App\Models\Aluno;
use App\Models\Avaliacao;
use App\Models\Aviso;
use App\Models\Frequencia;
use App\Models\Nota;
use App\Models\Turmas;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class AvaliacoesController extends Controller
{
    /**
     * Listagem de avaliações e simulados cadastrados.
     */
    public function index(Request $request): View
    {
        $turmaId = $request->query('turma_id');
        $busca = trim((string) $request->query('busca', ''));
        $query = Avaliacao::with(['turma', 'notas']);

        if ($turmaId) {
            $query->where('turma_id', $turmaId);
        }

        if ($busca !== '') {
            $query->where(function ($q) use ($busca) {
                $q->where('titulo', 'like', "%{$busca}%")
                    ->orWhere('tipo', 'like', "%{$busca}%")
                    ->orWhere('criterios_correcao', 'like', "%{$busca}%");
            });
        }

        $dados = $query->orderByDesc('data_aplicacao')->get();
        $turmas = Turmas::orderBy('nome')->get();

        return view('avaliacoes.list', compact('dados', 'turmas', 'turmaId', 'busca'));
    }

    /**
     * Formulário de cadastro de avaliação ou simulado.
     */
    public function create(): View
    {
        $data = new Avaliacao;
        $turmas = Turmas::orderBy('nome')->get();

        return view('avaliacoes.form', compact('data', 'turmas'));
    }

    /**
     * Salva avaliação e gera notícia no mural automaticamente.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'titulo' => ['required', 'string', 'max:150'],
            'tipo' => ['required', Rule::in(['prova', 'trabalho', 'simulado'])],
            'turma_id' => ['required', 'integer', 'exists:turmas,id'],
            'criterios_correcao' => ['nullable', 'string'],
            'data_aplicacao' => ['required', 'date'],
            'peso' => ['required', 'numeric', 'min:0.1', 'max:10.0'],
            'banco_questoes' => ['nullable', 'string'],
            'gabarito' => ['nullable', 'string'],
            'prazo_final' => ['nullable', 'date'],
        ]);

        $avaliacao = Avaliacao::create($validated);
        $turma = Turmas::find($validated['turma_id']);

        // : "Essa alteração gerará um notícia no sistema."
        Aviso::create([
            'titulo' => 'Nova Avaliação Agendada: '.$validated['titulo'],
            'conteudo' => sprintf(
                'Atenção turma %s: Foi agendada uma nova avaliação do tipo "%s" para o dia %s. Critérios: %s',
                $turma?->nome ?? '',
                ucfirst($validated['tipo']),
                date('d/m/Y', strtotime($validated['data_aplicacao'])),
                $validated['criterios_correcao'] ?: 'Conforme plano de ensino.'
            ),
            'tipo' => 'institucional',
            'autor' => 'Coordenação Pedagógica',
            'turma_id' => $validated['turma_id'],
        ]);

        return redirect()->route('avaliacao.index')
            ->with('success', 'Avaliação cadastrada com sucesso e notícia publicada no mural de avisos!');
    }

    /**
     * Edição de avaliação.
     */
    public function edit(Avaliacao $avaliacao): View
    {
        $data = $avaliacao;
        $turmas = Turmas::orderBy('nome')->get();

        return view('avaliacoes.form', compact('data', 'turmas'));
    }

    /**
     * Atualização de plano de avaliação.
     */
    public function update(Request $request, Avaliacao $avaliacao): RedirectResponse
    {
        $validated = $request->validate([
            'titulo' => ['required', 'string', 'max:150'],
            'tipo' => ['required', Rule::in(['prova', 'trabalho', 'simulado'])],
            'turma_id' => ['required', 'integer', 'exists:turmas,id'],
            'criterios_correcao' => ['nullable', 'string'],
            'data_aplicacao' => ['required', 'date'],
            'peso' => ['required', 'numeric', 'min:0.1', 'max:10.0'],
            'banco_questoes' => ['nullable', 'string'],
            'gabarito' => ['nullable', 'string'],
            'prazo_final' => ['nullable', 'date'],
        ]);

        $avaliacao->update($validated);
        $turma = Turmas::find($validated['turma_id']);

        // : Notícia de alteração no sistema
        Aviso::create([
            'titulo' => 'Atualização de Avaliação: '.$validated['titulo'],
            'conteudo' => sprintf(
                'Os registros e datas da avaliação "%s" foram atualizados para a turma %s. Data de aplicação: %s.',
                $validated['titulo'],
                $turma?->nome ?? '',
                date('d/m/Y', strtotime($validated['data_aplicacao']))
            ),
            'tipo' => 'aula_alterada',
            'autor' => 'Coordenação Pedagógica',
            'turma_id' => $validated['turma_id'],
        ]);

        return redirect()->route('avaliacao.index')->with('success', 'Avaliação atualizada e comunicado enviado ao mural.');
    }

    /**
     * Exclusão de avaliação.
     */
    public function destroy(Avaliacao $avaliacao): RedirectResponse
    {
        $avaliacao->delete();

        return redirect()->route('avaliacao.index')->with('success', 'Avaliação removida com sucesso.');
    }

    /**
     * Tela para professor lançar notas dos alunos.
     */
    public function lancarNotas(Avaliacao $avaliacao): View
    {
        $avaliacao->load(['turma.alunos' => function ($q) {
            $q->where('status_matricula', 'ativa')->orderBy('nome');
        }, 'notas']);

        $notasExistentes = $avaliacao->notas->keyBy('aluno_id');

        return view('avaliacoes.lancar_notas', compact('avaliacao', 'notasExistentes'));
    }

    /**
     * Salvar notas com validação rigorosa de intervalo numérico (0.0 a 10.0).
     */
    public function salvarNotas(Request $request, Avaliacao $avaliacao): RedirectResponse
    {
        $request->validate([
            'notas' => ['required', 'array'],
            'notas.*' => ['nullable', 'numeric', 'min:0.0', 'max:10.0'],
            'observacoes' => ['nullable', 'array'],
        ]);

        $notas = $request->input('notas', []);
        $observacoes = $request->input('observacoes', []);

        foreach ($notas as $alunoId => $valor) {
            if ($valor !== null && $valor !== '') {
                Nota::updateOrCreate(
                    ['avaliacao_id' => $avaliacao->id, 'aluno_id' => $alunoId],
                    [
                        'nota' => (float) $valor,
                        'observacao' => $observacoes[$alunoId] ?? null,
                    ]
                );
            }
        }

        return redirect()->route('avaliacao.index')
            ->with('success', 'Notas dos alunos registradas com validação numérica (0 a 10) e consolidadas!');
    }

    /**
     * Tela de chamada de frequência da turma pelo professor.
     */
    public function frequencia(Request $request): View
    {
        $turmaId = $request->query('turma_id');
        $dataAulaParam = (string) $request->query('data_aula', '');
        $dataAula = preg_match('/^\d{4}-\d{2}-\d{2}$/', $dataAulaParam) ? $dataAulaParam : date('Y-m-d');

        $turmas = Turmas::with(['alunos' => function ($q) {
            $q->where('status_matricula', 'ativa')->orderBy('nome');
        }])->orderBy('nome')->get();

        $turmaSelecionada = $turmaId ? $turmas->firstWhere('id', $turmaId) : $turmas->first();

        $frequenciasExistentes = collect();
        $disciplinaAtual = 'Inglês - Conversation';
        $datasRegistradas = collect();

        if ($turmaSelecionada) {
            $frequenciasExistentes = Frequencia::where('turma_id', $turmaSelecionada->id)
                ->whereDate('data_aula', $dataAula)
                ->orderByDesc('id')
                ->get()
                ->unique('aluno_id')
                ->keyBy('aluno_id');

            $primeiroRegistro = $frequenciasExistentes->first();
            if ($primeiroRegistro && $primeiroRegistro->disciplina) {
                $disciplinaAtual = $primeiroRegistro->disciplina;
            }

            $datasRegistradas = Frequencia::where('turma_id', $turmaSelecionada->id)
                ->orderByDesc('data_aula')
                ->get()
                ->map(fn (Frequencia $f) => $f->data_aula?->format('Y-m-d'))
                ->filter()
                ->unique()
                ->take(10)
                ->values();
        }

        return view('avaliacoes.frequencia', compact(
            'turmas',
            'turmaSelecionada',
            'dataAula',
            'frequenciasExistentes',
            'disciplinaAtual',
            'datasRegistradas'
        ));
    }

    /**
     * Salva ou atualiza o registro de frequência dos alunos sem duplicar datas no SQLite.
     */
    public function salvarFrequencia(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'turma_id' => ['required', 'integer', 'exists:turmas,id'],
            'data_aula' => ['required', 'date'],
            'disciplina' => ['required', 'string', 'max:100'],
            'frequencias' => ['required', 'array'],
            'frequencias.*' => ['required', Rule::in(['presente', 'falta', 'justificada'])],
        ]);

        $dataAula = date('Y-m-d', strtotime($validated['data_aula']));

        foreach ($validated['frequencias'] as $alunoId => $status) {
            $registrosExistentes = Frequencia::where('turma_id', $validated['turma_id'])
                ->where('aluno_id', $alunoId)
                ->whereDate('data_aula', $dataAula)
                ->orderByDesc('id')
                ->get();

            if ($registrosExistentes->isNotEmpty()) {
                $registroPrincipal = $registrosExistentes->first();
                $registroPrincipal->update([
                    'status' => $status,
                    'disciplina' => $validated['disciplina'],
                ]);

                if ($registrosExistentes->count() > 1) {
                    Frequencia::whereIn('id', $registrosExistentes->skip(1)->pluck('id'))->delete();
                }
            } else {
                Frequencia::create([
                    'turma_id' => $validated['turma_id'],
                    'aluno_id' => $alunoId,
                    'data_aula' => $dataAula,
                    'status' => $status,
                    'disciplina' => $validated['disciplina'],
                ]);
            }
        }

        return redirect()
            ->route('frequencia.index', [
                'turma_id' => $validated['turma_id'],
                'data_aula' => $dataAula,
            ])
            ->with('success', 'Frequência da aula registrada com sucesso! Percentuais atualizados para os alunos.');
    }

    /**
     * Portal do Aluno: Consulta de Notas e Consulta de Frequência.
     */
    public function portalAluno(Request $request): View
    {
        $alunoId = $request->query('aluno_id');
        $alunos = Aluno::where('status_matricula', 'ativa')->with('turma')->orderBy('nome')->get();

        $alunoSelecionado = $alunoId ? $alunos->firstWhere('id', $alunoId) : $alunos->first();

        $notas = collect();
        $frequencias = collect();
        $totalAulas = 0;
        $totalPresencas = 0;
        $totalFaltas = 0;
        $porcentagem = 100.0;

        if ($alunoSelecionado) {
            $notas = Nota::where('aluno_id', $alunoSelecionado->id)
                ->with('avaliacao')
                ->get();

            $frequencias = Frequencia::where('aluno_id', $alunoSelecionado->id)
                ->orderByDesc('data_aula')
                ->get();

            $totalAulas = $frequencias->count();
            $totalPresencas = $frequencias->whereIn('status', ['presente', 'justificada'])->count();
            $totalFaltas = $frequencias->where('status', 'falta')->count();
            $porcentagem = $totalAulas > 0 ? round(($totalPresencas / $totalAulas) * 100, 1) : 100.0;
        }

        return view('avaliacoes.portal_aluno', compact(
            'alunos',
            'alunoSelecionado',
            'notas',
            'frequencias',
            'totalAulas',
            'totalPresencas',
            'totalFaltas',
            'porcentagem'
        ));
    }
}
