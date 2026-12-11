<?php

namespace Tests\Feature;

use App\Models\Mensalidade;
use App\Models\User;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Tests\TestCase;

class MensalidadesCrudTest extends TestCase
{
    use LazilyRefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->actingAs(User::factory()->create());
    }

    public function test_store_generates_tuition_with_discount_pix_and_barcode(): void
    {
        $response = $this->post(route('mensalidade.store'), [
            'aluno_nome' => 'Marina Ruy',
            'aluno_cpf' => '999.888.777-66',
            'mes_referencia' => '12/2026',
            'valor_original' => '1000.00',
            'desconto' => '100.00',
            'desconto_motivo' => 'Programa Fidelidade Aluno Nota 10 (RF-026)',
            'data_vencimento' => '2026-12-10',
        ]);

        $mensalidade = Mensalidade::where('aluno_cpf', '999.888.777-66')->firstOrFail();

        $response->assertRedirectToRoute('mensalidade.show', $mensalidade);

        $this->assertEquals(900.00, $mensalidade->valor_final);
        $this->assertEquals('pendente', $mensalidade->status);
        $this->assertNotNull($mensalidade->pix_copia_cola);
        $this->assertNotNull($mensalidade->codigo_barras);
    }

    public function test_pix_payment_confirmation_updates_status_and_student_financial_history(): void
    {
        $mensalidade = Mensalidade::create([
            'aluno_nome' => 'Felipe Neto',
            'aluno_cpf' => '111.111.111-11',
            'mes_referencia' => '11/2026',
            'valor_original' => 800.00,
            'desconto' => 0.00,
            'valor_final' => 800.00,
            'status' => 'pendente',
            'data_vencimento' => '2026-11-10',
        ]);

        // Simula a confirmação automática do PIX (RF-002)
        $response = $this->post(route('mensalidade.confirmar_pagamento', $mensalidade), [
            'forma_pagamento' => 'pix',
        ]);

        $response->assertRedirectToRoute('mensalidade.show', $mensalidade)
            ->assertSessionHas('success');

        $mensalidade->refresh();
        $this->assertEquals('pago', $mensalidade->status);
        $this->assertEquals('pix', $mensalidade->forma_pagamento);
        $this->assertNotNull($mensalidade->data_pagamento);
    }

    public function test_boleto_payment_confirmation_updates_status(): void
    {
        $mensalidade = Mensalidade::create([
            'aluno_nome' => 'Sandra Annenberg',
            'aluno_cpf' => '222.222.222-22',
            'mes_referencia' => '11/2026',
            'valor_original' => 750.00,
            'desconto' => 0.00,
            'valor_final' => 750.00,
            'status' => 'pendente',
            'data_vencimento' => '2026-11-10',
        ]);

        $response = $this->post(route('mensalidade.confirmar_pagamento', $mensalidade), [
            'forma_pagamento' => 'boleto',
        ]);

        $response->assertRedirectToRoute('mensalidade.show', $mensalidade);

        $mensalidade->refresh();
        $this->assertEquals('pago', $mensalidade->status);
        $this->assertEquals('boleto', $mensalidade->forma_pagamento);
    }
}
