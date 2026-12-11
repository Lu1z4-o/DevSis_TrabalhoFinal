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
        Schema::table('alunos', function (Blueprint $table) {
            $table->string('cargo_funcao', 100)->nullable()->after('categoria');
            $table->string('escala_trabalho', 100)->nullable()->after('cargo_funcao');
            $table->time('horario_entrada')->nullable()->after('escala_trabalho');
            $table->time('horario_saida')->nullable()->after('horario_entrada');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('alunos', function (Blueprint $table) {
            $table->dropColumn(['cargo_funcao', 'escala_trabalho', 'horario_entrada', 'horario_saida']);
        });
    }
};
