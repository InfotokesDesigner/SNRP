<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Cria a tabela de membros dos agregados familiares.
     */
    public function up(): void
    {
        Schema::create('membros_agregados_familiares', function (Blueprint $table) {

            $table->id();

            // Agregado familiar
            $table->foreignId('agregado_familiar_id')
                ->constrained('agregados_familiares')
                ->cascadeOnDelete();

            // Pessoa associada
            $table->foreignId('pessoa_id')
                ->constrained('pessoas')
                ->restrictOnDelete();

            // Grau de parentesco
            $table->string('parentesco', 50);

            // Período de pertença ao agregado
            $table->date('data_entrada')->useCurrent();

            $table->date('data_saida')->nullable();

            // Estado da associação
            $table->boolean('ativo')->default(true);

            // Observações
            $table->text('observacao')->nullable();

            $table->timestamps();

            // Índices para consultas
            $table->index(
                ['agregado_familiar_id', 'pessoa_id'],
                'membros_agregado_pessoa_index'
            );

            $table->index(
                ['pessoa_id', 'ativo'],
                'membros_pessoa_ativo_index'
            );

        });
    }

    /**
     * Remove a tabela de membros.
     */
    public function down(): void
    {
        Schema::dropIfExists('membros_agregados_familiares');
    }
};