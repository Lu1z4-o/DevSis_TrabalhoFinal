<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('avaliacoes', function (Blueprint $table) {
            $table->id();
            $table->string('titulo');
            $table->string('tipo', 30); // prova, trabalho, simulado
            $table->foreignId('turma_id')->constrained('turmas')->cascadeOnDelete();
            $table->text('criterios_correcao')->nullable();
            $table->date('data_aplicacao');
            $table->decimal('peso', 4, 2)->default(1.00);
            $table->text('banco_questoes')->nullable();
            $table->text('gabarito')->nullable();
            $table->dateTime('prazo_final')->nullable();
            $table->timestamps();
        });

        Schema::create('notas', function (Blueprint $table) {
            $table->id();
            $table->foreignId('avaliacao_id')->constrained('avaliacoes')->cascadeOnDelete();
            $table->foreignId('aluno_id')->constrained('alunos')->cascadeOnDelete();
            $table->decimal('nota', 4, 2);
            $table->string('observacao')->nullable();
            $table->timestamps();
            $table->unique(['avaliacao_id', 'aluno_id']);
        });

        Schema::create('frequencias', function (Blueprint $table) {
            $table->id();
            $table->foreignId('turma_id')->constrained('turmas')->cascadeOnDelete();
            $table->foreignId('aluno_id')->constrained('alunos')->cascadeOnDelete();
            $table->date('data_aula');
            $table->string('status', 15)->default('presente'); // presente, falta, justificada
            $table->string('disciplina')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('frequencias');
        Schema::dropIfExists('notas');
        Schema::dropIfExists('avaliacoes');
    }
};
