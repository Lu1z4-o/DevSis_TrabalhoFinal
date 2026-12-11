<?php

namespace Tests\Feature;

use App\Models\Aluno;
use App\Models\Avaliacao;
use App\Models\Nota;
use App\Models\Turmas;
use App\Models\User;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Tests\TestCase;

class AvaliacoesCrudTest extends TestCase
{
    use LazilyRefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->actingAs(User::factory()->create());
    }

    public function test_store_evaluation_creates_notice_in_notice_board(): void
    {
        $turma = Turmas::factory()->create(['nome' => '2º Ano Ensino Médio']);

        $response = $this->post(route('avaliacao.store'), [
            'titulo' => 'Simulado Trimestral de Biologia',
            'tipo' => 'simulado',
            'turma_id' => $turma->id,
            'criterios_correcao' => '20 questões objetivas',
            'data_aplicacao' => '2026-11-25',
            'peso' => '2.5',
            'banco_questoes' => '1. O que são mitocôndrias?',
            'gabarito' => '1-A',
        ]);

        $response->assertRedirectToRoute('avaliacao.index');

        $this->assertDatabaseHas('avaliacoes', [
            'titulo' => 'Simulado Trimestral de Biologia',
            'tipo' => 'simulado',
        ]);

        // RF-010: "Essa alteração gerará um notícia no sistema."
        $this->assertDatabaseHas('avisos', [
            'turma_id' => $turma->id,
            'tipo' => 'institucional',
        ]);
    }

    public function test_teacher_can_launch_grades_and_validates_range_zero_to_ten(): void
    {
        $turma = Turmas::factory()->create();
        $aluno = Aluno::create([
            'identificador_unico' => 'ALU-2026-0088',
            'nome' => 'Joana Prado',
            'cpf' => '555.666.777-88',
            'data_nascimento' => '2008-01-01',
            'categoria' => 'aluno',
            'turma_id' => $turma->id,
            'status_matricula' => 'ativa',
        ]);

        $avaliacao = Avaliacao::create([
            'titulo' => 'Prova de Álgebra',
            'tipo' => 'prova',
            'turma_id' => $turma->id,
            'data_aplicacao' => '2026-11-15',
            'peso' => 5.0,
        ]);

        // Nota válida de 8.50 (RF-013)
        $response = $this->post(route('avaliacao.salvar_notas', $avaliacao), [
            'notas' => [$aluno->id => '8.50'],
            'observacoes' => [$aluno->id => 'Ótimo raciocínio lógico.'],
        ]);

        $response->assertRedirectToRoute('avaliacao.index')
            ->assertSessionHas('success');

        $this->assertDatabaseHas('notas', [
            'avaliacao_id' => $avaliacao->id,
            'aluno_id' => $aluno->id,
            'nota' => 8.50,
        ]);

        // Nota inválida acima de 10.0 deve ser rejeitada pela validação
        $this->post(route('avaliacao.salvar_notas', $avaliacao), [
            'notas' => [$aluno->id => '12.50'],
        ])->assertSessionHasErrors(['notas.'.$aluno->id]);
    }

    public function test_teacher_can_record_attendance_and_student_portal_calculates_percentage(): void
    {
        $turma = Turmas::factory()->create();
        $aluno = Aluno::create([
            'identificador_unico' => 'ALU-2026-0077',
            'nome' => 'Vinicius Junior',
            'cpf' => '666.777.888-99',
            'data_nascimento' => '2008-07-12',
            'categoria' => 'aluno',
            'turma_id' => $turma->id,
            'status_matricula' => 'ativa',
        ]);

        // Registra chamada (RF-012)
        $this->post(route('frequencia.salvar'), [
            'turma_id' => $turma->id,
            'data_aula' => '2026-11-13',
            'disciplina' => 'Geografia',
            'frequencias' => [$aluno->id => 'presente'],
        ])->assertRedirect();

        $this->assertDatabaseHas('frequencias', [
            'turma_id' => $turma->id,
            'aluno_id' => $aluno->id,
            'status' => 'presente',
        ]);

        // Consulta portal do aluno (RF-008)
        $this->get(route('portal.aluno', ['aluno_id' => $aluno->id]))
            ->assertOk()
            ->assertSee('Vinicius Junior')
            ->assertSee('100%');
    }

    public function test_teacher_can_update_existing_attendance_without_duplicating_records(): void
    {
        $turma = Turmas::factory()->create();
        $aluno = Aluno::create([
            'identificador_unico' => 'ALU-2026-0099',
            'nome' => 'Mariana Costa',
            'cpf' => '111.222.333-44',
            'data_nascimento' => '2007-05-10',
            'categoria' => 'aluno',
            'turma_id' => $turma->id,
            'status_matricula' => 'ativa',
        ]);

        // 1. Registra presença inicialmente
        $this->post(route('frequencia.salvar'), [
            'turma_id' => $turma->id,
            'data_aula' => '2026-11-27',
            'disciplina' => 'Inglês - Conversation',
            'frequencias' => [$aluno->id => 'presente'],
        ])->assertRedirect(route('frequencia.index', [
            'turma_id' => $turma->id,
            'data_aula' => '2026-11-27',
        ]));

        // 2. Altera o mesmo aluno na mesma data para falta
        $this->post(route('frequencia.salvar'), [
            'turma_id' => $turma->id,
            'data_aula' => '2026-11-27',
            'disciplina' => 'Inglês - Listening',
            'frequencias' => [$aluno->id => 'falta'],
        ])->assertRedirect(route('frequencia.index', [
            'turma_id' => $turma->id,
            'data_aula' => '2026-11-27',
        ]));

        // Deve existir apenas 1 registro atualizado (sem duplicar no SQLite)
        $this->assertDatabaseCount('frequencias', 1);
        $this->assertDatabaseHas('frequencias', [
            'turma_id' => $turma->id,
            'aluno_id' => $aluno->id,
            'status' => 'falta',
            'disciplina' => 'Inglês - Listening',
        ]);

        // 3. A tela de frequência deve carregar o status salvo ("Falta") e a disciplina atualizada
        $this->get(route('frequencia.index', [
            'turma_id' => $turma->id,
            'data_aula' => '2026-11-27',
        ]))
            ->assertOk()
            ->assertSee('Salvo: Falta')
            ->assertSee('Inglês - Listening');

        // 4. O portal do aluno deve refletir 0% (1 falta, 0 presenças)
        $this->get(route('portal.aluno', ['aluno_id' => $aluno->id]))
            ->assertOk()
            ->assertSee('0%');
    }
}
