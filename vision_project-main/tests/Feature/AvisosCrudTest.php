<?php

namespace Tests\Feature;

use App\Models\Aviso;
use App\Models\Turmas;
use App\Models\User;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Tests\TestCase;

class AvisosCrudTest extends TestCase
{
    use LazilyRefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->actingAs(User::factory()->create());
    }

    public function test_index_and_forms_render_notice_board(): void
    {
        $aviso = Aviso::create([
            'titulo' => 'Reunião de Pais e Mestres',
            'conteudo' => 'Convidamos todos os pais e responsáveis para a reunião trimestral.',
            'tipo' => 'institucional',
            'autor' => 'Diretoria de Ensino',
        ]);

        $this->get(route('aviso.index'))
            ->assertOk()
            ->assertSee('Reunião de Pais e Mestres')
            ->assertSee('Diretoria de Ensino');

        $this->get(route('aviso.create'))
            ->assertOk()
            ->assertSee('Publicar novo aviso no mural');

        $this->get(route('aviso.edit', $aviso))
            ->assertOk()
            ->assertSee('Reunião de Pais e Mestres');
    }

    public function test_store_and_update_notice(): void
    {
        $turma = Turmas::factory()->create(['nome' => '3º Ano Terceirão']);

        $response = $this->post(route('aviso.store'), [
            'titulo' => 'Alerta Urgente de Simulado',
            'conteudo' => 'O simulado terá início impreterivelmente às 08h00.',
            'tipo' => 'urgente',
            'autor' => 'Coordenação',
            'turma_id' => $turma->id,
        ]);

        $response->assertRedirectToRoute('aviso.index');
        $this->assertDatabaseHas('avisos', [
            'titulo' => 'Alerta Urgente de Simulado',
            'tipo' => 'urgente',
        ]);
    }

    public function test_destroy_removes_notice(): void
    {
        $aviso = Aviso::create([
            'titulo' => 'Aviso Exclusão',
            'conteudo' => 'Conteúdo teste',
            'tipo' => 'institucional',
            'autor' => 'Coordenação',
        ]);

        $this->delete(route('aviso.destroy', $aviso))
            ->assertRedirectToRoute('aviso.index');

        $this->assertDatabaseMissing('avisos', ['id' => $aviso->id]);
    }
}
