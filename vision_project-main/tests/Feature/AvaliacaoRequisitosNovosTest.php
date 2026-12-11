<?php

namespace Tests\Feature;

use App\Models\Aluno;
use App\Models\Aulas;
use App\Models\Avaliacao;
use App\Models\Despesa;
use App\Models\Frequencia;
use App\Models\MaterialExtra;
use App\Models\Mensalidade;
use App\Models\Nota;
use App\Models\Professor;
use App\Models\Turmas;
use App\Models\User;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AvaliacaoRequisitosNovosTest extends TestCase
{
    use LazilyRefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->actingAs(User::factory()->create());
    }

    public function test_despesas_balanco_supports_search_edit_and_update(): void
    {
        $despesa1 = Despesa::create([
            'tipo' => 'insumo',
            'descricao' => 'Compra de Dicionários Bilíngues',
            'quantidade' => 12,
            'valor' => 480.00,
            'fornecedor' => 'Livraria Central',
            'data_registro' => '2026-11-20',
            'observacoes' => 'NF 1001',
        ]);

        Despesa::create([
            'tipo' => 'manutencao',
            'descricao' => 'Reparo Projetor Sala Paris',
            'quantidade' => 1,
            'valor' => 320.00,
            'fornecedor' => 'TechFix',
            'data_registro' => '2026-11-22',
        ]);

        // Busca por descrição
        $this->post(route('despesa.search'), [
            'tipo' => 'descricao',
            'valor' => 'Dicionários',
        ])
            ->assertOk()
            ->assertSee('Compra de Dicionários Bilíngues')
            ->assertDontSee('Reparo Projetor Sala Paris');

        // Busca por fornecedor
        $this->post(route('despesa.search'), [
            'tipo' => 'fornecedor',
            'valor' => 'TechFix',
        ])
            ->assertOk()
            ->assertSee('Reparo Projetor Sala Paris')
            ->assertDontSee('Compra de Dicionários Bilíngues');

        // Formulário de edição
        $this->get(route('despesa.edit', $despesa1))
            ->assertOk()
            ->assertSee('Editar Despesa da Escola')
            ->assertSee('Compra de Dicionários Bilíngues');

        // Atualização
        $this->put(route('despesa.update', $despesa1), [
            'tipo' => 'insumo',
            'descricao' => 'Compra de Dicionários Oxford',
            'quantidade' => 15,
            'valor' => '600.00',
            'fornecedor' => 'Livraria Central',
            'data_registro' => '2026-11-21',
            'observacoes' => 'NF 1001 atualizada',
        ])
            ->assertRedirectToRoute('relatorios.index')
            ->assertSessionHas('success');

        $this->assertDatabaseHas('despesas', [
            'id' => $despesa1->id,
            'descricao' => 'Compra de Dicionários Oxford',
            'quantidade' => 15,
            'valor' => 600.00,
        ]);
    }

    public function test_materiais_extras_crud_many_to_many_filter_and_image_upload(): void
    {
        Storage::fake('public');

        $turmaInglesA = Turmas::factory()->create(['nome' => 'Inglês Básico A1']);
        $turmaInglesB = Turmas::factory()->create(['nome' => 'Inglês Avançado C1']);
        $turmaEspanhol = Turmas::factory()->create(['nome' => 'Espanhol B1']);

        $pngBinary = base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAYAAAAfFcSJAAAADUlEQVR42mNk+M9QDwADhgGAWjR9awAAAABJRU5ErkJggg==');
        $imagem1 = UploadedFile::fake()->createWithContent('capa-extra.png', $pngBinary);

        // Cadastro com vínculo às turmas e upload de imagem
        $this->post(route('material-extra.store'), [
            'titulo' => 'Guia de Phrasal Verbs & Podcasts',
            'autor' => 'Teacher Mariana',
            'idioma' => 'Inglês',
            'descricao' => 'Material útil para todas as turmas de inglês.',
            'link_digital' => 'https://example.com/phrasal-verbs',
            'turma_ids' => [$turmaInglesA->id, $turmaInglesB->id],
            'imagem' => $imagem1,
        ])->assertRedirectToRoute('material-extra.index');

        $materialExtra = MaterialExtra::where('titulo', 'Guia de Phrasal Verbs & Podcasts')->firstOrFail();
        $this->assertCount(2, $materialExtra->turmas);
        $this->assertNotNull($materialExtra->imagem);
        $this->assertTrue(Storage::disk('public')->exists($materialExtra->imagem));

        // Outro material vinculado apenas a Espanhol
        $materialEspanhol = MaterialExtra::create([
            'titulo' => 'Lista de Falsos Cognatos Espanhol',
            'autor' => 'Prof. Roberto',
            'idioma' => 'Espanhol',
        ]);
        $materialEspanhol->turmas()->sync([$turmaEspanhol->id]);

        // Aba no menu e imagem exibida na listagem
        $this->get(route('material-extra.index'))
            ->assertOk()
            ->assertSee('Materiais Extras')
            ->assertSee('Guia de Phrasal Verbs & Podcasts')
            ->assertSee(Storage::url($materialExtra->imagem));

        // Filtro por turma relacionada
        $this->get(route('material-extra.index', ['turma_id' => $turmaInglesB->id]))
            ->assertOk()
            ->assertSee('Guia de Phrasal Verbs & Podcasts')
            ->assertDontSee('Lista de Falsos Cognatos Espanhol');

        // Busca textual
        $this->post(route('material-extra.search'), [
            'tipo' => 'idioma',
            'valor' => 'Espanhol',
        ])
            ->assertOk()
            ->assertSee('Lista de Falsos Cognatos Espanhol')
            ->assertDontSee('Guia de Phrasal Verbs & Podcasts');

        // Edição e substituição de imagem e turmas vinculadas
        $imagem2 = UploadedFile::fake()->createWithContent('nova-capa.png', $pngBinary);
        $imagemAntiga = $materialExtra->imagem;

        $this->put(route('material-extra.update', $materialExtra), [
            'titulo' => 'Guia de Phrasal Verbs Atualizado',
            'autor' => 'Teacher Mariana',
            'idioma' => 'Inglês',
            'turma_ids' => [$turmaInglesA->id, $turmaEspanhol->id],
            'imagem' => $imagem2,
        ])->assertRedirectToRoute('material-extra.index');

        $materialExtra->refresh();
        $this->assertFalse(Storage::disk('public')->exists($imagemAntiga));
        $this->assertTrue(Storage::disk('public')->exists($materialExtra->imagem));
        $this->assertEqualsCanonicalizing([$turmaInglesA->id, $turmaEspanhol->id], $materialExtra->turmas->pluck('id')->all());

        // Exclusão remove registro e arquivo físico
        $imagemFinal = $materialExtra->imagem;
        $this->delete(route('material-extra.destroy', $materialExtra))
            ->assertRedirectToRoute('material-extra.index');
        $this->assertDatabaseMissing('material_extras', ['id' => $materialExtra->id]);
        $this->assertFalse(Storage::disk('public')->exists($imagemFinal));
    }

    public function test_mensalidades_percentage_larapex_chart_renders_correctly(): void
    {
        // 2 pagos (50%), 1 pendente (25%), 1 atrasado (25%)
        Mensalidade::create([
            'aluno_nome' => 'Aluno 1',
            'aluno_cpf' => '111.111.111-11',
            'mes_referencia' => '12/2026',
            'valor_original' => 400,
            'desconto' => 0,
            'valor_final' => 400,
            'status' => 'pago',
            'data_vencimento' => '2026-12-05',
        ]);
        Mensalidade::create([
            'aluno_nome' => 'Aluno 2',
            'aluno_cpf' => '222.222.222-22',
            'mes_referencia' => '12/2026',
            'valor_original' => 400,
            'desconto' => 0,
            'valor_final' => 400,
            'status' => 'pago',
            'data_vencimento' => '2026-12-05',
        ]);
        Mensalidade::create([
            'aluno_nome' => 'Aluno 3',
            'aluno_cpf' => '333.333.333-33',
            'mes_referencia' => '12/2026',
            'valor_original' => 400,
            'desconto' => 0,
            'valor_final' => 400,
            'status' => 'pendente',
            'data_vencimento' => '2026-12-10',
        ]);
        Mensalidade::create([
            'aluno_nome' => 'Aluno 4',
            'aluno_cpf' => '444.444.444-44',
            'mes_referencia' => '11/2026',
            'valor_original' => 400,
            'desconto' => 0,
            'valor_final' => 400,
            'status' => 'atrasado',
            'data_vencimento' => '2026-11-10',
        ]);

        // Na aba de Mensalidades
        $this->get(route('mensalidade.index'))
            ->assertOk()
            ->assertSee('Percentual de Mensalidades (%)')
            ->assertSee('Pago: 50%')
            ->assertSee('Pendente: 25%')
            ->assertSee('Atrasado: 25%')
            ->assertSee('new ApexCharts', false);

        // Na aba de DRE & Balanço
        $this->get(route('relatorios.index'))
            ->assertOk()
            ->assertSee('Percentual das Mensalidades (%)')
            ->assertSee('Pago (50%), Pendente (25%), Atrasado (25%)');
    }

    public function test_boletim_and_calendario_aulas_pdf_reports_generate_and_link_properly(): void
    {
        $turma = Turmas::factory()->create(['nome' => 'Inglês B2']);
        $prof = Professor::factory()->create(['name' => 'Prof. Helena']);
        $aluno = Aluno::create([
            'identificador_unico' => 'ALU-2026-5555',
            'nome' => 'Mateus Oliveira',
            'cpf' => '555.666.777-88',
            'data_nascimento' => '2004-05-15',
            'categoria' => 'aluno',
            'turma_id' => $turma->id,
            'status_matricula' => 'ativa',
        ]);

        $avaliacao = Avaliacao::create([
            'titulo' => 'Prova Final B2',
            'tipo' => 'prova',
            'turma_id' => $turma->id,
            'data_aplicacao' => '2026-12-01',
            'peso' => 5.0,
        ]);

        Nota::create([
            'avaliacao_id' => $avaliacao->id,
            'aluno_id' => $aluno->id,
            'nota' => 8.5,
            'observacao' => 'Ótimo desempenho.',
        ]);

        Frequencia::create([
            'turma_id' => $turma->id,
            'aluno_id' => $aluno->id,
            'data_aula' => '2026-12-01',
            'status' => 'presente',
            'disciplina' => 'Inglês B2',
        ]);

        Aulas::create([
            'titulo' => 'Inglês B2 - Speaking Club',
            'turma_id' => $turma->id,
            'professor_id' => $prof->id,
            'sala' => 'Sala Oxford',
            'data_hora' => '2026-12-08',
            'horario_inicio' => '19:00',
            'horario_fim' => '20:30',
        ]);

        // Links visíveis nas páginas correspondentes
        $this->get(route('relatorios.index'))
            ->assertOk()
            ->assertSee(route('relatorios.pdf.boletim'))
            ->assertSee(route('relatorios.pdf.calendario_aulas'));

        $this->get(route('portal.aluno', ['aluno_id' => $aluno->id]))
            ->assertOk()
            ->assertSee('Relatório PDF (Boletim)');

        $this->get(route('aula.index'))
            ->assertOk()
            ->assertSee('Relatório PDF');

        // PDF Boletim (individual e consolidado)
        $pdfBoletimIndividual = $this->get(route('relatorios.pdf.boletim', ['aluno_id' => $aluno->id]));
        $pdfBoletimIndividual->assertOk();
        $this->assertStringContainsString('application/pdf', (string) $pdfBoletimIndividual->headers->get('content-type'));
        $this->assertStringStartsWith('%PDF', $pdfBoletimIndividual->getContent());

        $pdfBoletimGeral = $this->get(route('relatorios.pdf.boletim'));
        $pdfBoletimGeral->assertOk();
        $this->assertStringStartsWith('%PDF', $pdfBoletimGeral->getContent());

        // PDF Calendário de Aulas
        $pdfCalendario = $this->get(route('relatorios.pdf.calendario_aulas'));
        $pdfCalendario->assertOk();
        $this->assertStringContainsString('application/pdf', (string) $pdfCalendario->headers->get('content-type'));
        $this->assertStringStartsWith('%PDF', $pdfCalendario->getContent());
    }
}
