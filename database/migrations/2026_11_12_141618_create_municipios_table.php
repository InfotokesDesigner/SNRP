<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('municipios', function (Blueprint $table) {
            $table->id();

            $table->foreignId('provincia_id')
                ->constrained('provincias')
                ->restrictOnDelete();

            $table->string('codigo', 20)->nullable()->unique();
            $table->string('nome');

            $table->boolean('ativo')->default(true);

            $table->timestamps();

            $table->unique(['provincia_id', 'nome']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('municipios');
    }
};
