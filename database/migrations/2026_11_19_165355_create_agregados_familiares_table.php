<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Cria a tabela de agregados familiares.
     */
    public function up(): void
    {
        Schema::create('agregados_familiares', function (Blueprint $table) {

            $table->id();

            // Código único do agregado familiar
            $table->string('codigo', 30)->unique();

            // Nome ou identificação do agregado
            $table->string('nome', 255);

            // Responsável pelo agregado familiar
            $table->foreignId('responsavel_id')
                ->constrained('pessoas')
                ->restrictOnDelete();

            // Estado do agregado
            $table->boolean('ativo')->default(true);

            $table->timestamps();

        });
    }

    /**
     * Remove a tabela de agregados familiares.
     */
    public function down(): void
    {
        Schema::dropIfExists('agregados_familiares');
    }
};