<?php

namespace Tests\Feature;

use App\Models\Aluno;
use App\Models\Aulas;
use App\Models\Avaliacao;
use App\Models\Eventos;
use App\Models\Mensalidade;
use App\Models\Professor;
use App\Models\Turmas;
use App\Models\User;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class RequisitosTrabalhoTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_session_auth_protects_routes_and_allows_login_and_logout(): void
    {
        // Visitante é redirecionado para /login ao tentar acessar área interna
        $this->get(route('turma.index'))->assertRedirect(route('login'));

        $user = User::factory()->create([
            'email' => 'admin@visionidiomas.com.br',
            'password' => '12345678',
        ]);

        // Login válido cria sessão
        $this->post(route('login.post'), [
            'email' => 'admin@visionidiomas.com.br',
            'password' => '12345678',
        ])->assertRedirect(route('home'));

        $this->assertAuthenticatedAs($user);

        // Logout encerra sessão
        $this->post(route('logout'))->assertRedirect(route('login'));
        $this->assertGuest();
    }

    public function test_one_to_one_relationship_between_turma_and_material(): void
    {
        $this->actingAs(User::factory()->create());

        $turma = Turmas::factory()->create(['nome' => 'Inglês B2 Exclusive']);

        // Vincula o 1º material à turma
        $this->post(route('material.store'), [
            'titulo' => 'Oxford B2 Exclusive Book',
            'autor' => 'Oxford Press',
            'turma_id' => $turma->id,
        ])->assertRedirectToRoute('material.index');

        $turma->refresh();
        $this->assertNotNull($turma->material);
        $this->assertEquals('Oxford B2 Exclusive Book', $turma->material->titulo);

        // Tentar vincular um 2º material à mesma turma deve ser rejeitado pela validação
        $this->from(route('material.create'))
            ->post(route('material.store'), [
                'titulo' => 'Segundo Material Conflitante',
                'autor' => 'Outro Autor',
                'turma_id' => $turma->id,
            ])
            ->assertRedirect(route('material.create'))
            ->assertSessionHasErrors(['turma_id']);

        // Listagem de turmas exibe o nome do material relacionado
        $this->get(route('turma.index'))
            ->assertOk()
            ->assertSee('Inglês B2 Exclusive')
            ->assertSee('Oxford B2 Exclusive Book');
    }

    public function test_evento_image_upload_display_and_deletion(): void
    {
        $this->actingAs(User::factory()->create());
        Storage::fake('public');

        // PNG válido de 1x1 pixel (não depende da extensão GD)
        $pngBinary = base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAYAAAAfFcSJAAAADUlEQVR42mNk+M9QDwADhgGAWjR9awAAAABJRU5ErkJggg==');
        $arquivo = UploadedFile::fake()->createWithContent('banner-evento.png', $pngBinary);

        $this->post(route('evento.store'), [
            'titulo' => 'Immersion Day com Banner',
            'inicio_em' => '2026-12-05 14:00:00',
            'local' => 'Auditório Cambridge',
            'limite_participantes' => 80,
            'imagem' => $arquivo,
        ])->assertRedirectToRoute('evento.index');

        $evento = Eventos::where('titulo', 'Immersion Day com Banner')->firstOrFail();
        $this->assertNotNull($evento->imagem);
        $this->assertTrue(Storage::disk('public')->exists($evento->imagem));

        // Exibe a imagem na listagem e na edição
        $this->get(route('evento.index'))->assertOk()->assertSee(Storage::url($evento->imagem));
        $this->get(route('evento.edit', $evento))->assertOk()->assertSee(Storage::url($evento->imagem));

        // Excluir registro remove o arquivo físico da imagem
        $imagemPath = $evento->imagem;
        $this->delete(route('evento.destroy', $evento))->assertRedirectToRoute('evento.index');
        $this->assertFalse(Storage::disk('public')->exists($imagemPath));
    }

    public function test_aulas_and_avaliacoes_search_filters_work(): void
    {
        $this->actingAs(User::factory()->create());

        $turma = Turmas::factory()->create(['nome' => 'Inglês C1']);
        $prof = Professor::factory()->create();

        Aulas::create([
            'titulo' => 'Speaking Business Fluency',
            'turma_id' => $turma->id,
            'professor_id' => $prof->id,
            'sala' => 'Sala London',
            'data_hora' => '2026-12-01',
            'horario_inicio' => '19:00',
            'horario_fim' => '20:30',
        ]);
        Aulas::create([
            'titulo' => 'Gramática Espanhola',
            'turma_id' => $turma->id,
            'professor_id' => $prof->id,
            'sala' => 'Sala Madrid',
            'data_hora' => '2026-12-02',
            'horario_inicio' => '19:00',
            'horario_fim' => '20:30',
        ]);

        $this->get(route('aula.index', ['busca' => 'Speaking']))
            ->assertOk()
            ->assertSee('Speaking Business Fluency')
            ->assertDontSee('Gramática Espanhola');

        Avaliacao::create([
            'titulo' => 'Simulado TOEFL ITP',
            'tipo' => 'simulado',
            'turma_id' => $turma->id,
            'data_aplicacao' => '2026-12-10',
            'peso' => 3.0,
        ]);
        Avaliacao::create([
            'titulo' => 'Prova Oral Francês',
            'tipo' => 'prova',
            'turma_id' => $turma->id,
            'data_aplicacao' => '2026-12-12',
            'peso' => 4.0,
        ]);

        $this->get(route('avaliacao.index', ['busca' => 'TOEFL']))
            ->assertOk()
            ->assertSee('Simulado TOEFL ITP')
            ->assertDontSee('Prova Oral Francês');
    }

    public function test_two_pdf_reports_and_two_charts_render_from_database(): void
    {
        $this->actingAs(User::factory()->create());

        $turma = Turmas::factory()->create(['nome' => 'Inglês Avançado C1']);
        Aluno::create([
            'identificador_unico' => 'ALU-2026-0999',
            'nome' => 'Camila Duarte',
            'cpf' => '987.654.321-00',
            'data_nascimento' => '2005-03-10',
            'categoria' => 'aluno',
            'turma_id' => $turma->id,
            'status_matricula' => 'ativa',
        ]);
        Mensalidade::create([
            'aluno_nome' => 'Camila Duarte',
            'aluno_cpf' => '987.654.321-00',
            'mes_referencia' => '11/2026',
            'valor_original' => 450.00,
            'desconto' => 0,
            'valor_final' => 450.00,
            'status' => 'pago',
            'data_vencimento' => '2026-11-10',
        ]);

        // Relatório PDF 1: Alunos
        $pdfAlunos = $this->get(route('relatorios.pdf.alunos'));
        $pdfAlunos->assertOk();
        $this->assertStringContainsString('application/pdf', (string) $pdfAlunos->headers->get('content-type'));
        $this->assertStringStartsWith('%PDF', $pdfAlunos->getContent());

        // Relatório PDF 2: Mensalidades
        $pdfMensalidades = $this->get(route('relatorios.pdf.mensalidades'));
        $pdfMensalidades->assertOk();
        $this->assertStringContainsString('application/pdf', (string) $pdfMensalidades->headers->get('content-type'));
        $this->assertStringStartsWith('%PDF', $pdfMensalidades->getContent());

        // Painel com 2 gráficos de formatos diferentes (bar + doughnut)
        $this->get(route('relatorios.index'))
            ->assertOk()
            ->assertSee('graficoTurmas')
            ->assertSee('graficoMensalidades')
            ->assertSee('Inglês Avançado C1');
    }
}
