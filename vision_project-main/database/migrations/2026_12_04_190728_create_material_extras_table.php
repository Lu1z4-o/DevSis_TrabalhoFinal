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
        Schema::create('material_extras', function (Blueprint $table) {
            $table->id();
            $table->string('titulo', 150);
            $table->string('autor', 120);
            $table->string('idioma', 60)->nullable();
            $table->text('descricao')->nullable();
            $table->string('link_digital', 255)->nullable();
            $table->string('imagem')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('material_extras');
    }
};
