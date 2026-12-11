<?php

namespace App\Http\Controllers;

use App\Models\Aluno;
use App\Models\Mensalidade;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class MensalidadesController extends Controller
{
    /**
     * Histórico financeiro geral de mensalidades.
     */
    public function index(Request $request): View
    {
        $statusFiltro = $request->query('status');
        $cpfFiltro = $request->query('cpf');

        $query = Mensalidade::query();

        if ($statusFiltro) {
            $query->where('status', $statusFiltro);
        }

        if ($cpfFiltro) {
            $query->where('aluno_cpf', $cpfFiltro);
        }

        $dados = $query->orderByDesc('data_vencimento')->get();

        $totais = $this->resumoTotais();
        $percentuaisMensalidades = Mensalidade::percentuaisPorStatus();
        $chartMensalidadesPercentual = Mensalidade::criarGraficoPercentualStatus($percentuaisMensalidades);

        return view('mensalidades.list', compact(
            'dados',
            'statusFiltro',
            'cpfFiltro',
            'totais',
            'percentuaisMensalidades',
            'chartMensalidadesPercentual'
        ));
    }

    /**
     * Formulário para cadastrar cobrança / mensalidade.
     */
    public function create(): View
    {
        $data = new Mensalidade;
        $alunos = Aluno::where('status_matricula', 'ativa')->orderBy('nome')->get();

        return view('mensalidades.form', compact('data', 'alunos'));
    }

    /**
     * Salva nova mensalidade aplicando regras de desconto e gerando PIX e Boleto.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'aluno_nome' => ['required', 'string', 'max:150'],
            'aluno_cpf' => ['required', 'string', 'max:16'],
            'mes_referencia' => ['required', 'string', 'max:10'],
            'valor_original' => ['required', 'numeric', 'min:0'],
            'desconto' => ['nullable', 'numeric', 'min:0'],
            'desconto_motivo' => ['nullable', 'string', 'max:150'],
            'data_vencimento' => ['required', 'date'],
        ]);

        $desconto = (float) ($validated['desconto'] ?? 0);
        $valorOriginal = (float) $validated['valor_original'];
        $valorFinal = max(0, $valorOriginal - $desconto);

        $validated['desconto'] = $desconto;
        $validated['valor_final'] = $valorFinal;
        $validated['status'] = 'pendente';

        // Gera código de barras de boleto
        $validated['codigo_barras'] = sprintf(
            '34191.%05d %05d.%06d %05d.%06d 1 %04d%010d',
            rand(10000, 99999),
            rand(10000, 99999),
            rand(100000, 999999),
            rand(10000, 99999),
            rand(100000, 999999),
            rand(1000, 9999),
            (int) ($valorFinal * 100)
        );

        // Gera payload PIX Copia e Cola
        $txId = strtoupper(bin2hex(random_bytes(8)));
        $validated['pix_copia_cola'] = '00020126580014br.gov.bcb.pix0136financeiro@visionidiomas.com.br520400005303986540'.
            number_format($valorFinal, 2, '.', '').'5802BR5921ESCOLA IDIOMAS VISION6009SAO PAULO62070503'.$txId.'6304';

        $mensalidade = Mensalidade::create($validated);

        return redirect()->route('mensalidade.show', $mensalidade)
            ->with('success', 'Mensalidade gerada com sucesso! Você pode realizar o pagamento via PIX ou Boleto abaixo.');
    }

    /**
     * Tela de detalhe da mensalidade com pagamento via PIX e Boleto.
     */
    public function show(Mensalidade $mensalidade): View
    {
        return view('mensalidades.show', compact('mensalidade'));
    }

    /**
     * Confirmação automática do pagamento via PIX ou Boleto.
     */
    public function confirmarPagamento(Request $request, Mensalidade $mensalidade): RedirectResponse
    {
        $validated = $request->validate([
            'forma_pagamento' => ['required', Rule::in(['pix', 'boleto'])],
        ]);

        $mensalidade->update([
            'status' => 'pago',
            'data_pagamento' => now(),
            'forma_pagamento' => $validated['forma_pagamento'],
        ]);

        return redirect()->route('mensalidade.show', $mensalidade)
            ->with('success', 'Pagamento confirmado com sucesso via '.strtoupper($validated['forma_pagamento']).'! Histórico financeiro atualizado automaticamente.');
    }

    /**
     * Exclusão de registro financeiro.
     */
    public function destroy(Mensalidade $mensalidade): RedirectResponse
    {
        $mensalidade->delete();

        return redirect()->route('mensalidade.index')->with('success', 'Registro financeiro removido com sucesso.');
    }

    /**
     * Busca no histórico financeiro.
     */
    public function search(Request $request): View
    {
        $validated = $request->validate([
            'tipo' => ['required', Rule::in(['aluno_nome', 'aluno_cpf', 'mes_referencia'])],
            'valor' => ['nullable', 'string', 'max:255'],
        ]);

        $valor = trim($validated['valor'] ?? '');
        $query = Mensalidade::query();

        if ($valor !== '') {
            $query->where($validated['tipo'], 'like', "%{$valor}%");
        }

        $dados = $query->orderByDesc('data_vencimento')->get();
        $statusFiltro = null;
        $cpfFiltro = null;

        $totais = $this->resumoTotais();
        $percentuaisMensalidades = Mensalidade::percentuaisPorStatus();
        $chartMensalidadesPercentual = Mensalidade::criarGraficoPercentualStatus($percentuaisMensalidades);

        return view('mensalidades.list', compact(
            'dados',
            'statusFiltro',
            'cpfFiltro',
            'totais',
            'percentuaisMensalidades',
            'chartMensalidadesPercentual'
        ));
    }

    /**
     * Consolida os totais financeiros de mensalidades por status.
     *
     * @return array{recebido: float|int|string, pendente: float|int|string, atrasado: float|int|string}
     */
    private function resumoTotais(): array
    {
        return [
            'recebido' => Mensalidade::where('status', 'pago')->sum('valor_final'),
            'pendente' => Mensalidade::where('status', 'pendente')->sum('valor_final'),
            'atrasado' => Mensalidade::where('status', 'atrasado')->sum('valor_final'),
        ];
    }
}
