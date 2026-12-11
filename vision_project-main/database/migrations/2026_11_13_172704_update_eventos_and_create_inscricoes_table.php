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
        Schema::table('eventos', function (Blueprint $table) {
            $table->unsignedInteger('limite_participantes')->default(50)->after('local');
        });

        Schema::create('inscricoes_eventos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('evento_id')->constrained('eventos')->cascadeOnDelete();
            $table->string('nome_aluno');
            $table->string('email_aluno');
            $table->unsignedSmallInteger('convidados_extras')->default(0);
            $table->string('restricoes_alimentares')->nullable();
            $table->boolean('confirmado')->default(true);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('inscricoes_eventos');

        Schema::table('eventos', function (Blueprint $table) {
            $table->dropColumn('limite_participantes');
        });
    }
};
