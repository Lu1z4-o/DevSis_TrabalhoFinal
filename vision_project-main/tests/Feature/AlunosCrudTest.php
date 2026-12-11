<?php

namespace Tests\Feature;

use App\Models\Aluno;
use App\Models\Turmas;
use App\Models\User;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Tests\TestCase;

class AlunosCrudTest extends TestCase
{
    use LazilyRefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->actingAs(User::factory()->create());
    }

    public function test_store_creates_student_with_auto_generated_unique_identifier(): void
    {
        $turma = Turmas::factory()->create(['nome' => '1º Ano A']);

        $response = $this->post(route('aluno.store'), [
            'nome' => 'Thiago Martins',
            'cpf' => '111.222.333-00',
            'data_nascimento' => '2008-05-20',
            'telefone' => '(11) 98888-7777',
            'endereco' => 'Av. Paulista, 1000',
            'categoria' => 'aluno',
            'turma_id' => $turma->id,
            'nome_responsavel' => 'Valéria Martins',
            'telefone_responsavel' => '(11) 97777-6666',
            'email_responsavel' => 'valeria@email.test',
            'parentesco_responsavel' => 'Mãe',
        ]);

        $response->assertRedirectToRoute('aluno.index')
            ->assertSessionHas('success');

        $aluno = Aluno::where('cpf', '111.222.333-00')->firstOrFail();

        $this->assertStringStartsWith('ALU-', $aluno->identificador_unico);
        $this->assertEquals('ativa', $aluno->status_matricula);
    }

    public function test_cancellation_of_student_enrollment_records_date_and_reason(): void
    {
        $aluno = Aluno::create([
            'identificador_unico' => 'ALU-2026-0099',
            'nome' => 'Larissa Manoela',
            'cpf' => '222.333.444-00',
            'data_nascimento' => '2007-03-15',
            'categoria' => 'aluno',
            'status_matricula' => 'ativa',
        ]);

        $response = $this->post(route('aluno.cancelar_matricula', $aluno), [
            'motivo_cancelamento' => 'Transferência para colégio bilíngue',
        ]);

        $response->assertRedirect();
        $aluno->refresh();

        $this->assertEquals('cancelada', $aluno->status_matricula);
        $this->assertNotNull($aluno->data_cancelamento);
        $this->assertEquals('Transferência para colégio bilíngue', $aluno->motivo_cancelamento);
    }

    public function test_contacts_per_class_view_renders_students_and_guardians(): void
    {
        $turma = Turmas::factory()->create(['nome' => 'Turma Especial 3B']);
        Aluno::create([
            'identificador_unico' => 'ALU-2026-0050',
            'nome' => 'Enzo Gabriel',
            'cpf' => '333.444.555-00',
            'data_nascimento' => '2009-02-10',
            'categoria' => 'aluno',
            'turma_id' => $turma->id,
            'nome_responsavel' => 'Claudia Gabriel',
            'telefone_responsavel' => '(11) 96666-5555',
        ]);

        $this->get(route('aluno.contatos_por_turma', ['turma_id' => $turma->id]))
            ->assertOk()
            ->assertSee('Enzo Gabriel')
            ->assertSee('Claudia Gabriel')
            ->assertSee('(11) 96666-5555');
    }

    public function test_lgpd_anonymization_routine_anonymizes_inactive_users_over_365_days(): void
    {
        $inativo = Aluno::create([
            'identificador_unico' => 'ALU-2024-0001',
            'nome' => 'Aluno Muito Antigo',
            'cpf' => '444.555.666-00',
            'data_nascimento' => '2000-01-01',
            'telefone' => '(11) 91111-2222',
            'endereco' => 'Rua Antiga, 123',
            'categoria' => 'aluno',
            'ultimo_acesso_em' => now()->subDays(400),
            'anonimizado' => false,
        ]);

        $response = $this->post(route('aluno.anonimizar'));
        $response->assertRedirect();

        $inativo->refresh();
        $this->assertTrue($inativo->anonimizado);
        $this->assertStringContainsString('Anonimizado', $inativo->nome);
        $this->assertNull($inativo->telefone);
        $this->assertNull($inativo->endereco);
    }
}
