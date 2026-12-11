<?php

namespace Database\Seeders;

use App\Models\Turmas;
use Illuminate\Database\Seeder;

class TurmasSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $turmas = [
            [
                'nome' => 'Inglês Básico (A1) - Manhã',
                'ano_letivo' => '2026',
                'turno' => 'manha',
                'sala' => 'Sala London 101',
            ],
            [
                'nome' => 'Inglês Intermediário (B1) - Manhã',
                'ano_letivo' => '2026',
                'turno' => 'manha',
                'sala' => 'Sala New York 102',
            ],
            [
                'nome' => 'Inglês Avançado & TOEFL (C1)',
                'ano_letivo' => '2026',
                'turno' => 'noite',
                'sala' => 'Auditório Cambridge',
            ],
            [
                'nome' => 'Inglês Kids & Teens (A2)',
                'ano_letivo' => '2026',
                'turno' => 'tarde',
                'sala' => 'Sala Dublin 201',
            ],
            [
                'nome' => 'Espanhol Conversação (B1/B2)',
                'ano_letivo' => '2026',
                'turno' => 'tarde',
                'sala' => 'Sala Madrid 202',
            ],
            [
                'nome' => 'Francês & Cultura (A1/A2)',
                'ano_letivo' => '2026',
                'turno' => 'noite',
                'sala' => 'Sala Paris 105',
            ],
        ];

        foreach ($turmas as $turma) {
            Turmas::firstOrCreate(
                ['nome' => $turma['nome'], 'ano_letivo' => $turma['ano_letivo']],
                $turma
            );
        }
    }
}
