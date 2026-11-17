<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('pessoas', function (Blueprint $table) {
            $table->string('nacionalidade', 100)->nullable();
            $table->string('estado_civil', 50)->nullable();
            $table->string('profissao', 150)->nullable();

            $table->string('nome_contacto_urgencia', 150)->nullable();
            $table->string('telefone_contacto_urgencia', 30)->nullable();

            $table->foreignId('conjuge_id')
                ->nullable()
                ->constrained('pessoas')
                ->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('pessoas', function (Blueprint $table) {
            $table->dropConstrainedForeignId('conjuge_id');

            $table->dropColumn([
                'nacionalidade',
                'estado_civil',
                'profissao',
                'nome_contacto_urgencia',
                'telefone_contacto_urgencia',
            ]);
        });
    }
};

