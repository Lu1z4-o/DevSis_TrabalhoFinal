<?php

namespace Database\Seeders;

use App\Models\Aluno;
use App\Models\Aulas;
use App\Models\Avaliacao;
use App\Models\Aviso;
use App\Models\Despesa;
use App\Models\Eventos;
use App\Models\Frequencia;
use App\Models\InscricaoEvento;
use App\Models\Materiais_didaticos;
use App\Models\MaterialExtra;
use App\Models\Mensalidade;
use App\Models\Nota;
use App\Models\Professor;
use App\Models\Turmas;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        // 0. Usuário Administrador padrão para acesso por Sessão (Login)
        User::firstOrCreate(
            ['email' => 'admin@visionidiomas.com.br'],
            [
                'name' => 'Coordenação Vision Idiomas',
                'password' => '12345678',
            ]
        );

        // 1. Turmas de Idiomas
        $this->call(TurmasSeeder::class);
        $turmas = Turmas::all();

        // 2. Professores / Teachers
        $this->call(ProfessorSeeder::class);
        $professores = Professor::all();

        // 3. Alunos e Responsáveis (RF-016, RF-017, RF-021)
        $alunosData = [
            [
                'identificador_unico' => 'ALU-2026-0001',
                'nome' => 'Lucas Ferreira Lima',
                'cpf' => '501.234.567-89',
                'data_nascimento' => '2004-04-12',
                'telefone' => '(11) 97123-4567',
                'endereco' => 'Rua das Palmeiras, 120, Bela Vista - São Paulo/SP',
                'categoria' => 'aluno',
                'turma_id' => $turmas->firstWhere('nome', 'Inglês Avançado & TOEFL (C1)')?->id,
                'status_matricula' => 'ativa',
                'nome_responsavel' => 'Marcos Lima',
                'telefone_responsavel' => '(11) 98111-9988',
                'email_responsavel' => 'marcos.lima@email.test',
                'parentesco_responsavel' => 'Pai',
                'ultimo_acesso_em' => now(),
            ],
            [
                'identificador_unico' => 'ALU-2026-0002',
                'nome' => 'Beatriz Carvalho Rocha',
                'cpf' => '602.345.678-90',
                'data_nascimento' => '2006-08-25',
                'telefone' => '(11) 97234-5678',
                'endereco' => 'Av. Brigadeiro Luís Antônio, 850 - São Paulo/SP',
                'categoria' => 'aluno',
                'turma_id' => $turmas->firstWhere('nome', 'Inglês Intermediário (B1) - Manhã')?->id,
                'status_matricula' => 'ativa',
                'nome_responsavel' => 'Fernanda Carvalho',
                'telefone_responsavel' => '(11) 98222-8877',
                'email_responsavel' => 'fernanda.carvalho@email.test',
                'parentesco_responsavel' => 'Mãe',
                'ultimo_acesso_em' => now(),
            ],
            [
                'identificador_unico' => 'ALU-2026-0003',
                'nome' => 'Gabriel Henrique Duarte',
                'cpf' => '703.456.789-01',
                'data_nascimento' => '2009-01-15',
                'telefone' => '(11) 97345-6789',
                'endereco' => 'Rua Augusta, 430 - Consolação - São Paulo/SP',
                'categoria' => 'aluno',
                'turma_id' => $turmas->firstWhere('nome', 'Espanhol Conversação (B1/B2)')?->id,
                'status_matricula' => 'ativa',
                'nome_responsavel' => 'Renata Duarte',
                'telefone_responsavel' => '(11) 98333-7766',
                'email_responsavel' => 'renata.duarte@email.test',
                'parentesco_responsavel' => 'Mãe',
                'ultimo_acesso_em' => now(),
            ],
            [
                'identificador_unico' => 'ALU-2026-0004',
                'nome' => 'Rafaela Albuquerque',
                'cpf' => '804.567.890-12',
                'data_nascimento' => '2003-11-03',
                'telefone' => '(11) 97456-7890',
                'endereco' => 'Rua Frei Caneca, 990 - São Paulo/SP',
                'categoria' => 'aluno',
                'turma_id' => $turmas->firstWhere('nome', 'Inglês Avançado & TOEFL (C1)')?->id,
                'status_matricula' => 'cancelada',
                'data_cancelamento' => '2026-03-10',
                'motivo_cancelamento' => 'Conclusão do preparatório e embarque para intercâmbio (RF-021)',
                'nome_responsavel' => 'Jorge Albuquerque',
                'telefone_responsavel' => '(11) 98444-6655',
                'email_responsavel' => 'jorge.albuquerque@email.test',
                'parentesco_responsavel' => 'Pai',
                'ultimo_acesso_em' => now()->subDays(400),
            ],
        ];

        foreach ($alunosData as $aluno) {
            Aluno::firstOrCreate(['cpf' => $aluno['cpf']], $aluno);
        }
        $alunos = Aluno::all();

        // 4. Eventos Culturais & Imersões em Idiomas (RF-006, RF-025)
        $evento1 = Eventos::firstOrCreate(
            ['titulo' => 'International Cultural Night & Immersion Day 2026'],
            [
                'descricao' => 'Noite de imersão cultural com gastronomia típica, música internacional, jogos de conversação em inglês, espanhol e francês.',
                'inicio_em' => now()->addDays(10)->setTime(14, 0),
                'fim_em' => now()->addDays(10)->setTime(20, 0),
                'local' => 'Lounge de Imersão & Auditório Cambridge',
                'limite_participantes' => 120,
            ]
        );

        $evento2 = Eventos::firstOrCreate(
            ['titulo' => 'Conversation Club & Workshop de Entrevistas em Inglês'],
            [
                'descricao' => 'Encontro prático de conversação com professores convidados e simulações de entrevistas internacionais para carreira e intercâmbio.',
                'inicio_em' => now()->addDays(20)->setTime(10, 0),
                'fim_em' => now()->addDays(20)->setTime(15, 0),
                'local' => 'Auditório Cambridge',
                'limite_participantes' => 60,
            ]
        );

        InscricaoEvento::firstOrCreate(
            ['evento_id' => $evento1->id, 'email_aluno' => 'lucas.lima@aluno.test'],
            [
                'nome_aluno' => 'Lucas Ferreira Lima',
                'convidados_extras' => 2,
                'restricoes_alimentares' => 'Sem restrições',
                'confirmado' => true,
            ]
        );

        // 5. Materiais Didáticos de Idiomas
        Materiais_didaticos::firstOrCreate(
            ['titulo' => 'Guia Oficial TOEFL iBT & IELTS Academic - Vol. 1'],
            [
                'autor' => 'Teacher Carlos Eduardo Mendes',
                'edicao' => '3',
                'turma_id' => $turmas->firstWhere('nome', 'Inglês Avançado & TOEFL (C1)')?->id,
                'descricao' => 'Estratégias de Reading, Listening, Speaking e Writing com provas comentadas e faixas de áudio.',
                'link_digital' => 'https://drive.google.com/exemplo-toefl',
            ]
        );

        Materiais_didaticos::firstOrCreate(
            ['titulo' => 'English File Intermediate B1 - Student Book & Audio'],
            [
                'autor' => 'Teacher Mariana Vasconcelos',
                'edicao' => '4',
                'turma_id' => $turmas->firstWhere('nome', 'Inglês Intermediário (B1) - Manhã')?->id,
                'descricao' => 'Livro exclusivo da turma B1 com unidades comunicativas, listening autêntico e workbook.',
                'link_digital' => 'https://drive.google.com/exemplo-b1',
            ]
        );

        Materiais_didaticos::firstOrCreate(
            ['titulo' => 'Aula Internacional Plus B1/B2 - Español en Acción'],
            [
                'autor' => 'Prof. Roberto Alencar Silveira',
                'edicao' => '2',
                'turma_id' => $turmas->firstWhere('nome', 'Espanhol Conversação (B1/B2)')?->id,
                'descricao' => 'Material exclusivo da turma de Espanhol com diálogos hispano-americanos e preparação DELE.',
                'link_digital' => 'https://drive.google.com/exemplo-espanhol',
            ]
        );

        Materiais_didaticos::firstOrCreate(
            ['titulo' => 'Manual Prático de Phrasal Verbs & Conversação Natural'],
            [
                'autor' => 'Teacher Mariana Vasconcelos',
                'edicao' => '2',
                'turma_id' => null, // acervo aberto sem turma exclusiva
                'descricao' => 'Expressões idiomáticas do dia a dia, diálogos reais para viagens e guia de pronúncia americana e britânica.',
                'link_digital' => 'https://drive.google.com/exemplo-conversacao',
            ]
        );

        // Materiais Extras
        $turmasIngles = $turmas->filter(fn (Turmas $t) => str_contains(mb_strtolower($t->nome), 'inglês'))->pluck('id')->all();
        $materialExtra1 = MaterialExtra::firstOrCreate(
            ['titulo' => 'Podcasts & Vídeos Autênticos de Imersão em Inglês'],
            [
                'autor' => 'Teacher Mariana Vasconcelos',
                'idioma' => 'Inglês',
                'descricao' => 'Curadoria de áudios e episódios curtos recomendados para todas as turmas de inglês treinarem listening diariamente.',
                'link_digital' => 'https://drive.google.com/exemplo-podcasts-ingles',
            ]
        );
        if (! empty($turmasIngles)) {
            $materialExtra1->turmas()->syncWithoutDetaching($turmasIngles);
        }

        $materialExtra2 = MaterialExtra::firstOrCreate(
            ['titulo' => 'Dicas Culturais e Expressões Cotidianas (Multilíngue)'],
            [
                'autor' => 'Coordenação Vision Idiomas',
                'idioma' => 'Geral',
                'descricao' => 'Guia complementar de hábitos culturais, falsos cognatos e frases úteis para intercâmbio.',
                'link_digital' => 'https://drive.google.com/exemplo-guia-cultural',
            ]
        );
        if ($turmas->isNotEmpty()) {
            $materialExtra2->turmas()->syncWithoutDetaching($turmas->pluck('id')->take(2)->all());
        }

        // 6. Mural de Avisos (RF-009, RF-014)
        Aviso::firstOrCreate(
            ['titulo' => '🚨 Alerta: Clube de Conversação Extra (English & Español)'],
            [
                'conteudo' => 'Informamos que nesta quinta-feira às 18h haverá sessão aberta do Conversation Club no Lounge de Imersão com convidados nativos.',
                'tipo' => 'urgente',
                'autor' => 'Coordenação Pedagógica',
                'turma_id' => null,
            ]
        );

        Aviso::firstOrCreate(
            ['titulo' => '📢 Alteração na Aula de Inglês C1: Laboratório de Listening & Speaking'],
            [
                'conteudo' => 'A aula da próxima terça-feira ocorrerá no Laboratório Multimídia para prática oral cronometrada no formato TOEFL (RF-014).',
                'tipo' => 'aula_alterada',
                'autor' => 'Teacher Carlos Eduardo Mendes',
                'turma_id' => $turmas->firstWhere('nome', 'Inglês Avançado & TOEFL (C1)')?->id,
            ]
        );

        // 7. Mensalidades, PIX e Boletos (RF-002, RF-003, RF-004, RF-026)
        Mensalidade::firstOrCreate(
            ['aluno_cpf' => '501.234.567-89', 'mes_referencia' => '11/2026'],
            [
                'aluno_nome' => 'Lucas Ferreira Lima',
                'valor_original' => 480.00,
                'desconto' => 48.00,
                'desconto_motivo' => 'Programa Fidelidade Pontualidade (10%)',
                'valor_final' => 432.00,
                'status' => 'pago',
                'data_vencimento' => now()->toDateString(),
                'data_pagamento' => now(),
                'forma_pagamento' => 'pix',
                'pix_copia_cola' => '00020126580014br.gov.bcb.pix0136financeiro@visionidiomas.com.br520400005303986540432.005802BR5921ESCOLA IDIOMAS VISION6009SAO PAULO62070503PIX123456304',
                'codigo_barras' => '34191.12345 12345.678901 12345.678901 1 98760000043200',
            ]
        );

        Mensalidade::firstOrCreate(
            ['aluno_cpf' => '602.345.678-90', 'mes_referencia' => '11/2026'],
            [
                'aluno_nome' => 'Beatriz Carvalho Rocha',
                'valor_original' => 420.00,
                'desconto' => 0.00,
                'valor_final' => 420.00,
                'status' => 'pendente',
                'data_vencimento' => now()->addDays(5)->toDateString(),
                'pix_copia_cola' => '00020126580014br.gov.bcb.pix0136financeiro@visionidiomas.com.br520400005303986540420.005802BR5921ESCOLA IDIOMAS VISION6009SAO PAULO62070503PIX654326304',
                'codigo_barras' => '34191.54321 54321.123456 54321.123456 1 98760000042000',
            ]
        );

        Mensalidade::firstOrCreate(
            ['aluno_cpf' => '703.456.789-01', 'mes_referencia' => '10/2026'],
            [
                'aluno_nome' => 'Gabriel Henrique Duarte',
                'valor_original' => 390.00,
                'desconto' => 0.00,
                'valor_final' => 390.00,
                'status' => 'atrasado',
                'data_vencimento' => now()->subDays(20)->toDateString(),
                'pix_copia_cola' => '00020126580014br.gov.bcb.pix0136financeiro@visionidiomas.com.br520400005303986540390.005802BR5921ESCOLA IDIOMAS VISION6009SAO PAULO62070503PIX999996304',
                'codigo_barras' => '34191.99999 99999.111111 99999.111111 1 98760000039000',
            ]
        );

        // 8. Avaliações, Notas e Frequência (RF-007, RF-008, RF-010, RF-012, RF-013, RF-015)
        $avaliacao1 = Avaliacao::firstOrCreate(
            ['titulo' => 'Simulado Oficial de Proficiência TOEFL / Cambridge (C1)'],
            [
                'tipo' => 'simulado',
                'turma_id' => $turmas->firstWhere('nome', 'Inglês Avançado & TOEFL (C1)')?->id ?? $turmas->first()->id,
                'data_aplicacao' => now()->addDays(7)->toDateString(),
                'peso' => 3.0,
                'criterios_correcao' => 'Matriz CEFR C1: Reading Comprehension, Listening, Use of English e Academic Writing.',
                'banco_questoes' => "1) Choose the option that best completes the sentence: 'Had I known about the conference, I ___ attended.'\n2) According to the audio lecture, what is the primary factor behind urban multilingualism?",
                'gabarito' => '1-B, 2-C, 3-A, 4-D, 5-E',
                'prazo_final' => now()->addDays(7)->setTime(18, 0),
            ]
        );

        $avaliacao2 = Avaliacao::firstOrCreate(
            ['titulo' => 'Avaliação Oral (Speaking) & Listening - Módulo C1'],
            [
                'tipo' => 'prova',
                'turma_id' => $turmas->firstWhere('nome', 'Inglês Avançado & TOEFL (C1)')?->id ?? $turmas->first()->id,
                'data_aplicacao' => now()->subDays(5)->toDateString(),
                'peso' => 7.0,
                'criterios_correcao' => 'Pronúncia, fluência comunicativa, repertório lexical e precisão gramatical (CEFR).',
            ]
        );

        $alunoLucas = $alunos->firstWhere('cpf', '501.234.567-89');
        if ($alunoLucas) {
            Nota::firstOrCreate(
                ['avaliacao_id' => $avaliacao2->id, 'aluno_id' => $alunoLucas->id],
                ['nota' => 9.20, 'observacao' => 'Excelente fluência oral, pronúncia natural e ótimo uso de conectivos acadêmicos.']
            );

            // Frequência do Lucas (RF-008)
            Frequencia::firstOrCreate(
                ['turma_id' => $alunoLucas->turma_id, 'aluno_id' => $alunoLucas->id, 'data_aula' => now()->subDays(1)->toDateString()],
                ['status' => 'presente', 'disciplina' => 'Inglês C1 - Speaking & Listening']
            );
            Frequencia::firstOrCreate(
                ['turma_id' => $alunoLucas->turma_id, 'aluno_id' => $alunoLucas->id, 'data_aula' => now()->subDays(2)->toDateString()],
                ['status' => 'presente', 'disciplina' => 'Inglês C1 - Grammar & Writing']
            );
            Frequencia::firstOrCreate(
                ['turma_id' => $alunoLucas->turma_id, 'aluno_id' => $alunoLucas->id, 'data_aula' => now()->subDays(3)->toDateString()],
                ['status' => 'presente', 'disciplina' => 'Inglês C1 - TOEFL Reading Prep']
            );
            Frequencia::firstOrCreate(
                ['turma_id' => $alunoLucas->turma_id, 'aluno_id' => $alunoLucas->id, 'data_aula' => now()->subDays(4)->toDateString()],
                ['status' => 'falta', 'disciplina' => 'Conversation Club']
            );
        }

        // 9. Aulas e Substituição de Professores (RF-011, RF-020, RF-022)
        Aulas::firstOrCreate(
            ['titulo' => 'Inglês C1 - Business Presentations & Speaking Practice'],
            [
                'turma_id' => $turmas->firstWhere('nome', 'Inglês Avançado & TOEFL (C1)')?->id ?? $turmas->first()->id,
                'professor_id' => $professores->first()?->id ?? 1,
                'sala' => 'Auditório Cambridge',
                'data_hora' => now()->addDays(1)->toDateString(),
                'horario_inicio' => '19:00:00',
                'horario_fim' => '20:40:00',
                'descricao' => 'Apresentações executivas em inglês, entonação e vocabulário corporativo.',
            ]
        );

        Aulas::firstOrCreate(
            ['titulo' => 'Inglês B1 - Storytelling, Past Tenses & Listening'],
            [
                'turma_id' => $turmas->firstWhere('nome', 'Inglês Intermediário (B1) - Manhã')?->id ?? $turmas->first()->id,
                'professor_id' => $professores->skip(1)->first()?->id ?? 1,
                'professor_substituto_id' => $professores->first()?->id, // RF-022: substituição
                'sala' => 'Sala New York 102',
                'data_hora' => now()->addDays(2)->toDateString(),
                'horario_inicio' => '09:30:00',
                'horario_fim' => '11:10:00',
                'descricao' => 'Narrativas no passado simples e contínuo com áudios autênticos.',
                'alteracao_conteudo' => 'Substituição pontual para cobertura médica da titular (RF-022).',
            ]
        );

        // 10. Despesas com Insumos e Manutenções (RF-023, RF-024)
        Despesa::firstOrCreate(
            ['descricao' => 'Compra de 30 headsets com microfone para laboratório de idiomas'],
            [
                'tipo' => 'insumo',
                'quantidade' => 30,
                'valor' => 1890.00,
                'fornecedor' => 'AudioTech Equipamentos Educacionais Ltda',
                'data_registro' => now()->subDays(5)->toDateString(),
                'observacoes' => 'NF-e 89234 para aulas de Listening e simulados TOEFL.',
            ]
        );

        Despesa::firstOrCreate(
            ['descricao' => 'Manutenção preventiva das lousas interativas e ar-condicionado das salas'],
            [
                'tipo' => 'manutencao',
                'quantidade' => 1,
                'valor' => 880.00,
                'fornecedor' => 'ClimaTech & Multimídia Serviços',
                'data_registro' => now()->subDays(12)->toDateString(),
                'observacoes' => 'Calibração de projetores e higienização das salas London, New York e Paris.',
            ]
        );
    }
}
