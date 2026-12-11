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
            $table->unique('turma_id');
        });

        Schema::table('eventos', function (Blueprint $table) {
            $table->string('imagem')->nullable()->after('local');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('materiais_didaticos', function (Blueprint $table) {
            $table->dropUnique(['turma_id']);
        });

        Schema::table('eventos', function (Blueprint $table) {
            $table->dropColumn('imagem');
        });
    }
};

