<?php

namespace App\Http\Controllers;

use App\Models\Aluno;
use App\Models\Aulas;
use App\Models\Despesa;
use App\Models\Mensalidade;
use App\Models\Professor;
use App\Models\Turmas;
use ArielMejiaDev\LarapexCharts\LarapexChart;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class RelatoriosController extends Controller
{
    
    public function index(Request $request): View
    {
        $buscaTipo = $request->query('tipo');
        $buscaValor = $request->query('valor');

        return view('relatorios.index', $this->buildDashboardData($buscaTipo, $buscaValor));
    }

    public function searchDespesa(Request $request): View
    {
        $validated = $request->validate([
            'tipo' => ['required', Rule::in(['descricao', 'fornecedor', 'tipo'])], 
            'valor' => ['nullable', 'string', 'max:255'],
        ]);

        return view('relatorios.index', $this->buildDashboardData($validated['tipo'], $validated['valor'] ?? ''));
    }

    /**
     * Monta a disposição do painel 
     *
     * @return array<string, mixed>
     */
    private function buildDashboardData(?string $buscaTipo = null, ?string $buscaValor = null): array
    {
        // pagamento de mensalidades 
        $totalFaturamento = (float) Mensalidade::where('status', 'pago')->sum('valor_final');
        $totalPendente = (float) Mensalidade::where('status', 'pendente')->sum('valor_final');
        $totalInadimplencia = (float) Mensalidade::where('status', 'atrasado')->sum('valor_final');
        $totalEmitido = $totalFaturamento + $totalPendente + $totalInadimplencia;

        $taxaInadimplencia = $totalEmitido > 0 ? round(($totalInadimplencia / $totalEmitido) * 100, 1) : 0.0;

        // alunos ativos e cancelados 
        $totalAlunosAtivos = Aluno::where('categoria', 'aluno')->where('status_matricula', 'ativa')->count();
        $totalAlunosCancelados = Aluno::where('categoria', 'aluno')->where('status_matricula', 'cancelada')->count();
        $totalBaseAlunos = $totalAlunosAtivos + $totalAlunosCancelados;
        $taxaEvasao = $totalBaseAlunos > 0 ? round(($totalAlunosCancelados / $totalBaseAlunos) * 100, 1) : 0.0;

        // despesas gerais
        $totalInsumos = (float) Despesa::where('tipo', 'insumo')->sum('valor');
        $totalManutencoes = (float) Despesa::where('tipo', 'manutencao')->sum('valor');
        $totalDespesas = $totalInsumos + $totalManutencoes;

        // balanço financeiro geral 
        $saldoGeral = $totalFaturamento - $totalDespesas;

        // despesas 
        $buscaTipo = in_array($buscaTipo, ['descricao', 'fornecedor', 'tipo'], true) ? $buscaTipo : 'descricao';
        // descrição para gerais
        $buscaValor = trim((string) ($buscaValor ?? ''));
        $despesasQuery = Despesa::query();

        // busca valor 
        if ($buscaValor !== '') {
            if ($buscaTipo === 'tipo') {
                $termo = mb_strtolower($buscaValor);
                if (str_contains($termo, 'insum')) {
                    $despesasQuery->where('tipo', 'insumo');
                } elseif (str_contains($termo, 'manut')) {
                    $despesasQuery->where('tipo', 'manutencao');
                } else {
                    $despesasQuery->where('tipo', 'like', "%{$buscaValor}%");
                }
            } else {
                $despesasQuery->where($buscaTipo, 'like', "%{$buscaValor}%");
            }
        }

        $despesas = $despesasQuery->latest('data_registro')->get();

        // Auditoria LGPD
        $totalAnonimizados = Aluno::where('anonimizado', true)->count();

        // Gráfico 1 (Barras): Alunos cadastrados por Turma de Idioma
        $turmasComContagem = Turmas::withCount([
            'alunos' => fn ($q) => $q->where('categoria', 'aluno'),
        ])->orderBy('nome')->get();

        $chartFactory = new LarapexChart;
        $chartTurmas = $chartFactory->barChart()
            ->setTitle('Alunos Matriculados')
            ->setHeight(256)
            ->setXAxis($turmasComContagem->pluck('nome')->values()->all())
            ->setDataset([[
                'name' => 'Alunos Matriculados',
                'data' => $turmasComContagem->pluck('alunos_count')->values()->all(),
            ]])
            ->setColors(['#059669'])
            ->setShowLegend(false);

        // Gráfico 2 (Rosca / Doughnut): Valores das Mensalidades por Status (Pago, Pendente, Atrasado)
        $chartMensalidades = $chartFactory->donutChart()
            ->setHeight(256)
            ->setLabels(['Pagas (R$)', 'Pendentes (R$)', 'Atrasadas (R$)'])
            ->setDataset([
                round($totalFaturamento, 2),
                round($totalPendente, 2),
                round($totalInadimplencia, 2),
            ])
            ->setColors(['#059669', '#d97706', '#dc2626']);

        // Gráfico 3 (Pizza / Pie): Percentual de Mensalidades por Status (Pago, Pendente, Atrasado)
        $percentuaisMensalidades = Mensalidade::percentuaisPorStatus();
        $chartMensalidadesPercentual = Mensalidade::criarGraficoPercentualStatus($percentuaisMensalidades);

        return compact(
            'totalFaturamento',
            'totalPendente',
            'totalInadimplencia',
            'taxaInadimplencia',
            'totalAlunosAtivos',
            'totalAlunosCancelados',
            'taxaEvasao',
            'totalInsumos',
            'totalManutencoes',
            'totalDespesas',
            'saldoGeral',
            'despesas',
            'buscaTipo',
            'buscaValor',
            'totalAnonimizados',
            'chartTurmas',
            'chartMensalidades',
            'percentuaisMensalidades',
            'chartMensalidadesPercentual'
        );
    }

    /**
     * Relatório PDF 1: Listagem completa de Alunos e Turmas de Idiomas.
     */
    public function pdfAlunos(): Response
    {
        $alunos = Aluno::with('turma')->orderBy('nome')->get();

        $pdf = Pdf::loadView('pdf.alunos', compact('alunos'))
            ->setPaper('a4', 'landscape');

        return $pdf->stream('relatorio-alunos-escola-vision.pdf');
    }

    /**
     * Pdf de listagem de mensalidades e resumo financeiro.
     */
    public function pdfMensalidades(): Response
    {
        $mensalidades = Mensalidade::orderByDesc('data_vencimento')->get();
        $totais = [
            'recebido' => (float) Mensalidade::where('status', 'pago')->sum('valor_final'),
            'pendente' => (float) Mensalidade::where('status', 'pendente')->sum('valor_final'),
            'atrasado' => (float) Mensalidade::where('status', 'atrasado')->sum('valor_final'),
        ];

        $pdf = Pdf::loadView('pdf.mensalidades', compact('mensalidades', 'totais'))
            ->setPaper('a4', 'portrait');

        return $pdf->stream('relatorio-mensalidades-escola-vision.pdf');
    }

    /**
     * PDF do boletim do aluno
     */
    public function pdfBoletim(Request $request): Response //resposta de geração stream ou download 
    {
        $alunoId = $request->query('aluno_id'); // individual ou consolidado 

        $alunosQuery = Aluno::with(['turma', 'notas.avaliacao', 'frequencias'])
            ->where('categoria', 'aluno') // apenas os alunos do crud de pessoas =
            ->orderBy('nome');

        if ($alunoId) {
            $alunosQuery->where('id', $alunoId);
        }

        $alunos = $alunosQuery->get();

        // map percorre
        $boletins = $alunos->map(function (Aluno $aluno): array { 
            $notas = $aluno->notas->sortByDesc(fn ($nota) => $nota->avaliacao?->data_aplicacao?->timestamp ?? 0)->values();
            $frequencias = $aluno->frequencias->sortByDesc('data_aula')->values();
            $totalAulas = $frequencias->count();
            $totalPresencas = $frequencias->whereIn('status', ['presente', 'justificada'])->count();
            // conta faltas justificadas como presenças
            $totalFaltas = $frequencias->where('status', 'falta')->count();

            return [
                'aluno' => $aluno,
                'notas' => $notas,
                'media' => $notas->count() > 0 ? round((float) $notas->avg('nota'), 2) : 0.0,
                'frequencias' => $frequencias,
                'totalAulas' => $totalAulas,
                'totalPresencas' => $totalPresencas,
                'totalFaltas' => $totalFaltas,
                'porcentagem' => $totalAulas > 0 ? round(($totalPresencas / $totalAulas) * 100, 1) : 100.0,
            ];
        });

        $data = [
            'title' => $alunoId && $alunos->isNotEmpty() // se o aluno for selecionado 
                ? 'Boletim Individual do Aluno — '.$alunos->first()->nome
                : 'Boletim Escolar Consolidado dos Alunos',
            'date' => now()->format('d/m/Y H:i'),
            'boletins' => $boletins,
        ];

        $pdf = Pdf::loadView('pdf.boletim', $data)
            ->setPaper('a4', 'portrait');

        return $request->boolean('download')
            ? $pdf->download('relatorio-boletim-escolar-vision.pdf')
            : $pdf->stream('relatorio-boletim-escolar-vision.pdf');
    }

    /**
     * PDF - calendário de aulas
     */
    public function pdfCalendarioAulas(Request $request): Response
    {
        $professorId = $request->query('professor_id');
        $busca = trim((string) $request->query('busca', ''));
        // trim remove espaços 
        $query = Aulas::with(['turma', 'professor', 'professorSubstituto']);

        if ($professorId) {
            $query->where(function ($q) use ($professorId): void {
                $q->where('professor_id', $professorId)
                    ->orWhere('professor_substituto_id', $professorId); //evita quebrar outros filtros de busca 
            });
        }

        if ($busca !== '') {
            $query->where(function ($q) use ($busca): void {
                $q->where('titulo', 'like', "%{$busca}%")
                    ->orWhere('sala', 'like', "%{$busca}%")
                    ->orWhereHas('turma', fn ($tq) => $tq->where('nome', 'like', "%{$busca}%")); //filtra turma, tabela relacionada
            });
        }

        $aulas = $query->orderBy('data_hora')->orderBy('horario_inicio')->get();
        $professorFiltro = $professorId ? Professor::find($professorId) : null;

        $data = [
            'title' => 'Calendário Geral de Aulas e Salas Físicas',
            'date' => now()->format('d/m/Y H:i'),
            'aulas' => $aulas,
            'professorFiltro' => $professorFiltro,
            'busca' => $busca,
        ];

        $pdf = Pdf::loadView('pdf.calendario_aulas', $data)
            ->setPaper('a4', 'landscape');

        return $request->boolean('download')
            ? $pdf->download('relatorio-calendario-aulas-vision.pdf')
            : $pdf->stream('relatorio-calendario-aulas-vision.pdf');
    }

    /**
     * Formulário de registro de despesa (insumo didático ou manutenção da infraestrutura).
     */
    public function createDespesa(): View
    {
        $data = new Despesa;

        return view('relatorios.despesa_form', compact('data'));
    }

    public function storeDespesa(Request $request): RedirectResponse
    {
        $validated = $this->validateDespesa($request);

        Despesa::create($validated);

        // Substituição de nome 
        $nomeTipo = $validated['tipo'] === 'insumo' ? 'Compra de Insumo' : 'Despesa de Manutenção';

        return redirect()->route('relatorios.index')->with('success', $nomeTipo.' registrada com sucesso no balanço financeiro!');
    }

    /**
     * Formulário de edição de despesa no balanço financeiro.
     */
    public function editDespesa(Despesa $despesa): View
    {
        $data = $despesa;

        return view('relatorios.despesa_form', compact('data'));
    }

    /**
     * Atualiza despesa existente no balanço financeiro.
     */
    public function updateDespesa(Request $request, Despesa $despesa): RedirectResponse
    {
        $validated = $this->validateDespesa($request);

        $despesa->update($validated);

        return redirect()->route('relatorios.index')->with('success', 'Registro de despesa atualizado com sucesso no balanço financeiro!');
    }

    /**
     * Remove despesa do balanço.
     */
    public function destroyDespesa(Despesa $despesa): RedirectResponse
    {
        $despesa->delete();

        return redirect()->route('relatorios.index')->with('success', 'Registro de despesa removido.');
    }

    /**
     * Valida os campos de cadastro e edição de despesa.
     *
     * @return array<string, mixed>
     */
    private function validateDespesa(Request $request): array
    {
        return $request->validate([
            'tipo' => ['required', Rule::in(['insumo', 'manutencao'])],
            'descricao' => ['required', 'string', 'max:150'],
            'quantidade' => ['required', 'integer', 'min:1'],
            'valor' => ['required', 'numeric', 'min:0.01'],
            'fornecedor' => ['nullable', 'string', 'max:100'],
            'data_registro' => ['required', 'date'],
            'observacoes' => ['nullable', 'string'],
        ]);
    }
}
