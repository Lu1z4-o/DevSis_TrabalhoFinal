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
        Schema::table('materiais_didaticos', function (Blueprint $table) {
            $table->string('autor')->nullable()->after('titulo');
            $table->string('edicao')->nullable()->after('autor');
            $table->foreignId('turma_id')->nullable()->after('edicao')->constrained('turmas')->nullOnDelete();
            $table->string('link_digital')->nullable()->after('arquivo_path');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('materiais_didaticos', function (Blueprint $table) {
            $table->dropForeign(['turma_id']);
            $table->dropColumn(['autor', 'edicao', 'turma_id', 'link_digital']);
        });
    }
};
