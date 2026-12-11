<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('professor_turma', function (Blueprint $table) {
            $table->foreignId('professor_id')->constrained('professors')->cascadeOnDelete();
            $table->foreignId('turma_id')->constrained('turmas')->cascadeOnDelete();
            $table->primary(['professor_id', 'turma_id']);
        });

        DB::table('professors')
            ->whereNotNull('turma_id')
            ->select(['id', 'turma_id'])
            ->orderBy('id')
            ->get()
            ->each(function (object $professor): void {
                DB::table('professor_turma')->insertOrIgnore([
                    'professor_id' => $professor->id,
                    'turma_id' => $professor->turma_id,
                ]);
            });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('professor_turma');
    }
};
