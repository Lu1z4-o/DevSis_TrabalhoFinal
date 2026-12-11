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
        Schema::create('alunos', function (Blueprint $table) {
            $table->id();
            $table->string('identificador_unico')->unique();
            $table->string('nome');
            $table->string('cpf', 16)->unique();
            $table->date('data_nascimento');
            $table->string('telefone', 25)->nullable();
            $table->string('endereco')->nullable();
            $table->string('categoria', 25)->default('aluno'); // aluno, professor, administrador, socio
            $table->foreignId('turma_id')->nullable()->constrained('turmas')->nullOnDelete();
            $table->string('status_matricula', 20)->default('ativa'); // ativa, cancelada
            $table->date('data_cancelamento')->nullable();
            $table->text('motivo_cancelamento')->nullable();
            // Contatos de Responsáveis (RF-017)
            $table->string('nome_responsavel')->nullable();
            $table->string('telefone_responsavel', 25)->nullable();
            $table->string('email_responsavel')->nullable();
            $table->string('parentesco_responsavel', 50)->nullable();
            $table->dateTime('ultimo_acesso_em')->nullable();
            $table->boolean('anonimizado')->default(false);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('alunos');
    }
};
