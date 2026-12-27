<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('titularidades_patrimoniais', function (Blueprint $table) {
            $table->id();

            $table->foreignId('patrimonio_id')
                ->constrained('patrimonios')
                ->cascadeOnDelete();

            $table->foreignId('pessoa_id')
                ->nullable()
                ->constrained('pessoas')
                ->restrictOnDelete();

            $table->foreignId('agregado_familiar_id')
                ->nullable()
                ->constrained('agregados_familiares')
                ->restrictOnDelete();

            $table->decimal('percentagem', 5, 2)->nullable();

            $table->boolean('titular_principal')->default(false);

            $table->date('data_inicio')->nullable();
            $table->date('data_fim')->nullable();

            $table->boolean('ativo')->default(true);

            $table->text('observacao')->nullable();

            $table->timestamps();

            $table->index(['patrimonio_id', 'ativo']);
        });

        // Cada património existente começa com o seu titular actual.
        DB::table('patrimonios')
            ->orderBy('id')
            ->get()
            ->each(function ($patrimonio) {
                DB::table('titularidades_patrimoniais')->insert([
                    'patrimonio_id' => $patrimonio->id,
                    'pessoa_id' => $patrimonio->pessoa_id,
                    'agregado_familiar_id' => null,
                    'percentagem' => 100.00,
                    'titular_principal' => true,
                    'data_inicio' => $patrimonio->created_at
                        ? substr((string) $patrimonio->created_at, 0, 10)
                        : now()->toDateString(),
                    'data_fim' => null,
                    'ativo' => true,
                    'observacao' => 'Titularidade inicial migrada do cadastro existente.',
                    'created_at' => $patrimonio->created_at ?? now(),
                    'updated_at' => $patrimonio->updated_at ?? now(),
                ]);
            });
    }

    public function down(): void
    {
        Schema::dropIfExists('titularidades_patrimoniais');
    }
};