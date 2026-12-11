<?php

namespace Tests\Feature;

use App\Models\Professor;
use App\Models\Turmas;
use App\Models\User;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Tests\TestCase;

class TurmaCrudTest extends TestCase
{
    use LazilyRefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->actingAs(User::factory()->create());
    }

    public function test_index_and_forms_render_turma_data(): void
    {
        $turma = Turmas::factory()->create([
            'nome' => '1º Ano A',
            'ano_letivo' => '2026',
            'turno' => 'manha',
            'sala' => 'Sala 101',
        ]);

        $this->get(route('turma.index'))
            ->assertOk()
            ->assertSee('1º Ano A')
            ->assertSee('2026')
            ->assertSee('Manhã')
            ->assertSee('Sala 101');

        $this->get(route('turma.create'))
            ->assertOk()
            ->assertSee('Nova turma');

        $this->get(route('turma.edit', $turma))
            ->assertOk()
            ->assertSee('1º Ano A')
            ->assertSee('Editar turma');
    }

    public function test_store_creates_new_turma(): void
    {
        $response = $this->post(route('turma.store'), [
            'nome' => '3º Ano Terceirão',
            'ano_letivo' => '2026',
            'turno' => 'integral',
            'sala' => 'Auditório 2',
        ]);

        $response->assertRedirectToRoute('turma.index');

        $this->assertDatabaseHas('turmas', [
            'nome' => '3º Ano Terceirão',
            'ano_letivo' => '2026',
            'turno' => 'integral',
            'sala' => 'Auditório 2',
        ]);
    }

    public function test_store_validates_required_fields(): void
    {
        $this->from(route('turma.create'))
            ->post(route('turma.store'), [])
            ->assertRedirect(route('turma.create'))
            ->assertSessionHasErrors(['nome', 'turno']);
    }

    public function test_update_modifies_turma(): void
    {
        $turma = Turmas::factory()->create([
            'nome' => 'Turma Antiga',
            'turno' => 'manha',
        ]);

        $this->put(route('turma.update', $turma), [
            'nome' => 'Turma Atualizada',
            'ano_letivo' => '2027',
            'turno' => 'tarde',
            'sala' => 'Laboratório 3',
        ])->assertRedirectToRoute('turma.index');

        $this->assertDatabaseHas('turmas', [
            'id' => $turma->id,
            'nome' => 'Turma Atualizada',
            'ano_letivo' => '2027',
            'turno' => 'tarde',
            'sala' => 'Laboratório 3',
        ]);
    }

    public function test_destroy_removes_turma_without_professores(): void
    {
        $turma = Turmas::factory()->create();

        $this->delete(route('turma.destroy', $turma))
            ->assertRedirectToRoute('turma.index');

        $this->assertDatabaseMissing('turmas', [
            'id' => $turma->id,
        ]);
    }

    public function test_destroy_blocks_removal_when_turma_has_professores(): void
    {
        $turma = Turmas::factory()->create();
        Professor::factory()->create([
            'turma_id' => $turma->id,
        ]);

        $this->delete(route('turma.destroy', $turma))
            ->assertRedirectToRoute('turma.index')
            ->assertSessionHas('error');

        $this->assertDatabaseHas('turmas', [
            'id' => $turma->id,
        ]);
    }

    public function test_search_filters_turmas_by_field(): void
    {
        $alvo = Turmas::factory()->create(['nome' => 'Turma Alpha Especial', 'turno' => 'manha']);
        $outra = Turmas::factory()->create(['nome' => 'Turma Beta Regular', 'turno' => 'tarde']);

        $response = $this->post(route('turma.search'), [
            'tipo' => 'nome',
            'valor' => 'Alpha',
        ]);

        $response->assertOk()
            ->assertSee('Turma Alpha Especial')
            ->assertDontSee('Turma Beta Regular');
    }
}
