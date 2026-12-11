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
        Schema::table('aulas', function (Blueprint $table) {
            $table->foreignId('turma_id')->nullable()->after('titulo')->constrained('turmas')->cascadeOnDelete();
            $table->foreignId('professor_id')->nullable()->after('turma_id')->constrained('professors')->cascadeOnDelete();
            $table->foreignId('professor_substituto_id')->nullable()->after('professor_id')->constrained('professors')->nullOnDelete();
            $table->string('sala', 50)->nullable()->after('professor_substituto_id');
            $table->time('horario_inicio')->nullable()->after('data_hora');
            $table->time('horario_fim')->nullable()->after('horario_inicio');
            $table->text('alteracao_conteudo')->nullable()->after('descricao');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('aulas', function (Blueprint $table) {
            $table->dropForeign(['turma_id']);
            $table->dropForeign(['professor_id']);
            $table->dropForeign(['professor_substituto_id']);
            $table->dropColumn([
                'turma_id',
                'professor_id',
                'professor_substituto_id',
                'sala',
                'horario_inicio',
                'horario_fim',
                'alteracao_conteudo',
            ]);
        });
    }
};
