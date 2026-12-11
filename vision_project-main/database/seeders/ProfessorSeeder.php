<?php

namespace Database\Seeders;

use App\Models\Aluno;
use App\Models\Professor;
use App\Models\Turmas;
use Illuminate\Database\Seeder;

class ProfessorSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $turmas = Turmas::all();

        $professores = [
            [
                'name' => 'Teacher Carlos Eduardo Mendes',
                'cpf' => '111.222.333-44',
                'email' => 'carlos.mendes@visionidiomas.com.br',
                'telefone' => '(11) 98111-2233',
                'turma_id' => $turmas->firstWhere('nome', 'Inglês Avançado & TOEFL (C1)')?->id ?? $turmas->first()?->id,
            ],
            [
                'name' => 'Teacher Mariana Vasconcelos',
                'cpf' => '222.333.444-55',
                'email' => 'mariana.vasconcelos@visionidiomas.com.br',
                'telefone' => '(11) 98222-3344',
                'turma_id' => $turmas->firstWhere('nome', 'Inglês Intermediário (B1) - Manhã')?->id ?? $turmas->first()?->id,
            ],
            [
                'name' => 'Prof. Roberto Alencar Silveira',
                'cpf' => '333.444.555-66',
                'email' => 'roberto.alencar@visionidiomas.com.br',
                'telefone' => '(11) 98333-4455',
                'turma_id' => $turmas->firstWhere('nome', 'Espanhol Conversação (B1/B2)')?->id ?? $turmas->first()?->id,
            ],
            [
                'name' => 'Profa. Juliana Ribeiro Santos',
                'cpf' => '444.555.666-77',
                'email' => 'juliana.ribeiro@visionidiomas.com.br',
                'telefone' => '(11) 98444-5566',
                'turma_id' => $turmas->firstWhere('nome', 'Inglês Kids & Teens (A2)')?->id ?? $turmas->first()?->id,
            ],
        ];

        foreach ($professores as $prof) {
            Professor::firstOrCreate(['cpf' => $prof['cpf']], $prof);

            // Mantém também na grade de Alunos & Funcionários (RF-018) com categoria professor
            if (! Aluno::where('cpf', $prof['cpf'])->exists()) {
                $seq = Aluno::where('categoria', 'professor')->count() + 1;
                while (Aluno::where('identificador_unico', sprintf('PROF-2026-%04d', $seq))->exists()) {
                    $seq++;
                }

                Aluno::create([
                    'cpf' => $prof['cpf'],
                    'identificador_unico' => sprintf('PROF-2026-%04d', $seq),
                    'nome' => $prof['name'],
                    'data_nascimento' => '1990-01-15',
                    'telefone' => $prof['telefone'],
                    'categoria' => 'professor',
                    'turma_id' => $prof['turma_id'],
                    'status_matricula' => 'ativa',
                    'cargo_funcao' => 'Professor de Idiomas',
                    'escala_trabalho' => 'Segunda a Sexta (40h)',
                    'horario_entrada' => '08:00:00',
                    'horario_saida' => '18:00:00',
                    'ultimo_acesso_em' => now(),
                ]);
            }
        }
    }
}
