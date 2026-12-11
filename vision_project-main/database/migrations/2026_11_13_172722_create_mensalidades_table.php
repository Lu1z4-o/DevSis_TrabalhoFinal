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
        Schema::create('mensalidades', function (Blueprint $table) {
            $table->id();
            $table->string('aluno_nome');
            $table->string('aluno_cpf', 16);
            $table->string('mes_referencia', 10);
            $table->decimal('valor_original', 10, 2);
            $table->decimal('desconto', 10, 2)->default(0);
            $table->decimal('valor_final', 10, 2);
            $table->string('status', 20)->default('pendente'); // pago, pendente, atrasado
            $table->date('data_vencimento');
            $table->dateTime('data_pagamento')->nullable();
            $table->string('forma_pagamento', 20)->nullable(); // pix, boleto
            $table->text('pix_copia_cola')->nullable();
            $table->string('codigo_barras', 60)->nullable();
            $table->string('desconto_motivo')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('mensalidades');
    }
};
