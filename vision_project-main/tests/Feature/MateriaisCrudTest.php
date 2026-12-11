<?php

namespace Tests\Feature;

use App\Models\Materiais_didaticos;
use App\Models\Turmas;
use App\Models\User;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class MateriaisCrudTest extends TestCase
{
    use LazilyRefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->actingAs(User::factory()->create());
    }

    public function test_index_filters_materials_by_enrolled_class(): void
    {
        $turmaA = Turmas::factory()->create(['nome' => 'Turma Alfa']);
        $turmaB = Turmas::factory()->create(['nome' => 'Turma Beta']);

        $matA = Materiais_didaticos::create([
            'titulo' => 'Apostila Alfa Exclusiva',
            'autor' => 'Prof. Silva',
            'turma_id' => $turmaA->id,
        ]);

        $matB = Materiais_didaticos::create([
            'titulo' => 'Livro Beta',
            'autor' => 'Prof. Souza',
            'turma_id' => $turmaB->id,
        ]);

        // RF-005: Consulta com filtro por turma matriculada
        $this->get(route('material.index', ['turma_id' => $turmaA->id]))
            ->assertOk()
            ->assertSee('Apostila Alfa Exclusiva')
            ->assertDontSee('Livro Beta');
    }

    public function test_store_creates_material_with_uploaded_file(): void
    {
        Storage::fake('public');

        $response = $this->post(route('material.store'), [
            'titulo' => 'E-book de Química Orgânica',
            'autor' => 'Profa. Helena',
            'edicao' => '4',
            'arquivo' => UploadedFile::fake()->create('quimica.pdf', 500, 'application/pdf'),
        ]);

        $response->assertRedirectToRoute('material.index');
        $material = Materiais_didaticos::where('titulo', 'E-book de Química Orgânica')->firstOrFail();

        $this->assertNotNull($material->arquivo_path);
        $this->assertTrue(Storage::disk('public')->exists($material->arquivo_path));
    }

    public function test_destroy_removes_material_and_associated_file(): void
    {
        Storage::fake('public');
        $arquivo = UploadedFile::fake()->create('apostila.pdf', 200, 'application/pdf')->store('materiais', 'public');

        $material = Materiais_didaticos::create([
            'titulo' => 'Material para Excluir',
            'autor' => 'Autor Teste',
            'arquivo_path' => $arquivo,
        ]);

        $this->delete(route('material.destroy', $material))
            ->assertRedirectToRoute('material.index');

        $this->assertDatabaseMissing('materiais_didaticos', ['id' => $material->id]);
        $this->assertFalse(Storage::disk('public')->exists($arquivo));
    }
}
