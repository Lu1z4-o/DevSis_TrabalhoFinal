<?php

namespace Tests\Feature;

use App\Models\Eventos;
use App\Models\User;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Tests\TestCase;

class EventosCrudTest extends TestCase
{
    use LazilyRefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->actingAs(User::factory()->create());
    }

    public function test_index_and_forms_render_cultural_events(): void
    {
        $evento = Eventos::create([
            'titulo' => 'Semana de Teatro e Música',
            'inicio_em' => now()->addDays(5),
            'local' => 'Teatro Municipal',
            'limite_participantes' => 100,
        ]);

        $this->get(route('evento.index'))
            ->assertOk()
            ->assertSee('Semana de Teatro e Música')
            ->assertSee('Teatro Municipal');

        $this->get(route('evento.create'))
            ->assertOk()
            ->assertSee('Novo evento cultural');

        $this->get(route('evento.edit', $evento))
            ->assertOk()
            ->assertSee('Semana de Teatro e Música');
    }

    public function test_store_and_update_cultural_event(): void
    {
        $response = $this->post(route('evento.store'), [
            'titulo' => 'Feira das Profissões 2026',
            'inicio_em' => '2026-11-20 09:00:00',
            'local' => 'Ginásio Escolar',
            'limite_participantes' => 150,
        ]);

        $response->assertRedirectToRoute('evento.index');
        $this->assertDatabaseHas('eventos', ['titulo' => 'Feira das Profissões 2026']);

        $evento = Eventos::where('titulo', 'Feira das Profissões 2026')->firstOrFail();

        $this->put(route('evento.update', $evento), [
            'titulo' => 'Feira das Profissões 2026 - Atualizada',
            'inicio_em' => '2026-11-20 10:00:00',
            'local' => 'Pátio Coberto',
            'limite_participantes' => 200,
        ])->assertRedirectToRoute('evento.index');

        $this->assertDatabaseHas('eventos', ['titulo' => 'Feira das Profissões 2026 - Atualizada']);
    }

    public function test_student_can_register_for_event_with_guests_and_dietary_restrictions(): void
    {
        $evento = Eventos::create([
            'titulo' => 'Conferência de Astronomia',
            'inicio_em' => now()->addDays(2),
            'local' => 'Planetário',
            'limite_participantes' => 5,
        ]);

        $response = $this->post(route('evento.salvar_inscricao', $evento), [
            'nome_aluno' => 'Carla Pires',
            'email_aluno' => 'carla.pires@aluno.test',
            'convidados_extras' => 2,
            'restricoes_alimentares' => 'Vegetariana',
        ]);

        $response->assertRedirectToRoute('evento.index')
            ->assertSessionHas('success');

        $this->assertDatabaseHas('inscricoes_eventos', [
            'evento_id' => $evento->id,
            'nome_aluno' => 'Carla Pires',
            'convidados_extras' => 2,
            'restricoes_alimentares' => 'Vegetariana',
        ]);
    }

    public function test_student_registration_is_blocked_when_capacity_is_exceeded(): void
    {
        $evento = Eventos::create([
            'titulo' => 'Palestra Exclusiva',
            'inicio_em' => now()->addDays(2),
            'local' => 'Sala VIP',
            'limite_participantes' => 2,
        ]);

        // Tenta inscrever 1 aluno + 2 convidados = 3 vagas (excede limite de 2)
        $response = $this->post(route('evento.salvar_inscricao', $evento), [
            'nome_aluno' => 'Danilo Marques',
            'email_aluno' => 'danilo@aluno.test',
            'convidados_extras' => 2,
        ]);

        $response->assertSessionHas('error');
        $this->assertDatabaseMissing('inscricoes_eventos', ['nome_aluno' => 'Danilo Marques']);
    }
}
