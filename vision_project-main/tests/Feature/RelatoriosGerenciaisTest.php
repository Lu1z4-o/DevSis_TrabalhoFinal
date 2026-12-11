<?php

namespace Tests\Feature;

use App\Models\Despesa;
use App\Models\Mensalidade;
use App\Models\User;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Tests\TestCase;

class RelatoriosGerenciaisTest extends TestCase
{
    use LazilyRefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->actingAs(User::factory()->create());
    }

    public function test_partners_dashboard_displays_consolidated_metrics_and_balance(): void
    {
        // 1. Mensalidade paga
        Mensalidade::create([
            'aluno_nome' => 'Aluno Teste',
            'aluno_cpf' => '000.111.222-33',
            'mes_referencia' => '11/2026',
            'valor_original' => 1000.00,
            'desconto' => 100.00,
            'valor_final' => 900.00,
            'status' => 'pago',
            'data_vencimento' => now()->toDateString(),
        ]);

        // 2. Despesa de insumo (RF-023)
        Despesa::create([
            'tipo' => 'insumo',
            'descricao' => 'Giz e apagadores',
            'quantidade' => 10,
            'valor' => 150.00,
            'data_registro' => now()->toDateString(),
        ]);

        // 3. Despesa de manutenção (RF-024)
        Despesa::create([
            'tipo' => 'manutencao',
            'descricao' => 'Conserto de fiação',
            'quantidade' => 1,
            'valor' => 250.00,
            'data_registro' => now()->toDateString(),
        ]);

        // RF-027 e RF-028: Painel executivo dos sócios
        $response = $this->get(route('relatorios.index'))
            ->assertOk()
            ->assertSee('Relatórios Gerenciais')
            ->assertSee('https://cdn.jsdelivr.net/npm/apexcharts', false)
            ->assertSee('new ApexCharts', false)
            ->assertSee('Alunos Matriculados')
            ->assertSee('900,00') // Faturamento
            ->assertSee('400,00') // Total despesas: 150 + 250
            ->assertSee('500,00'); // Saldo geral: 900 - 400

        $this->assertSame(3, substr_count($response->getContent(), 'new ApexCharts('));
    }

    public function test_can_register_new_expense(): void
    {
        $response = $this->post(route('despesa.store'), [
            'tipo' => 'insumo',
            'descricao' => 'Livros didáticos para biblioteca',
            'quantidade' => 15,
            'valor' => '650.00',
            'fornecedor' => 'Editora Saber',
            'data_registro' => '2026-11-13',
        ]);

        $response->assertRedirectToRoute('relatorios.index')
            ->assertSessionHas('success');

        $this->assertDatabaseHas('despesas', [
            'descricao' => 'Livros didáticos para biblioteca',
            'valor' => 650.00,
        ]);
    }
}
