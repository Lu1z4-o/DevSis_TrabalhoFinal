<?php

namespace Tests\Feature;

use App\Models\Professor;
use App\Models\Turmas;
use App\Models\User;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ProfessorCrudTest extends TestCase
{
    use LazilyRefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->actingAs(User::factory()->create());
    }

    public function test_index_and_forms_render_professor_data_and_turmas(): void
    {
        $turma = Turmas::factory()->create(['nome' => 'Turma Azul']);
        $professor = Professor::factory()->create([
            'name' => 'Ana Silva',
            'turma_id' => $turma->id,
        ]);

        $this->get(route('professor.index'))
            ->assertOk()
            ->assertSee('Ana Silva')
            ->assertSee('Turma Azul');

        $this->get(route('professor.create'))
            ->assertOk()
            ->assertSee('Turma Azul');

        $this->get(route('professor.edit', $professor))
            ->assertOk()
            ->assertSee('Ana Silva');
    }

    public function test_store_persists_professor_and_uploaded_photo(): void
    {
        Storage::fake('public');
        $turma = Turmas::factory()->create(['nome' => 'Turma Verde']);
        $outraTurma = Turmas::factory()->create(['nome' => 'Turma Azul']);

        $response = $this->post(route('professor.store'), [
            'name' => 'Bruna Costa',
            'cpf' => '12345678901',
            'email' => 'bruna@example.test',
            'telefone' => '11999990000',
            'turma_ids' => [$turma->id, $outraTurma->id],
            'foto' => UploadedFile::fake()->image('bruna.jpg'),
        ]);

        $response->assertRedirectToRoute('professor.index');
        $professor = Professor::query()->where('cpf', '12345678901')->firstOrFail();

        $this->assertDatabaseHas('professors', [
            'id' => $professor->id,
            'name' => 'Bruna Costa',
            'turma_id' => $turma->id,
        ]);
        $this->assertDatabaseHas('professor_turma', [
            'professor_id' => $professor->id,
            'turma_id' => $turma->id,
        ]);
        $this->assertDatabaseHas('professor_turma', [
            'professor_id' => $professor->id,
            'turma_id' => $outraTurma->id,
        ]);
        $this->assertTrue(Storage::disk('public')->exists($professor->foto));
    }

    public function test_store_rejects_missing_required_fields(): void
    {
        $this->from(route('professor.create'))
            ->post(route('professor.store'), [])
            ->assertRedirect(route('professor.create'))
            ->assertSessionHasErrors(['name', 'cpf']);
    }

    public function test_update_preserves_existing_photo_when_no_new_file_is_uploaded(): void
    {
        Storage::fake('public');
        $foto = UploadedFile::fake()->image('foto.jpg')->store('professores', 'public');
        $professor = Professor::factory()->create([
            'name' => 'Nome Antigo',
            'foto' => $foto,
        ]);

        $this->put(route('professor.update', $professor), [
            'name' => 'Nome Atualizado',
            'cpf' => $professor->cpf,
            'email' => $professor->email,
            'telefone' => $professor->telefone,
            'turma_id' => '',
        ])->assertRedirectToRoute('professor.index');

        $this->assertDatabaseHas('professors', [
            'id' => $professor->id,
            'name' => 'Nome Atualizado',
            'foto' => $foto,
        ]);
        $this->assertTrue(Storage::disk('public')->exists($foto));
    }

    public function test_update_syncs_multiple_selected_turmas(): void
    {
        $professor = Professor::factory()->create();
        $turmaA = Turmas::factory()->create();
        $turmaB = Turmas::factory()->create();
        $professor->turmas()->sync([$turmaA->id]);

        $this->put(route('professor.update', $professor), [
            'name' => $professor->name,
            'cpf' => $professor->cpf,
            'email' => $professor->email,
            'telefone' => $professor->telefone,
            'turma_ids' => [$turmaA->id, $turmaB->id],
        ])->assertRedirectToRoute('professor.index');

        $this->assertEqualsCanonicalizing(
            [$turmaA->id, $turmaB->id],
            $professor->fresh()->turmas()->pluck('turmas.id')->all()
        );
    }

    public function test_destroy_removes_professor_and_its_photo(): void
    {
        Storage::fake('public');
        $foto = UploadedFile::fake()->image('foto.jpg')->store('professores', 'public');
        $professor = Professor::factory()->create(['foto' => $foto]);

        $this->delete(route('professor.destroy', $professor))
            ->assertRedirectToRoute('professor.index');

        $this->assertDatabaseMissing('professors', ['id' => $professor->id]);
        $this->assertFalse(Storage::disk('public')->exists($foto));
    }

    public function test_search_filters_by_an_allowed_field(): void
    {
        Professor::factory()->create(['name' => 'Carla Souza']);
        Professor::factory()->create(['name' => 'Daniel Lima']);

        $this->post(route('professor.search'), [
            'tipo' => 'name',
            'valor' => 'Carla',
        ])
            ->assertOk()
            ->assertSee('Carla Souza')
            ->assertDontSee('Daniel Lima');
    }
}
