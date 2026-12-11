<?php

namespace Tests\Feature;

use App\Models\Aulas;
use App\Models\Professor;
use App\Models\Turmas;
use App\Models\User;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Tests\TestCase;

class AulasCrudTest extends TestCase
{
    use LazilyRefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->actingAs(User::factory()->create());
    }

    public function test_store_class_blocks_schedule_and_room_conflicts(): void
    {
        $turmaA = Turmas::factory()->create(['turno' => 'manha']);
        $turmaB = Turmas::factory()->create(['turno' => 'manha']);
        $profA = Professor::factory()->create();
        $profB = Professor::factory()->create();

        // 1. Cadastra primeira aula
        $this->post(route('aula.store'), [
            'titulo' => 'Química Orgânica',
            'turma_id' => $turmaA->id,
            'professor_id' => $profA->id,
            'sala' => 'Lab 1',
            'data_hora' => '2026-11-20',
            'horario_inicio' => '08:00',
            'horario_fim' => '09:40',
        ])->assertRedirectToRoute('aula.index');

        // 2. Tenta cadastrar outra aula na mesma sala no mesmo dia e horário (RF-020)
        $response = $this->post(route('aula.store'), [
            'titulo' => 'Biologia Geral',
            'turma_id' => $turmaB->id,
            'professor_id' => $profB->id,
            'sala' => 'Lab 1', // Mesma sala!
            'data_hora' => '2026-11-20',
            'horario_inicio' => '08:30',
            'horario_fim' => '10:00',
        ]);

        $response->assertSessionHas('error');
        $this->assertDatabaseMissing('aulas', ['titulo' => 'Biologia Geral']);
    }

    public function test_store_class_shows_period_inconsistency_errors_when_end_is_before_start_or_outside_shift(): void
    {
        $turmaTarde = Turmas::factory()->create([
            'nome' => 'Inglês Kids & Teens (A2)',
            'turno' => 'tarde',
        ]);
        $prof = Professor::factory()->create();

        // Início 10:30, Fim 09:10 em turma da Tarde -> ambos os erros de inconsistência de período
        $response = $this->from(route('aula.create'))->post(route('aula.store'), [
            'titulo' => 'Inglês',
            'turma_id' => $turmaTarde->id,
            'professor_id' => $prof->id,
            'sala' => '202',
            'data_hora' => '2026-11-28',
            'horario_inicio' => '10:30',
            'horario_fim' => '09:10',
        ]);

        $response->assertRedirect(route('aula.create'));
        $response->assertSessionHasErrors(['horario_inicio', 'horario_fim']);
        $this->assertDatabaseMissing('aulas', ['titulo' => 'Inglês']);

        $this->followingRedirects()
            ->from(route('aula.create'))
            ->post(route('aula.store'), [
                'titulo' => 'Inglês',
                'turma_id' => $turmaTarde->id,
                'professor_id' => $prof->id,
                'sala' => '202',
                'data_hora' => '2026-11-28',
                'horario_inicio' => '10:30',
                'horario_fim' => '09:10',
            ])
            ->assertSee('Inconsistência de período: o horário de término deve ser posterior ao horário de início.')
            ->assertSee('Inconsistência com o período da turma');
    }

    public function test_update_class_blocks_period_inconsistency(): void
    {
        $turmaNoite = Turmas::factory()->create([
            'nome' => 'Inglês C1',
            'turno' => 'noite',
        ]);
        $prof = Professor::factory()->create();

        $aula = Aulas::create([
            'titulo' => 'Conversação',
            'turma_id' => $turmaNoite->id,
            'professor_id' => $prof->id,
            'sala' => 'Sala 105',
            'data_hora' => '2026-11-28',
            'horario_inicio' => '19:00',
            'horario_fim' => '20:30',
        ]);

        $response = $this->from(route('aula.edit', $aula))->put(route('aula.update', $aula), [
            'titulo' => 'Conversação',
            'turma_id' => $turmaNoite->id,
            'professor_id' => $prof->id,
            'sala' => 'Sala 105',
            'data_hora' => '2026-11-28',
            'horario_inicio' => '15:00',
            'horario_fim' => '14:00',
        ]);

        $response->assertRedirect(route('aula.edit', $aula));
        $response->assertSessionHasErrors(['horario_inicio', 'horario_fim']);
    }

    public function test_teacher_substitution_registers_coverage_and_updates_class(): void
    {
        $turma = Turmas::factory()->create();
        $profTitular = Professor::factory()->create(['name' => 'Prof. Titular']);
        $profSubstituto = Professor::factory()->create(['name' => 'Prof. Substituto']);

        $aula = Aulas::create([
            'titulo' => 'Sociologia',
            'turma_id' => $turma->id,
            'professor_id' => $profTitular->id,
            'sala' => 'Sala 201',
            'data_hora' => '2026-11-22 10:00:00',
            'horario_inicio' => '10:00',
            'horario_fim' => '11:40',
        ]);

        // RF-022: Registro de substituição de professor
        $response = $this->post(route('aula.substituir_professor', $aula), [
            'professor_substituto_id' => $profSubstituto->id,
        ]);

        $response->assertRedirect();
        $aula->refresh();

        $this->assertEquals($profSubstituto->id, $aula->professor_substituto_id);

        // Notícia gerada no mural
        $this->assertDatabaseHas('avisos', [
            'turma_id' => $turma->id,
            'tipo' => 'aula_alterada',
        ]);
    }
}
